<?php
defined('ABSPATH') || exit;

/**
 * Read current wishlist product IDs safely (user_meta for logged-in users, cookie for guests).
 */
function almerna_get_wishlist_ids(): array {
    $raw = [];
    if (is_user_logged_in()) {
        $meta = get_user_meta(get_current_user_id(), '_almerna_wishlist', true);
        if (is_array($meta)) {
            $raw = $meta;
        }
    } elseif (!empty($_COOKIE['almerna_wishlist']) && is_string($_COOKIE['almerna_wishlist'])) {
        $decoded = json_decode(wp_unslash($_COOKIE['almerna_wishlist']), true);
        if (is_array($decoded)) {
            $raw = $decoded;
        }
    }

    $ids = array_values(array_unique(array_filter(array_map('absint', $raw))));
    return array_slice($ids, 0, 50);
}

function almerna_is_in_wishlist(int $product_id): bool {
    return in_array($product_id, almerna_get_wishlist_ids(), true);
}

function almerna_save_wishlist_ids(array $ids): array {
    $clean = array_values(array_unique(array_filter(array_map('absint', $ids))));
    $clean = array_slice($clean, 0, 50);

    if (is_user_logged_in()) {
        update_user_meta(get_current_user_id(), '_almerna_wishlist', $clean);
    }

    if (!headers_sent()) {
        setcookie('almerna_wishlist', wp_json_encode($clean), [
            'expires'  => time() + 30 * DAY_IN_SECONDS,
            'path'     => COOKIEPATH ?: '/',
            'samesite' => 'Lax',
            'httponly' => false,
        ]);
    }

    return $clean;
}

/**
 * REST endpoint to toggle a product in the wishlist.
 */
add_action('rest_api_init', function () {
    register_rest_route('almerna/v1', '/wishlist/toggle', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'product_id' => [
                'required'          => true,
                'sanitize_callback' => 'absint',
            ],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $product_id = (int) $request->get_param('product_id');
            if ($product_id <= 0 || get_post_type($product_id) !== 'product' || get_post_status($product_id) !== 'publish') {
                return new WP_REST_Response(['ok' => false, 'message' => 'Product not found.'], 404);
            }

            $ids = almerna_get_wishlist_ids();
            $idx = array_search($product_id, $ids, true);
            if ($idx !== false) {
                array_splice($ids, $idx, 1);
                $added = false;
            } else {
                $ids[] = $product_id;
                $added = true;
            }

            $saved = almerna_save_wishlist_ids($ids);

            return new WP_REST_Response([
                'ok'    => true,
                'added' => $added,
                'ids'   => $saved,
                'count' => count($saved),
            ], 200);
        },
    ]);
});
