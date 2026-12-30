<?php
defined('ABSPATH') || exit;

/**
 * Helper: ensure WooCommerce cart & session are initialized inside REST requests.
 */
function almerna_ensure_wc_cart(): ?WC_Cart {
    if (!function_exists('WC')) {
        return null;
    }
    if (WC()->cart === null && function_exists('wc_load_cart')) {
        wc_load_cart();
    }
    if (WC()->cart instanceof WC_Cart) {
        WC()->cart->get_cart();
    }
    return WC()->cart instanceof WC_Cart ? WC()->cart : null;
}

/**
 * Build safe JSON payload representing current WooCommerce cart state.
 */
function almerna_get_cart_payload(): array {
    $cart = almerna_ensure_wc_cart();
    if (!$cart) {
        return ['items' => [], 'count' => 0, 'subtotal' => '', 'cart_url' => home_url('/cart/'), 'checkout_url' => home_url('/checkout/')];
    }

    $items = [];
    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
        $product = $cart_item['data'] ?? null;
        if (!$product instanceof WC_Product) {
            continue;
        }
        $parent_id = $product->is_type('variation') ? $product->get_parent_id() : $product->get_id();
        $parent = $parent_id ? wc_get_product($parent_id) : $product;

        $img_url = '';
        if ($product->get_image_id()) {
            $img_url = (string) wp_get_attachment_image_url($product->get_image_id(), 'woocommerce_thumbnail');
        } elseif ($parent && ($asset = (string) $parent->get_meta('_almerna_asset_image'))) {
            $img_url = get_theme_file_uri('assets/' . ltrim($asset, '/'));
        }

        $meta_parts = [];
        if (!empty($cart_item['variation']) && is_array($cart_item['variation'])) {
            foreach ($cart_item['variation'] as $attr_key => $attr_val) {
                if ($attr_val === '') {
                    continue;
                }
                $label = wc_attribute_label(str_replace('attribute_', '', $attr_key));
                $meta_parts[] = $label . ': ' . ucfirst((string) $attr_val);
            }
        }

        $items[] = [
            'key'        => (string) $cart_item_key,
            'product_id' => (int) $parent_id,
            'title'      => $parent ? $parent->get_name() : $product->get_name(),
            'url'        => $parent ? $parent->get_permalink() : $product->get_permalink(),
            'image'      => esc_url_raw($img_url),
            'meta'       => implode(' · ', $meta_parts),
            'qty'        => (int) $cart_item['quantity'],
            'price'      => html_entity_decode(wp_strip_all_tags(wc_price((float) $product->get_price())), ENT_QUOTES, 'UTF-8'),
            'line_total' => html_entity_decode(wp_strip_all_tags(wc_price((float) $cart_item['line_subtotal'])), ENT_QUOTES, 'UTF-8'),
        ];
    }

    return [
        'items'        => $items,
        'count'        => (int) $cart->get_cart_contents_count(),
        'subtotal'     => html_entity_decode(wp_strip_all_tags(wc_price((float) $cart->get_subtotal())), ENT_QUOTES, 'UTF-8'),
        'cart_url'     => wc_get_cart_url(),
        'checkout_url' => wc_get_checkout_url(),
    ];
}

/**
 * REST endpoints for Cart Drawer: GET /cart, POST /cart/add, POST /cart/update, POST /cart/remove.
 */
add_action('rest_api_init', function () {
    register_rest_route('almerna/v1', '/cart', [
        'methods'             => WP_REST_Server::READABLE,
        'permission_callback' => '__return_true',
        'callback'            => fn() => new WP_REST_Response(almerna_get_cart_payload(), 200),
    ]);

    register_rest_route('almerna/v1', '/cart/add', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'product_id'   => ['required' => true, 'sanitize_callback' => 'absint'],
            'quantity'     => ['default' => 1, 'sanitize_callback' => 'absint'],
            'variation_id' => ['default' => 0, 'sanitize_callback' => 'absint'],
            'variation'    => ['default' => []],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $cart = almerna_ensure_wc_cart();
            if (!$cart) {
                return new WP_REST_Response(['ok' => false, 'message' => 'Cart unavailable.'], 500);
            }

            $product_id   = (int) $request->get_param('product_id');
            $quantity     = max(1, min(99, (int) $request->get_param('quantity')));
            $variation_id = (int) $request->get_param('variation_id');
            $raw_var      = $request->get_param('variation');
            $variation    = [];
            if (is_array($raw_var)) {
                foreach ($raw_var as $k => $v) {
                    $variation[sanitize_key($k)] = sanitize_title((string) $v);
                }
            }

            $added = $cart->add_to_cart($product_id, $quantity, $variation_id, $variation);
            if (!$added) {
                return new WP_REST_Response(['ok' => false, 'message' => 'Could not add this product to cart. Please select available options.'], 400);
            }

            $cart->calculate_totals();
            if (WC()->session) {
                WC()->session->set_customer_session_cookie(true);
                if (method_exists(WC()->session, 'save_data')) {
                    WC()->session->save_data();
                }
            }

            $payload = almerna_get_cart_payload();
            $payload['ok'] = true;
            return new WP_REST_Response($payload, 200);
        },
    ]);

    register_rest_route('almerna/v1', '/cart/update', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'key'      => ['required' => true, 'sanitize_callback' => 'sanitize_text_field'],
            'quantity' => ['required' => true, 'sanitize_callback' => 'absint'],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $cart = almerna_ensure_wc_cart();
            if (!$cart) {
                return new WP_REST_Response(['ok' => false], 500);
            }
            $key = (string) $request->get_param('key');
            $qty = min(99, (int) $request->get_param('quantity'));
            if ($qty <= 0) {
                $cart->remove_cart_item($key);
            } else {
                $cart->set_quantity($key, $qty, true);
            }
            $cart->calculate_totals();
            if (WC()->session && method_exists(WC()->session, 'save_data')) {
                WC()->session->save_data();
            }
            $payload = almerna_get_cart_payload();
            $payload['ok'] = true;
            return new WP_REST_Response($payload, 200);
        },
    ]);

    register_rest_route('almerna/v1', '/cart/remove', [
        'methods'             => WP_REST_Server::CREATABLE,
        'permission_callback' => '__return_true',
        'args'                => [
            'key' => ['required' => true, 'sanitize_callback' => 'sanitize_text_field'],
        ],
        'callback'            => function (WP_REST_Request $request) {
            $cart = almerna_ensure_wc_cart();
            if (!$cart) {
                return new WP_REST_Response(['ok' => false], 500);
            }
            $cart->remove_cart_item((string) $request->get_param('key'));
            $cart->calculate_totals();
            if (WC()->session && method_exists(WC()->session, 'save_data')) {
                WC()->session->save_data();
            }
            $payload = almerna_get_cart_payload();
            $payload['ok'] = true;
            return new WP_REST_Response($payload, 200);
        },
    ]);
});
