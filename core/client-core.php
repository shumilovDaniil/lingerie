<?php
/**
 * Plugin Name: Client Core
 * Description: Общая функциональность проекта и создание стартовой страницы в Playground.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

add_action('before_woocommerce_init', function () {
    if (class_exists(\Automattic\WooCommerce\Utilities\FeaturesUtil::class)) {
        \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
            'custom_order_tables',
            __FILE__,
            true
        );
    }
});

function client_starter_setup() {
    if (get_option('client_starter_initialized') || get_option('page_on_front')) return;
    if (get_page_by_path('home')) return;
    if (get_option('blogname') === 'My WordPress Website') update_option('blogname', 'Almerna');
    $id = wp_insert_post([
        'post_title' => 'Home',
        'post_name' => 'home',
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_content' => '<!-- wp:paragraph --><p>Open “Pages → Home” to add your first block.</p><!-- /wp:paragraph -->'
    ], true);
    if (is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
    update_option('page_on_front', $id);
    update_option('show_on_front', 'page');
    update_option('client_starter_initialized', 1);
}
