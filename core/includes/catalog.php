<?php
defined('ABSPATH') || exit;

/**
 * Allowed catalog filter params helper.
 */
function almerna_get_active_catalog_filters(): array {
    $filters = [
        'color'     => [],
        'size'      => [],
        'min_price' => '',
        'max_price' => '',
        'orderby'   => '',
    ];

    if (!empty($_GET['filter_color'])) {
        $raw_c = is_array($_GET['filter_color'])
            ? wp_unslash($_GET['filter_color'])
            : explode(',', wp_unslash((string) $_GET['filter_color']));
        $filters['color'] = array_values(array_filter(array_map('sanitize_title', $raw_c)));
    }
    if (!empty($_GET['filter_size'])) {
        $raw_s = is_array($_GET['filter_size'])
            ? wp_unslash($_GET['filter_size'])
            : explode(',', wp_unslash((string) $_GET['filter_size']));
        $filters['size'] = array_values(array_filter(array_map('sanitize_title', $raw_s)));
    }
    if (isset($_GET['min_price']) && $_GET['min_price'] !== '') {
        $min = (float) wc_clean(wp_unslash($_GET['min_price']));
        if ($min >= 0) {
            $filters['min_price'] = (string) $min;
        }
    }
    if (isset($_GET['max_price']) && $_GET['max_price'] !== '') {
        $max = (float) wc_clean(wp_unslash($_GET['max_price']));
        if ($max > 0) {
            $filters['max_price'] = (string) $max;
        }
    }
    if (!empty($_GET['orderby']) && is_string($_GET['orderby'])) {
        $allowed = ['menu_order', 'popularity', 'rating', 'date', 'price', 'price-desc'];
        $ob = sanitize_key(wp_unslash($_GET['orderby']));
        if (in_array($ob, $allowed, true)) {
            $filters['orderby'] = $ob;
        }
    }

    return $filters;
}

/**
 * Apply color/size/price filters to WooCommerce main product query.
 */
add_action('woocommerce_product_query', function (WP_Query $q) {
    if (is_admin() || !$q->is_main_query()) {
        return;
    }

    $filters = almerna_get_active_catalog_filters();
    $tax_query = (array) $q->get('tax_query');

    if (!empty($filters['color']) && taxonomy_exists('pa_color')) {
        $tax_query[] = [
            'taxonomy' => 'pa_color',
            'field'    => 'slug',
            'terms'    => $filters['color'],
            'operator' => 'IN',
        ];
    }

    if (!empty($filters['size']) && taxonomy_exists('pa_size')) {
        $tax_query[] = [
            'taxonomy' => 'pa_size',
            'field'    => 'slug',
            'terms'    => $filters['size'],
            'operator' => 'IN',
        ];
    }

    if (!empty($tax_query)) {
        $q->set('tax_query', $tax_query);
    }

    $meta_query = (array) $q->get('meta_query');
    if ($filters['min_price'] !== '') {
        $meta_query[] = [
            'key'     => '_price',
            'value'   => (float) $filters['min_price'],
            'compare' => '>=',
            'type'    => 'DECIMAL(10,2)',
        ];
    }
    if ($filters['max_price'] !== '') {
        $meta_query[] = [
            'key'     => '_price',
            'value'   => (float) $filters['max_price'],
            'compare' => '<=',
            'type'    => 'DECIMAL(10,2)',
        ];
    }
    if (!empty($meta_query)) {
        $q->set('meta_query', $meta_query);
    }
});

/**
 * REST endpoint for progressive "Load more" pagination in catalog.
 */
add_action('rest_api_init', function () {
    register_rest_route('almerna/v1', '/products', [
        'methods'             => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'page'         => ['default' => 1, 'sanitize_callback' => 'absint'],
            'per_page'     => ['default' => 9, 'sanitize_callback' => 'absint'],
            'category'     => ['default' => '', 'sanitize_callback' => 'sanitize_title'],
            'filter_color' => ['default' => '', 'sanitize_callback' => 'sanitize_text_field'],
            'filter_size'  => ['default' => '', 'sanitize_callback' => 'sanitize_text_field'],
            'min_price'    => ['default' => '', 'sanitize_callback' => 'sanitize_text_field'],
            'max_price'    => ['default' => '', 'sanitize_callback' => 'sanitize_text_field'],
            'orderby'      => ['default' => 'menu_order', 'sanitize_callback' => 'sanitize_key'],
        ],
        'callback'            => function (WP_REST_Request $request) {
            if (!function_exists('wc_get_product')) {
                return new WP_REST_Response(['html' => '', 'hasMore' => false], 500);
            }

            $page = max(1, (int) $request->get_param('page'));
            $per_page = min(24, max(1, (int) $request->get_param('per_page')));
            $category = (string) $request->get_param('category');
            $orderby_param = (string) $request->get_param('orderby');

            $args = [
                'post_type'      => 'product',
                'post_status'    => 'publish',
                'posts_per_page' => $per_page,
                'paged'          => $page,
                'tax_query'      => [],
                'meta_query'     => [],
            ];

            if ($category !== '') {
                $args['tax_query'][] = [
                    'taxonomy' => 'product_cat',
                    'field'    => 'slug',
                    'terms'    => $category,
                ];
            }

            $colors = array_values(array_filter(array_map('sanitize_title', explode(',', (string) $request->get_param('filter_color')))));
            if (!empty($colors) && taxonomy_exists('pa_color')) {
                $args['tax_query'][] = [
                    'taxonomy' => 'pa_color',
                    'field'    => 'slug',
                    'terms'    => $colors,
                    'operator' => 'IN',
                ];
            }

            $sizes = array_values(array_filter(array_map('sanitize_title', explode(',', (string) $request->get_param('filter_size')))));
            if (!empty($sizes) && taxonomy_exists('pa_size')) {
                $args['tax_query'][] = [
                    'taxonomy' => 'pa_size',
                    'field'    => 'slug',
                    'terms'    => $sizes,
                    'operator' => 'IN',
                ];
            }

            $min_raw = (string) $request->get_param('min_price');
            $max_raw = (string) $request->get_param('max_price');
            if ($min_raw !== '') {
                $args['meta_query'][] = [
                    'key'     => '_price',
                    'value'   => max(0, (float) $min_raw),
                    'compare' => '>=',
                    'type'    => 'DECIMAL(10,2)',
                ];
            }
            if ($max_raw !== '' && (float) $max_raw > 0) {
                $args['meta_query'][] = [
                    'key'     => '_price',
                    'value'   => (float) $max_raw,
                    'compare' => '<=',
                    'type'    => 'DECIMAL(10,2)',
                ];
            }

            switch ($orderby_param) {
                case 'price':
                    $args['meta_key'] = '_price';
                    $args['orderby']  = 'meta_value_num';
                    $args['order']    = 'ASC';
                    break;
                case 'price-desc':
                    $args['meta_key'] = '_price';
                    $args['orderby']  = 'meta_value_num';
                    $args['order']    = 'DESC';
                    break;
                case 'date':
                    $args['orderby'] = 'date';
                    $args['order']   = 'DESC';
                    break;
                case 'popularity':
                    $args['meta_key'] = 'total_sales';
                    $args['orderby']  = 'meta_value_num';
                    $args['order']    = 'DESC';
                    break;
                default:
                    $args['orderby'] = ['menu_order' => 'ASC', 'title' => 'ASC'];
            }

            $query = new WP_Query($args);
            ob_start();
            if ($query->have_posts()) {
                while ($query->have_posts()) {
                    $query->the_post();
                    wc_get_template_part('content', 'product');
                }
                wp_reset_postdata();
            }
            $html = (string) ob_get_clean();

            return new WP_REST_Response([
                'html'    => $html,
                'page'    => $page,
                'maxPage' => (int) $query->max_num_pages,
                'hasMore' => $page < (int) $query->max_num_pages,
            ], 200);
        },
    ]);
});

/**
 * Default catalog products per page (9 = 3x3 desktop grid matching frame-2215).
 */
add_filter('loop_shop_per_page', function () {
    return 9;
}, 20);
