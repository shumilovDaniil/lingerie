<?php
/**
 * Plugin Name: Client Core
 * Description: Общая функциональность проекта и создание стартовой страницы в Playground.
 * Version: 1.0.0
 */
defined('ABSPATH') || exit;

require_once __DIR__ . '/includes/catalog.php';
require_once __DIR__ . '/includes/wishlist.php';
require_once __DIR__ . '/includes/search.php';
require_once __DIR__ . '/includes/cart-drawer.php';
require_once __DIR__ . '/includes/profile.php';
require_once __DIR__ . '/includes/pages-and-variations.php';
require_once __DIR__ . '/includes/demo-seed.php';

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
        'post_content' => ''
    ], true);
    if (is_wp_error($id)) wp_die(esc_html($id->get_error_message()));
    update_option('page_on_front', $id);
    update_option('show_on_front', 'page');
    update_option('client_starter_initialized', 1);
}

/**
 * REST API endpoint for footer newsletter subscription.
 */
add_action('rest_api_init', function () {
    register_rest_route('almerna/v1', '/newsletter', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'email' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_email',
                'validate_callback' => function ($value) {
                    return is_string($value) && is_email($value);
                },
            ],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $email = strtolower((string) $request->get_param('email'));
            if (!is_email($email)) {
                return new WP_REST_Response([
                    'ok'      => false,
                    'message' => 'Please enter a valid email address.',
                ], 400);
            }

            $list = get_option('almerna_newsletter_subscribers', []);
            if (!is_array($list)) {
                $list = [];
            }

            if (isset($list[$email])) {
                return new WP_REST_Response([
                    'ok'      => true,
                    'message' => 'You are already subscribed.',
                ], 200);
            }

            $list[$email] = current_time('mysql', true);
            update_option('almerna_newsletter_subscribers', $list, false);

            return new WP_REST_Response([
                'ok'      => true,
                'message' => 'Thank you for subscribing!',
            ], 201);
        },
    ]);
});
