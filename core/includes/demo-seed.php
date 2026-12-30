<?php
defined('ABSPATH') || exit;

/**
 * Seed local demo catalog ONLY in local Playground (127.0.0.1 / localhost) once.
 */
function almerna_seed_demo_catalog(): array {
    if (!function_exists('wc_create_attribute') || !class_exists('WC_Product_Simple')) {
        return ['ok' => false, 'reason' => 'woocommerce_missing'];
    }
    if (get_option('almerna_demo_seeded')) {
        return ['ok' => true, 'reason' => 'already_seeded'];
    }

    // Disable WooCommerce "Coming Soon" mode for local development
    update_option('woocommerce_coming_soon', 'no');
    update_option('woocommerce_store_pages_only', 'no');

    // Store currency -> EUR
    update_option('woocommerce_currency', 'EUR');
    update_option('woocommerce_currency_pos', 'right_space');
    update_option('woocommerce_price_decimal_sep', ',');
    update_option('woocommerce_price_thousand_sep', ' ');

    // Create global attributes: pa_color, pa_size
    $attrs = [
        'color' => ['name' => 'Color', 'terms' => ['Black', 'White', 'Nude', 'Burgundy', 'Brown']],
        'size'  => ['name' => 'Size',  'terms' => ['30B', '30C', '32B', '32C', '34B', '34C']],
    ];
    foreach ($attrs as $slug => $cfg) {
        $tax = 'pa_' . $slug;
        if (!taxonomy_exists($tax)) {
            $id = wc_create_attribute([
                'name'         => $cfg['name'],
                'slug'         => $slug,
                'type'         => 'select',
                'order_by'     => 'menu_order',
                'has_archives' => false,
            ]);
            if (!is_wp_error($id)) {
                register_taxonomy($tax, ['product'], ['hierarchical' => false, 'label' => $cfg['name']]);
            }
        }
        if (taxonomy_exists($tax)) {
            foreach ($cfg['terms'] as $term_name) {
                if (!term_exists($term_name, $tax)) {
                    wp_insert_term($term_name, $tax);
                }
            }
        }
    }

    // Category: Bras
    $cat = term_exists('bras', 'product_cat');
    if (!$cat) {
        $cat = wp_insert_term('Bras', 'product_cat', [
            'slug'        => 'bras',
            'description' => "You're spoiled for choice with our wide range of bras, meticulously made to fit, flatter and fascinate.",
        ]);
    }
    $bras_term_id = is_array($cat) ? (int) $cat['term_id'] : (int) $cat;

    // 12 demo products mapped to optimized tema/assets/img/frame-313*.webp
    $items = [
        ['Stefi Push Up BH Schwarz',   'img/frame-313.webp',    89, 69, 'New!',      ['black'],    ['30b', '32b']],
        ['Almerna Lace Balconette',    'img/frame-313-2.webp',  79, 59, '3 for $30', ['black'],    ['30c', '32c']],
        ['Clara Soft Cup Bra',         'img/frame-313-11.webp', 95, 69, 'New!',      ['black'],    ['32b', '34b']],
        ['Sienna Plunge Underwire',    'img/frame-313-4.webp',  69, 0,  'New!',      ['black'],    ['30b', '34c']],
        ['Amelie Sheer Mesh Set',      'img/frame-313-5.webp',  74, 0,  'New!',      ['black'],    ['32c', '34b']],
        ['Verona Satin Push Up',       'img/frame-313-6.webp',  82, 0,  'New!',      ['nude'],     ['30b', '30c']],
        ['Lina Embroidered Bralette',  'img/frame-313-7.webp',  69, 49, '3 for $30', ['white'],    ['32b', '32c']],
        ['Elena Minimalist Contour',   'img/frame-313-8.webp',  85, 0,  '',          ['black'],    ['34b', '34c']],
        ['Mila Lace Triangle Bra',     'img/frame-313-9.webp',  92, 69, 'New!',      ['nude'],     ['30b', '32b']],
        ['Sophia Everyday Push Up',    'img/frame-313-10.webp', 69, 0,  'New!',      ['black'],    ['30c', '34c']],
        ['Nora Smooth T-Shirt Bra',    'img/frame-313-11.webp', 76, 59, '3 for $30', ['nude'],     ['32b', '34b']],
        ['Iris Sheer Lace Bralette',   'img/frame-313.webp',    88, 69, 'New!',      ['brown'],    ['30b', '32c']],
    ];

    $created = 0;
    foreach ($items as $idx => $row) {
        [$name, $img, $regular, $sale, $badge, $colors, $sizes] = $row;
        $product = new WC_Product_Simple();
        $product->set_name($name);
        $product->set_status('publish');
        $product->set_catalog_visibility('visible');
        $product->set_regular_price((string) $regular);
        if ($sale > 0) {
            $product->set_sale_price((string) $sale);
        }
        $product->set_category_ids([$bras_term_id]);
        $product->set_menu_order($idx);
        $product->update_meta_data('_almerna_asset_image', $img);
        if ($badge !== '') {
            $product->update_meta_data('_almerna_promo_badge', $badge);
        }
        $pid = $product->save();
        if ($pid) {
            if (taxonomy_exists('pa_color')) {
                wp_set_object_terms($pid, $colors, 'pa_color');
            }
            if (taxonomy_exists('pa_size')) {
                wp_set_object_terms($pid, $sizes, 'pa_size');
            }
            $created++;
        }
    }

    // Create Wishlist page if missing
    if (!get_page_by_path('wishlist')) {
        wp_insert_post([
            'post_title'     => 'Wishlist',
            'post_name'      => 'wishlist',
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'page_template'  => 'page-wishlist.php',
            'post_content'   => '',
        ]);
    }

    // Create About page if missing
    if (!get_page_by_path('about')) {
        wp_insert_post([
            'post_title'     => 'About Us',
            'post_name'      => 'about',
            'post_type'      => 'page',
            'post_status'    => 'publish',
            'page_template'  => 'page-about.php',
            'post_content'   => '',
        ]);
    }

    // Ensure clean permalinks work after seeding
    update_option('almerna_demo_seeded', 1);
    flush_rewrite_rules(false);

    return ['ok' => true, 'created' => $created];
}

// Run automatically once ONLY on local hosts (127.0.0.1 / localhost)
add_action('init', function () {
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if (!preg_match('/^(127\.0\.0\.1|localhost)(:\d+)?$/', $host)) {
        return;
    }
    if (!get_option('almerna_demo_seeded') && function_exists('wc_create_attribute')) {
        almerna_seed_demo_catalog();
    } elseif (get_option('woocommerce_coming_soon') !== 'no') {
        update_option('woocommerce_coming_soon', 'no');
        update_option('woocommerce_store_pages_only', 'no');
    }
    if (!get_page_by_path('about')) {
        wp_insert_post([
            'post_title'    => 'About Us',
            'post_name'     => 'about',
            'post_type'     => 'page',
            'post_status'   => 'publish',
            'page_template' => 'page-about.php',
            'post_content'  => '',
        ]);
    }
    // Replace blank/unindexed Clara image with real manifest photo frame-313-11.webp
    if (!get_option('almerna_fixed_blank_img_v2')) {
        $blank = get_page_by_path('clara-soft-cup-bra', OBJECT, 'product');
        if ($blank) {
            $p = wc_get_product($blank->ID);
            if ($p) {
                $p->update_meta_data('_almerna_asset_image', 'img/frame-313-11.webp');
                $p->save();
            }
        }
        update_option('almerna_fixed_blank_img_v2', 1);
    }
    // Ensure clean info pages and demo variable product (local Playground only)
    almerna_ensure_info_pages();
    almerna_upgrade_demo_variable_product();
}, 30);
