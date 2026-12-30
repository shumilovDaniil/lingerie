<?php
defined('ABSPATH') || exit;

/**
 * Allow reasonable customer passwords (min strength 2 instead of strict 3) for smoother registration.
 */
add_filter('woocommerce_min_password_strength', fn() => 2);

/**
 * Enable WooCommerce My Account registration automatically in local Playground.
 */
add_action('init', function () {
    if (get_option('woocommerce_enable_myaccount_registration') !== 'yes') {
        update_option('woocommerce_enable_myaccount_registration', 'yes');
        update_option('woocommerce_registration_generate_username', 'yes');
        update_option('woocommerce_registration_generate_password', 'no');
    }
}, 25);

/**
 * Save extra registration fields (First Name, Last Name, Newsletter Opt-in) on WooCommerce registration.
 */
add_action('woocommerce_created_customer', function (int $customer_id) {
    if (!empty($_POST['billing_first_name'])) {
        $first = sanitize_text_field(wp_unslash($_POST['billing_first_name']));
        update_user_meta($customer_id, 'first_name', $first);
        update_user_meta($customer_id, 'billing_first_name', $first);
    }
    if (!empty($_POST['billing_last_name'])) {
        $last = sanitize_text_field(wp_unslash($_POST['billing_last_name']));
        update_user_meta($customer_id, 'last_name', $last);
        update_user_meta($customer_id, 'billing_last_name', $last);
    }
    if (!empty($_POST['almerna_marketing_optin'])) {
        update_user_meta($customer_id, '_almerna_marketing_optin', '1');
    }
});

/**
 * Validate privacy/terms checkbox on custom registration form when submitted via WooCommerce form.
 */
add_filter('woocommerce_registration_errors', function (WP_Error $errors) {
    if (isset($_POST['almerna_register_form']) && empty($_POST['almerna_terms'])) {
        $errors->add('terms_error', 'Please agree to the Terms & Conditions and Privacy Policy.');
    }
    return $errors;
});

/**
 * Save My Details & My Sizes profile fields for logged-in customer (non-admin supported).
 */
add_action('init', function () {
    if (empty($_POST['almerna_save_profile'])) {
        return;
    }
    if (!is_user_logged_in()) {
        return;
    }
    if (empty($_POST['almerna_profile_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['almerna_profile_nonce'])), 'almerna_save_profile')) {
        return;
    }

    $uid = get_current_user_id();
    $first = isset($_POST['first_name']) ? sanitize_text_field(wp_unslash($_POST['first_name'])) : '';
    $last  = isset($_POST['last_name']) ? sanitize_text_field(wp_unslash($_POST['last_name'])) : '';
    $email = isset($_POST['account_email']) ? sanitize_email(wp_unslash($_POST['account_email'])) : '';

    $user_update = [
        'ID'         => $uid,
        'first_name' => $first,
        'last_name'  => $last,
    ];
    if ($email !== '' && is_email($email)) {
        $existing = email_exists($email);
        if (!$existing || (int) $existing === $uid) {
            $user_update['user_email'] = $email;
        }
    }
    wp_update_user($user_update);
    update_user_meta($uid, 'billing_first_name', $first);
    update_user_meta($uid, 'billing_last_name', $last);

    update_user_meta($uid, '_almerna_marketing_optin', !empty($_POST['marketing_optin']) ? '1' : '0');
    update_user_meta($uid, '_almerna_birth_month', isset($_POST['birth_month']) ? sanitize_text_field(wp_unslash($_POST['birth_month'])) : '');
    update_user_meta($uid, '_almerna_birth_day', isset($_POST['birth_day']) ? absint($_POST['birth_day']) : 0);
    update_user_meta($uid, '_almerna_bra_band', isset($_POST['bra_band']) ? sanitize_text_field(wp_unslash($_POST['bra_band'])) : '');
    update_user_meta($uid, '_almerna_bra_cup', isset($_POST['bra_cup']) ? sanitize_text_field(wp_unslash($_POST['bra_cup'])) : '');
    update_user_meta($uid, '_almerna_underwear_size', isset($_POST['underwear_size']) ? sanitize_text_field(wp_unslash($_POST['underwear_size'])) : '');

    if (function_exists('wc_add_notice')) {
        wc_add_notice('Your profile details and sizes have been saved.', 'success');
    }
    wp_safe_redirect(wc_get_page_permalink('myaccount'));
    exit;
});

/**
 * REST endpoint for password recovery email step (returns confirmation cleanly in UI).
 */
add_action('rest_api_init', function () {
    register_rest_route('almerna/v1', '/auth/recover', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'email' => [
                'required'          => true,
                'sanitize_callback' => 'sanitize_email',
            ],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $email = (string) $request->get_param('email');
            if (!is_email($email)) {
                return new WP_REST_Response(['ok' => false, 'message' => 'Please enter a valid email address.'], 400);
            }
            // Trigger native WP password reset safely without revealing account existence
            if (email_exists($email) && function_exists('retrieve_password')) {
                retrieve_password($email);
            }
            return new WP_REST_Response([
                'ok'      => true,
                'message' => 'An email with a link to reset your password was sent to ' . $email . '.',
            ], 200);
        },
    ]);
});
