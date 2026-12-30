<?php
/**
 * The template for displaying product content in the single-product.php template.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */
defined('ABSPATH') || exit;

global $product;
if (empty($product) || !($product instanceof WC_Product)) {
    return;
}

if (post_password_required()) {
    echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    return;
}

$product_id    = $product->get_id();
$is_wishlisted = function_exists('almerna_is_in_wishlist') && almerna_is_in_wishlist($product_id);
$promo_badge   = (string) $product->get_meta('_almerna_promo_badge');
$asset_img     = (string) $product->get_meta('_almerna_asset_image');

$main_img_html = '';
if ($product->get_image_id()) {
    $main_img_html = wp_get_attachment_image($product->get_image_id(), 'woocommerce_single', false, ['loading' => 'eager', 'fetchpriority' => 'high']);
} elseif ($asset_img !== '') {
    $main_img_html = almerna_asset_img($asset_img, $product->get_name(), ['loading' => 'eager', 'fetchpriority' => 'high']);
} else {
    $main_img_html = wc_placeholder_img('woocommerce_single');
}

$gallery_ids = $product->get_gallery_image_ids();
$color_terms = taxonomy_exists('pa_color') ? get_the_terms($product_id, 'pa_color') : [];
$size_terms  = taxonomy_exists('pa_size') ? get_the_terms($product_id, 'pa_size') : [];

$related_ids = function_exists('wc_get_related_products') ? wc_get_related_products($product_id, 3) : [];
?>
<article id="product-<?php the_ID(); ?>" <?php wc_product_class('', $product); ?>>
    <div class="product-detail__grid">
        <div class="product-detail__gallery">
            <div class="product-detail__main-img">
                <?php echo $main_img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
            <?php if (!empty($gallery_ids)): ?>
                <div class="product-detail__thumbs">
                    <?php foreach ($gallery_ids as $gid): ?>
                        <?php echo wp_get_attachment_image($gid, 'woocommerce_thumbnail', false, ['loading' => 'lazy']); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="product-detail__info">
            <?php if ($promo_badge !== ''): ?>
                <span class="product-detail__badge"><?php echo esc_html($promo_badge); ?></span>
            <?php endif; ?>

            <h1 class="product-detail__title"><?php echo esc_html($product->get_name()); ?></h1>

            <?php if ($price_html = $product->get_price_html()): ?>
                <div class="product-detail__price">
                    <?php echo wp_kses_post($price_html); ?>
                </div>
            <?php endif; ?>

            <?php if ($product->get_short_description()): ?>
                <div class="product-detail__short">
                    <?php echo wp_kses_post(apply_filters('woocommerce_short_description', $product->get_short_description())); ?>
                </div>
            <?php endif; ?>

            <?php if ((!is_wp_error($color_terms) && !empty($color_terms)) || (!is_wp_error($size_terms) && !empty($size_terms))): ?>
                <div class="product-detail__attrs">
                    <?php if (!is_wp_error($color_terms) && !empty($color_terms)): ?>
                        <span><strong>Color:</strong> <?php echo esc_html(implode(', ', wp_list_pluck($color_terms, 'name'))); ?></span>
                    <?php endif; ?>
                    <?php if (!is_wp_error($size_terms) && !empty($size_terms)): ?>
                        <span><strong>Size:</strong> <?php echo esc_html(implode(', ', wp_list_pluck($size_terms, 'name'))); ?></span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="product-detail__actions">
                <?php woocommerce_template_single_add_to_cart(); ?>
                <button type="button"
                        class="btn btn--outline btn--full product-detail__wishlist-btn"
                        data-wishlist-toggle
                        data-product-id="<?php echo (int) $product_id; ?>"
                        aria-pressed="<?php echo $is_wishlisted ? 'true' : 'false'; ?>"
                        aria-label="<?php echo esc_attr($is_wishlisted ? 'Remove from wishlist' : 'Add to wishlist'); ?>">
                    <?php echo almerna_icon('heart'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span><?php echo $is_wishlisted ? 'Saved in Wishlist' : 'Add to Wishlist'; ?></span>
                </button>
            </div>

            <div class="product-accordions">
                <details class="product-accordion" open>
                    <summary class="product-accordion__summary">
                        <span>Description</span>
                        <?php echo almerna_icon('chevron-down', 'product-accordion__chevron'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </summary>
                    <div class="product-accordion__body">
                        <?php
                        $desc = $product->get_description();
                        echo $desc !== '' ? wp_kses_post($desc) : '<p>Meticulously crafted lingerie designed for everyday comfort and effortless elegance.</p>';
                        ?>
                    </div>
                </details>
                <details class="product-accordion">
                    <summary class="product-accordion__summary">
                        <span>Materials &amp; Care</span>
                        <?php echo almerna_icon('chevron-down', 'product-accordion__chevron'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </summary>
                    <div class="product-accordion__body">
                        <p>Delicate lace and soft microfiber blend. Hand wash cool with mild detergent and lay flat to dry.</p>
                    </div>
                </details>
                <details class="product-accordion">
                    <summary class="product-accordion__summary">
                        <span>Delivery &amp; Returns</span>
                        <?php echo almerna_icon('chevron-down', 'product-accordion__chevron'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </summary>
                    <div class="product-accordion__body">
                        <p>Free shipping &amp; free returns within 30 days. Complimentary gift wrapping on orders over &euro;40.</p>
                    </div>
                </details>
            </div>
        </div>
    </div>

    <?php if (!empty($related_ids)): ?>
        <section class="product-related">
            <h2 class="product-related__title">Complete the look</h2>
            <ul class="product-grid" data-product-grid data-view="2">
                <?php
                $orig_product = $product;
                foreach ($related_ids as $rid) {
                    $rel = wc_get_product($rid);
                    if (!$rel || !$rel->is_visible()) {
                        continue;
                    }
                    $product = $rel;
                    wc_get_template_part('content', 'product');
                }
                $product = $orig_product;
                wp_reset_postdata();
                ?>
            </ul>
        </section>
    <?php endif; ?>
</article>
