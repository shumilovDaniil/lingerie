<?php
defined('ABSPATH') || exit;

/**
 * REST API endpoint for live animated product search overlay.
 */
add_action('rest_api_init', function () {
    register_rest_route('almerna/v1', '/search', [
        'methods'             => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'q'     => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_text_field',
            ],
            'limit' => [
                'default'           => 6,
                'sanitize_callback' => 'absint',
            ],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $term = trim((string) $request->get_param('q'));
            $limit = min(12, max(1, (int) $request->get_param('limit')));

            if (mb_strlen($term) < 2 || !function_exists('wc_get_product')) {
                return new WP_REST_Response([
                    'items'   => [],
                    'total'   => 0,
                    'all_url' => add_query_arg(['s' => $term, 'post_type' => 'product'], home_url('/')),
                ], 200);
            }

            $q = new WP_Query([
                'post_type'      => 'product',
                'post_status'    => 'publish',
                's'              => $term,
                'posts_per_page' => $limit,
                'no_found_rows'  => false,
            ]);

            $items = [];
            if ($q->have_posts()) {
                while ($q->have_posts()) {
                    $q->the_post();
                    $product = wc_get_product(get_the_ID());
                    if (!$product) {
                        continue;
                    }
                    $img_url = '';
                    if ($product->get_image_id()) {
                        $img_url = (string) wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_thumbnail');
                    } elseif ($asset = (string) $product->get_meta('_almerna_asset_image')) {
                        $img_url = get_theme_file_uri('assets/' . ltrim($asset, '/'));
                    }
                    $price_regular = $product->get_regular_price() !== ''
                        ? html_entity_decode(wp_strip_all_tags(wc_price((float) $product->get_regular_price())), ENT_QUOTES, 'UTF-8')
                        : '';
                    $price_current = $product->get_price() !== ''
                        ? html_entity_decode(wp_strip_all_tags(wc_price((float) $product->get_price())), ENT_QUOTES, 'UTF-8')
                        : '';
                    $items[] = [
                        'id'            => $product->get_id(),
                        'title'         => $product->get_name(),
                        'url'           => $product->get_permalink(),
                        'price'         => $price_current,
                        'regular_price' => $product->is_on_sale() ? $price_regular : '',
                        'is_on_sale'    => $product->is_on_sale(),
                        'image'         => esc_url_raw($img_url),
                        'badge'         => (string) $product->get_meta('_almerna_promo_badge'),
                    ];
                }
                wp_reset_postdata();
            }

            return new WP_REST_Response([
                'items'   => $items,
                'total'   => (int) $q->found_posts,
                'query'   => $term,
                'all_url' => add_query_arg(['s' => $term, 'post_type' => 'product'], home_url('/')),
            ], 200);
        },
    ]);
});
