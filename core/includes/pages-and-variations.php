<?php
defined('ABSPATH') || exit;

/**
 * Create all required store info pages (editable in Gutenberg) once in local env.
 */
function almerna_ensure_info_pages(): void {
    $pages = [
        'payments' => [
            'title'   => 'Payments',
            'content' => "<!-- wp:heading --><h2>Accepted Payment Methods</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>We accept Visa, Mastercard, PayPal, Klarna, and SEPA bank transfers. All transactions are encrypted and processed securely.</p><!-- /wp:paragraph -->\n<!-- wp:heading --><h2>Pay Later with Klarna</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Split your purchase into interest-free installments with no hidden fees or credit agreements where eligible.</p><!-- /wp:paragraph -->",
        ],
        'shipping-delivery' => [
            'title'   => 'Shipping & Delivery',
            'content' => "<!-- wp:heading --><h2>Delivery Times &amp; Rates</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Orders placed before 14:00 CET ship the same business day. Standard courier delivery takes 1–3 business days within Germany and 3–7 business days internationally.</p><!-- /wp:paragraph -->\n<!-- wp:paragraph --><p>Enjoy complimentary shipping and free luxury gift wrapping on orders over €40.</p><!-- /wp:paragraph -->",
        ],
        'returns' => [
            'title'   => 'Returns',
            'content' => "<!-- wp:heading --><h2>30-Day Free Returns</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>You may return unworn items with original tags attached within 30 days of delivery for a full refund or exchange.</p><!-- /wp:paragraph -->\n<!-- wp:paragraph --><p>Simply contact our support team with your order number to receive a prepaid return label.</p><!-- /wp:paragraph -->",
        ],
        'terms-and-conditions' => [
            'title'   => 'Terms & Conditions',
            'content' => "<!-- wp:heading --><h2>General Terms</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>These terms govern orders placed through the Almerna online store. Replace this sample text with your final approved legal terms before launch.</p><!-- /wp:paragraph -->",
        ],
        'privacy-policy' => [
            'title'   => 'Privacy Policy',
            'content' => "<!-- wp:heading --><h2>Your Privacy Matters</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>We collect only the information required to fulfill your order, manage your account, and send updates when you subscribe. Replace this sample policy with your GDPR-compliant legal text before launch.</p><!-- /wp:paragraph -->",
        ],
        'company-details' => [
            'title'   => 'Company Details',
            'content' => "<!-- wp:heading --><h2>Legal Information</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p><strong>Almerna Lingerie</strong><br>Example Street 12, 10115 Berlin, Germany<br>Email: support@almerna.example<br>VAT / Registration: Replace with verified company details before launch.</p><!-- /wp:paragraph -->",
        ],
        'contact' => [
            'title'   => 'Contact',
            'content' => "<!-- wp:heading --><h2>Customer Support</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Our styling and support team is available Monday–Friday, 09:00–18:00 CET.</p><!-- /wp:paragraph -->\n<!-- wp:paragraph --><p>Email: <a href=\"mailto:support@almerna.example\">support@almerna.example</a><br>Questions about sizing, orders, or returns? We are happy to help.</p><!-- /wp:paragraph -->",
        ],
        'fitting-room' => [
            'title'   => 'Fitting Room',
            'content' => "<!-- wp:heading --><h2>Find Your True Bra Size</h2><!-- /wp:heading -->\n<!-- wp:paragraph --><p>Measure snugly around your ribcage just below the bust for your band size, then loosely across the fullest part of your bust for your cup size.</p><!-- /wp:paragraph -->\n<!-- wp:list --><ul><li><strong>Band should feel firm and level</strong> — it provides 80% of the support.</li><li><strong>Center gore sits flat</strong> against your sternum without gaping.</li><li><strong>Cups enclose smoothly</strong> with no spillage at the top or sides.</li></ul><!-- /wp:list -->",
        ],
    ];

    foreach ($pages as $slug => $cfg) {
        $existing = get_page_by_path($slug);
        if (!$existing) {
            wp_insert_post([
                'post_title'   => $cfg['title'],
                'post_name'    => $slug,
                'post_type'    => 'page',
                'post_status'  => 'publish',
                'post_content' => $cfg['content'],
            ]);
        } elseif ($existing->post_status !== 'publish') {
            wp_update_post([
                'ID'          => $existing->ID,
                'post_status' => 'publish',
            ]);
        }
    }
}

/**
 * Upgrade the flagship demo product (Stefi Push Up BH Schwarz) into a real WC_Product_Variable
 * with pa_color × pa_size variations, real SKUs, prices, and stock for E2E demo testing.
 */
function almerna_upgrade_demo_variable_product(): void {
    if (!class_exists('WC_Product_Variable') || !class_exists('WC_Product_Variation') || !class_exists('WC_Product_Attribute')) {
        return;
    }
    if (get_option('almerna_variable_demo_ready')) {
        return;
    }

    $post = get_page_by_path('stefi-push-up-bh-schwarz', OBJECT, 'product');
    if (!$post) {
        return;
    }

    $product_id = (int) $post->ID;
    $existing = wc_get_product($product_id);
    if (!$existing) {
        return;
    }

    $asset_img = (string) $existing->get_meta('_almerna_asset_image') ?: 'img/frame-313.webp';
    $promo_badge = (string) $existing->get_meta('_almerna_promo_badge') ?: 'New!';

    // Ensure needed terms exist
    $color_slugs = ['black', 'nude'];
    $size_slugs  = ['30b', '32b', '34b'];
    $color_ids = [];
    $size_ids  = [];
    foreach ($color_slugs as $slug) {
        $t = get_term_by('slug', $slug, 'pa_color');
        if ($t) {
            $color_ids[] = (int) $t->term_id;
        }
    }
    foreach ($size_slugs as $slug) {
        $t = get_term_by('slug', $slug, 'pa_size');
        if ($t) {
            $size_ids[] = (int) $t->term_id;
        }
    }

    // Switch post type term to 'variable'
    wp_set_object_terms($product_id, 'variable', 'product_type');
    wp_set_object_terms($product_id, $color_ids, 'pa_color');
    wp_set_object_terms($product_id, $size_ids, 'pa_size');

    $var_product = new WC_Product_Variable($product_id);
    $attr_color = new WC_Product_Attribute();
    $attr_color->set_id(wc_attribute_taxonomy_id_by_name('pa_color'));
    $attr_color->set_name('pa_color');
    $attr_color->set_options($color_ids);
    $attr_color->set_visible(true);
    $attr_color->set_variation(true);

    $attr_size = new WC_Product_Attribute();
    $attr_size->set_id(wc_attribute_taxonomy_id_by_name('pa_size'));
    $attr_size->set_name('pa_size');
    $attr_size->set_options($size_ids);
    $attr_size->set_visible(true);
    $attr_size->set_variation(true);

    $var_product->set_attributes([$attr_color, $attr_size]);
    $var_product->set_sku('ALM-STEFI');
    $var_product->set_stock_status('instock');
    $var_product->update_meta_data('_almerna_asset_image', $asset_img);
    $var_product->update_meta_data('_almerna_promo_badge', $promo_badge);
    $var_product->save();

    // Create 6 concrete variations with distinct SKUs & prices
    $price_matrix = [
        'black' => ['regular' => '89', 'sale' => '69'],
        'nude'  => ['regular' => '95', 'sale' => '74'],
    ];

    foreach ($color_slugs as $color) {
        foreach ($size_slugs as $size) {
            $variation = new WC_Product_Variation();
            $variation->set_parent_id($product_id);
            $variation->set_attributes([
                'pa_color' => $color,
                'pa_size'  => $size,
            ]);
            $variation->set_regular_price($price_matrix[$color]['regular']);
            $variation->set_sale_price($price_matrix[$color]['sale']);
            $variation->set_sku(strtoupper('ALM-STEFI-' . $color . '-' . $size));
            $variation->set_manage_stock(true);
            $variation->set_stock_quantity(10);
            $variation->set_stock_status('instock');
            $variation->save();
        }
    }

    WC_Product_Variable::sync($product_id);
    wc_delete_product_transients($product_id);

    // Enable Cash on Delivery gateway locally so E2E checkout test completes without real payment keys
    $cod = get_option('woocommerce_cod_settings', []);
    if (!is_array($cod)) {
        $cod = [];
    }
    $cod['enabled'] = 'yes';
    $cod['title'] = 'Test Order (Demo COD)';
    $cod['description'] = 'Demo payment method for local checkout testing.';
    update_option('woocommerce_cod_settings', $cod);

    update_option('almerna_variable_demo_ready', 1);
}
