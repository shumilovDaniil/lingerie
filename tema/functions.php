<?php
defined('ABSPATH') || exit;

require_once get_theme_file_path('inc/icons.php');
require_once get_theme_file_path('inc/assets-manifest.php');

add_action('after_setup_theme', function () {
    foreach (['title-tag', 'post-thumbnails', 'custom-logo', 'responsive-embeds', 'align-wide'] as $feature) {
        add_theme_support($feature);
    }
    add_theme_support('woocommerce', [
        'thumbnail_image_width' => 784,
        'single_image_width'    => 1000,
        'product_grid'          => [
            'default_rows'    => 4,
            'default_columns' => 3,
            'min_columns'     => 1,
            'max_columns'     => 4,
        ],
    ]);
    register_nav_menu('primary', 'Primary Menu');
    register_nav_menu('footer_main', 'Footer: Main');
    register_nav_menu('footer_info', 'Footer: Information');
    register_nav_menu('footer_company', 'Footer: Company');
});

add_action('wp_head', function () {
    $preloads = [
        'assets/fonts/historypro-two.woff2',
        'assets/fonts/apercu-regular-pro.woff2',
    ];
    foreach ($preloads as $rel) {
        if (is_file(get_theme_file_path($rel))) {
            printf(
                '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
                esc_url(get_theme_file_uri($rel))
            );
        }
    }
}, 2);

add_action('wp_enqueue_scripts', function () {
    $deps = [];
    $fonts = 'assets/fonts.css';
    if (is_file(get_theme_file_path($fonts))) {
        wp_enqueue_style('almerna-fonts', get_theme_file_uri($fonts), [], filemtime(get_theme_file_path($fonts)));
        $deps[] = 'almerna-fonts';
    }

    $styles = [
        'almerna-tokens'     => 'assets/css/tokens.css',
        'almerna-base'       => 'assets/css/base.css',
        'almerna-components' => 'assets/css/components.css',
        'almerna-layout'     => 'assets/css/layout.css',
        'almerna-catalog'    => 'assets/css/catalog.css',
    ];

    if (is_front_page()) {
        $styles['almerna-home'] = 'assets/css/home.css';
    }
    if (function_exists('is_product') && is_product()) {
        $styles['almerna-product'] = 'assets/css/product.css';
    }
    $is_shop_subpage = (function_exists('is_cart') && is_cart())
        || (function_exists('is_checkout') && is_checkout())
        || (function_exists('is_account_page') && is_account_page())
        || is_page('about')
        || is_search()
        || is_404();
    if ($is_shop_subpage) {
        $styles['almerna-shop-pages'] = 'assets/css/shop-pages.css';
    }

    foreach ($styles as $handle => $rel_path) {
        $abs = get_theme_file_path($rel_path);
        if (is_file($abs)) {
            wp_enqueue_style($handle, get_theme_file_uri($rel_path), $deps, filemtime($abs));
            $deps = [$handle];
        }
    }

    wp_enqueue_style('client-theme', get_stylesheet_uri(), $deps, filemtime(get_stylesheet_directory() . '/style.css'));

    $js_rel = 'assets/js/theme.js';
    $js_abs = get_theme_file_path($js_rel);
    if (is_file($js_abs)) {
        wp_enqueue_script('almerna-theme', get_theme_file_uri($js_rel), [], filemtime($js_abs), ['strategy' => 'defer', 'in_footer' => true]);
    }

    $cat_js_rel = 'assets/js/catalog.js';
    $cat_js_abs = get_theme_file_path($cat_js_rel);
    if (is_file($cat_js_abs)) {
        wp_enqueue_script('almerna-catalog', get_theme_file_uri($cat_js_rel), ['almerna-theme'], filemtime($cat_js_abs), ['strategy' => 'defer', 'in_footer' => true]);
        $wishlist_count = function_exists('almerna_get_wishlist_ids') ? count(almerna_get_wishlist_ids()) : 0;
        wp_localize_script('almerna-catalog', 'almernaConfig', [
            'productsUrl'   => rest_url('almerna/v1/products'),
            'wishlistUrl'   => rest_url('almerna/v1/wishlist/toggle'),
            'nonce'         => wp_create_nonce('wp_rest'),
            'wishlistCount' => $wishlist_count,
        ]);
    }
});

/**
 * Helper to return safe fallback page URLs without breaking when pages aren't created yet.
 */
function almerna_get_shop_url(): string {
    return function_exists('wc_get_page_permalink') ? (string) wc_get_page_permalink('shop') : home_url('/');
}

function almerna_get_cart_url(): string {
    return function_exists('wc_get_cart_url') ? (string) wc_get_cart_url() : home_url('/cart/');
}

function almerna_get_account_url(): string {
    return function_exists('wc_get_page_permalink') ? (string) wc_get_page_permalink('myaccount') : wp_login_url();
}

function almerna_get_cart_count(): int {
    if (function_exists('WC') && WC()->cart) {
        return (int) WC()->cart->get_cart_contents_count();
    }
    return 0;
}

/**
 * Default navigation items when WP menus are not assigned yet.
 */
function almerna_render_fallback_primary_menu(string $list_class = 'site-header__menu'): void {
    $shop = almerna_get_shop_url();
    $items = [
        ['label' => 'New Arrivals', 'url' => $shop],
        ['label' => 'Plus Size', 'url' => $shop],
        ['label' => 'Lingerie', 'url' => $shop],
        ['label' => 'Nightwear', 'url' => $shop],
        ['label' => 'Gifts', 'url' => $shop],
        ['label' => 'Collections', 'url' => $shop],
    ];
    echo '<ul class="' . esc_attr($list_class) . '">';
    foreach ($items as $item) {
        printf('<li><a href="%s">%s</a></li>', esc_url($item['url']), esc_html($item['label']));
    }
    echo '</ul>';
}

function almerna_render_fallback_footer_menu(string $location): void {
    $shop = almerna_get_shop_url();
    $groups = [
        'footer_main' => [
            ['label' => 'Shop', 'url' => $shop],
            ['label' => 'Underwear', 'url' => $shop],
            ['label' => 'Bras', 'url' => $shop],
            ['label' => 'Fitting Room', 'url' => home_url('/fitting-room/')],
        ],
        'footer_info' => [
            ['label' => 'Payments', 'url' => home_url('/payments/')],
            ['label' => 'Shipping & Delivery', 'url' => home_url('/shipping-delivery/')],
            ['label' => 'Returns', 'url' => home_url('/returns/')],
            ['label' => 'Purchase Terms', 'url' => home_url('/terms-and-conditions/')],
        ],
        'footer_company' => [
            ['label' => 'About Us', 'url' => home_url('/about/')],
            ['label' => 'Company Details', 'url' => home_url('/company-details/')],
            ['label' => 'Contact', 'url' => home_url('/contact/')],
        ],
    ];
    $items = $groups[$location] ?? [];
    echo '<ul class="site-footer__menu">';
    foreach ($items as $item) {
        printf('<li><a href="%s">%s</a></li>', esc_url($item['url']), esc_html($item['label']));
    }
    echo '</ul>';
}
