<?php
/**
 * The template for displaying product content within loops.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */
defined('ABSPATH') || exit;

global $product;
if (empty($product) || !$product->is_visible()) {
    return;
}

$product_id   = $product->get_id();
$permalink    = $product->get_permalink();
$is_wishlisted = function_exists('almerna_is_in_wishlist') && almerna_is_in_wishlist($product_id);

$promo_badge = (string) $product->get_meta('_almerna_promo_badge');
$created_ts  = $product->get_date_created() ? $product->get_date_created()->getTimestamp() : 0;
$is_new      = $created_ts > 0 && (time() - $created_ts) < 30 * DAY_IN_SECONDS;
$badge_text  = $promo_badge !== '' ? $promo_badge : ($is_new ? 'New!' : '');

$asset_fallback = (string) $product->get_meta('_almerna_asset_image');
$img_html = '';
if ($product->get_image_id()) {
    $img_html = $product->get_image('woocommerce_thumbnail', ['loading' => 'lazy']);
} elseif ($asset_fallback !== '') {
    $img_html = almerna_asset_img($asset_fallback, $product->get_name(), ['loading' => 'lazy']);
} else {
    $img_html = wc_placeholder_img('woocommerce_thumbnail');
}
?>
<li <?php wc_product_class('product-card', $product); ?>>
    <div class="product-card__media">
        <a class="product-card__img-link" href="<?php echo esc_url($permalink); ?>">
            <?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </a>
        <div class="product-card__overlay">
            <div class="product-card__badges">
                <?php if ($badge_text !== ''): ?>
                    <span class="product-card__badge"><?php echo esc_html($badge_text); ?></span>
                <?php endif; ?>
            </div>
            <button type="button"
                    class="product-card__wishlist"
                    data-wishlist-toggle
                    data-product-id="<?php echo (int) $product_id; ?>"
                    aria-pressed="<?php echo $is_wishlisted ? 'true' : 'false'; ?>"
                    aria-label="<?php echo esc_attr($is_wishlisted ? 'Remove from wishlist' : 'Add to wishlist'); ?>">
                <?php echo almerna_icon('heart'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
        </div>
    </div>

    <div class="product-card__info">
        <h2 class="product-card__title">
            <a href="<?php echo esc_url($permalink); ?>"><?php echo esc_html($product->get_name()); ?></a>
        </h2>
        <?php if ($price_html = $product->get_price_html()): ?>
            <div class="product-card__price">
                <?php echo wp_kses_post($price_html); ?>
            </div>
        <?php endif; ?>
    </div>
</li>
