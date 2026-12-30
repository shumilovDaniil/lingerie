<?php
defined('ABSPATH') || exit;
add_action('after_setup_theme', function () {
    foreach (['title-tag','post-thumbnails','custom-logo','responsive-embeds','align-wide'] as $feature) {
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

add_action('wp_enqueue_scripts', function () {
    $fonts = 'assets/fonts.css';
    $deps = [];
    if (is_file(get_theme_file_path($fonts))) {
        wp_enqueue_style('client-fonts', get_theme_file_uri($fonts), [], filemtime(get_theme_file_path($fonts)));
        $deps[] = 'client-fonts';
    }
    wp_enqueue_style('client-theme', get_stylesheet_uri(), $deps, filemtime(get_stylesheet_directory().'/style.css'));
});
