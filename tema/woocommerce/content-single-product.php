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
$asset_img     = (string) $product->get_meta('_almerna_asset_image');

// Build gallery images list (real WC media library first, curated fallback stack for demo)
$gallery_items = [];
if ($product->get_image_id()) {
    $gallery_items[] = wp_get_attachment_image($product->get_image_id(), 'woocommerce_single', false, ['loading' => 'eager', 'fetchpriority' => 'high']);
    foreach ($product->get_gallery_image_ids() as $gid) {
        $gallery_items[] = wp_get_attachment_image($gid, 'woocommerce_single', false, ['loading' => 'lazy']);
    }
} else {
    $stack_paths = array_values(array_unique(array_filter([
        $asset_img !== '' ? $asset_img : 'img/frame-313.webp',
        'img/frame-313-2.webp',
        'img/frame-313-5.webp',
        'img/frame-313-4.webp',
    ])));
    foreach ($stack_paths as $i => $rel) {
        $gallery_items[] = almerna_asset_img($rel, $product->get_name() . ' — view ' . ($i + 1), [
            'loading'       => $i === 0 ? 'eager' : 'lazy',
            'fetchpriority' => $i === 0 ? 'high' : null,
        ]);
    }
}

$is_variable = $product->is_type('variable');
$variations_data = [];
if ($is_variable && $product instanceof WC_Product_Variable) {
    foreach ($product->get_available_variations() as $v) {
        $v_obj = wc_get_product($v['variation_id']);
        $variations_data[] = [
            'variation_id'  => (int) $v['variation_id'],
            'attributes'    => $v['attributes'],
            'sku'           => $v_obj ? (string) $v_obj->get_sku() : '',
            'display_price' => html_entity_decode(wp_strip_all_tags(wc_price((float) $v['display_price'])), ENT_QUOTES, 'UTF-8'),
            'regular_price' => html_entity_decode(wp_strip_all_tags(wc_price((float) $v['display_regular_price'])), ENT_QUOTES, 'UTF-8'),
            'is_on_sale'    => ((float) $v['display_price']) < ((float) $v['display_regular_price']),
            'in_stock'      => (bool) $v['is_in_stock'],
        ];
    }
}
$color_terms = taxonomy_exists('pa_color') ? get_the_terms($product_id, 'pa_color') : [];
$size_terms  = taxonomy_exists('pa_size') ? get_the_terms($product_id, 'pa_size') : [];

$swatch_map = [
    'black'    => '#000000',
    'white'    => '#f5f5f3',
    'nude'     => '#e6cfc1',
    'burgundy' => '#5c1f24',
    'brown'    => '#352722',
];

$complete_ids = function_exists('wc_get_related_products') ? wc_get_related_products($product_id, 2) : [];
$related_ids  = function_exists('wc_get_related_products') ? wc_get_related_products($product_id, 3) : [];

$emblem = almerna_asset_img('img/image-23.webp', get_bloginfo('name'), [
    'class'   => 'pdp-details__emblem',
    'loading' => 'lazy',
]);

$bras_term = get_term_by('slug', 'bras', 'product_cat');
$bras_url  = ($bras_term && !is_wp_error($bras_term)) ? get_term_link($bras_term) : almerna_get_shop_url();
if (is_wp_error($bras_url)) {
    $bras_url = almerna_get_shop_url();
}
?>
<article id="product-<?php the_ID(); ?>"
         <?php wc_product_class('', $product); ?>
         data-product-root
         data-product-id="<?php echo (int) $product_id; ?>"
         data-product-type="<?php echo $is_variable ? 'variable' : 'simple'; ?>"
         <?php if ($is_variable): ?>data-variations="<?php echo esc_attr(wp_json_encode($variations_data)); ?>"<?php endif; ?>>
    <div class="product-detail__grid">
        <!-- Left Sticky Thumbnail Rail -->
        <div class="product-detail__thumbs" role="group" aria-label="Product gallery thumbnails">
            <?php foreach ($gallery_items as $idx => $img_html): ?>
                <button type="button"
                        class="product-detail__thumb-btn<?php echo $idx === 0 ? ' is-active' : ''; ?>"
                        data-gallery-jump="pdp-shot-<?php echo (int) $idx; ?>"
                        aria-label="View image <?php echo (int) ($idx + 1); ?>">
                    <?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </button>
            <?php endforeach; ?>
        </div>

        <!-- Center Vertical Stacked Gallery (Horizontal swipe on mobile) -->
        <div class="product-detail__gallery-wrap">
            <div class="product-detail__stack" data-gallery-stack>
                <?php foreach ($gallery_items as $idx => $img_html): ?>
                    <div class="product-detail__shot" id="pdp-shot-<?php echo (int) $idx; ?>" data-gallery-shot="<?php echo (int) $idx; ?>">
                        <?php echo $img_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="product-detail__dots" role="group" aria-label="Gallery slide indicators">
                <?php foreach ($gallery_items as $idx => $_unused): ?>
                    <button type="button"
                            class="product-detail__dot<?php echo $idx === 0 ? ' is-active' : ''; ?>"
                            data-gallery-dot="<?php echo (int) $idx; ?>"
                            data-gallery-jump="pdp-shot-<?php echo (int) $idx; ?>"
                            aria-label="Go to image <?php echo (int) ($idx + 1); ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Right Sticky Info Panel -->
        <div class="product-detail__info">
            <h1 class="product-detail__title"><?php echo esc_html($product->get_name()); ?></h1>

            <?php if ($price_html = $product->get_price_html()): ?>
                <div class="product-detail__price" data-product-price>
                    <?php echo wp_kses_post($price_html); ?>
                </div>
            <?php endif; ?>
            <?php if ($product->get_sku()): ?>
                <p class="product-detail__sku">SKU: <span data-product-sku><?php echo esc_html($product->get_sku()); ?></span></p>
            <?php endif; ?>

            <div class="product-picker">
                <div class="product-picker__head">
                    <span class="product-picker__label">
                        Color
                        <span class="product-picker__value" data-selected-color><?php
                            echo (!is_wp_error($color_terms) && !empty($color_terms))
                                ? esc_html($color_terms[0]->name)
                                : 'Black';
                        ?></span>
                    </span>
                </div>
                <div class="product-swatches" role="group" aria-label="Choose color">
                    <?php
                    $swatches = (!is_wp_error($color_terms) && !empty($color_terms))
                        ? $color_terms
                        : [(object) ['slug' => 'black', 'name' => 'Black'], (object) ['slug' => 'white', 'name' => 'Ivory']];
                    foreach ($swatches as $i => $t):
                        $hex = $swatch_map[strtolower($t->slug)] ?? '#e5e5e5';
                        ?>
                        <button type="button"
                                class="product-swatch<?php echo $i === 0 ? ' is-active' : ''; ?>"
                                data-color-option="<?php echo esc_attr($t->name); ?>"
                                data-color-slug="<?php echo esc_attr($t->slug); ?>"
                                aria-label="Color <?php echo esc_attr($t->name); ?>"
                                aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>">
                            <span class="product-swatch__dot" style="background-color: <?php echo esc_attr($hex); ?>;"></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="product-picker">
                <div class="product-picker__head">
                    <span class="product-picker__label">Band Size</span>
                    <a class="product-picker__guide" href="<?php echo esc_url(home_url('/fitting-room/')); ?>">Size Guide</a>
                </div>
                <div class="product-sizes" role="group" aria-label="Choose size">
                    <?php
                    $size_items = (!is_wp_error($size_terms) && !empty($size_terms))
                        ? $size_terms
                        : [(object) ['slug' => '30b', 'name' => '30B'], (object) ['slug' => '32b', 'name' => '32B'], (object) ['slug' => '34b', 'name' => '34B']];
                    foreach ($size_items as $i => $st):
                        ?>
                        <button type="button"
                                class="product-size-pill<?php echo $i === 0 ? ' is-active' : ''; ?>"
                                data-size-option="<?php echo esc_attr($st->name); ?>"
                                data-size-slug="<?php echo esc_attr($st->slug); ?>"
                                aria-pressed="<?php echo $i === 0 ? 'true' : 'false'; ?>">
                            <?php echo esc_html($st->name); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="product-detail__actions">
                <?php woocommerce_template_single_add_to_cart(); ?>
                <button type="button"
                        class="product-detail__wishlist-btn"
                        data-wishlist-toggle
                        data-product-id="<?php echo (int) $product_id; ?>"
                        aria-pressed="<?php echo $is_wishlisted ? 'true' : 'false'; ?>"
                        aria-label="<?php echo esc_attr($is_wishlisted ? 'Remove from wishlist' : 'Add to wishlist'); ?>">
                    <?php echo almerna_icon('heart'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </button>
            </div>

            <p class="product-detail__delivery">Free shipping &amp; 1&ndash;2 day delivery &middot; Free 30-day returns</p>

            <div class="product-detail__payments" aria-label="Accepted payment methods">
                <span>PayPal</span>
                <span>VISA</span>
                <span>Mastercard</span>
                <span>Klarna</span>
                <span>SEPA</span>
            </div>

            <div class="product-accordions">
                <details class="product-accordion" open>
                    <summary class="product-accordion__summary">
                        <span>Description</span>
                        <span class="product-accordion__sign" aria-hidden="true"></span>
                    </summary>
                    <div class="product-accordion__body">
                        <?php
                        $desc = $product->get_description();
                        echo $desc !== ''
                            ? wp_kses_post($desc)
                            : '<p>Meticulously crafted lingerie with delicate lace and breathable soft microfiber designed for effortless comfort all day.</p>';
                        ?>
                        <p><strong>Model:</strong> Height 1.72 m, Size S</p>
                    </div>
                </details>
                <details class="product-accordion">
                    <summary class="product-accordion__summary">
                        <span>Materials</span>
                        <span class="product-accordion__sign" aria-hidden="true"></span>
                    </summary>
                    <div class="product-accordion__body">
                        <p>European floral lace, silky microfiber lining, nickel-free adjusters. Hand wash cool and lay flat to dry.</p>
                    </div>
                </details>
                <details class="product-accordion">
                    <summary class="product-accordion__summary">
                        <span>Delivery &amp; Returns</span>
                        <span class="product-accordion__sign" aria-hidden="true"></span>
                    </summary>
                    <div class="product-accordion__body">
                        <p>Free shipping &amp; free returns within 30 days. Complimentary luxury gift wrap on orders over &euro;40.</p>
                    </div>
                </details>
            </div>

            <?php if (!empty($complete_ids)): ?>
                <div class="product-complete">
                    <h2 class="product-complete__title">Complete <strong>the look</strong></h2>
                    <div class="product-complete__grid">
                        <?php foreach ($complete_ids as $cid):
                            $comp = wc_get_product($cid);
                            if (!$comp) {
                                continue;
                            }
                            $c_img = $comp->get_image_id()
                                ? wp_get_attachment_image($comp->get_image_id(), 'woocommerce_thumbnail', false, ['loading' => 'lazy'])
                                : almerna_asset_img((string) $comp->get_meta('_almerna_asset_image') ?: 'img/frame-313.webp', $comp->get_name(), ['loading' => 'lazy']);
                            ?>
                            <a class="product-complete__card" href="<?php echo esc_url($comp->get_permalink()); ?>">
                                <div class="product-complete__thumb">
                                    <?php echo $c_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                </div>
                                <span><?php echo esc_html($comp->get_name()); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Product Details Editorial Band (Animated Center Slider) -->
    <section class="pdp-details">
        <h2 class="pdp-details__heading">
            <span>Product</span>
            <?php echo $emblem; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span>Details</span>
        </h2>
        <div class="pdp-slider" data-pdp-slider>
            <button type="button" class="pdp-slider__btn pdp-slider__btn--prev" data-pdp-prev aria-label="Previous detail photo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M15 18l-6-6 6-6"></path></svg>
            </button>
            <div class="pdp-slider__track">
                <button type="button" class="pdp-slider__slide" data-pdp-slide="0" aria-label="Focus photo 1">
                    <?php echo almerna_asset_img('img/3x8a5115-4-2.webp', 'Lace edge macro detail', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </button>
                <button type="button" class="pdp-slider__slide is-active" data-pdp-slide="1" aria-label="Focus photo 2">
                    <?php echo almerna_asset_img('img/3x8a5115-4.webp', 'Delicate embroidery close-up', ['loading' => 'lazy', 'class' => 'pdp-slider__img--crop-right']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </button>
                <button type="button" class="pdp-slider__slide" data-pdp-slide="2" aria-label="Focus photo 3">
                    <?php echo almerna_asset_img('img/rectangle-50.webp', 'Soft lace finish', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </button>
            </div>
            <button type="button" class="pdp-slider__btn pdp-slider__btn--next" data-pdp-next aria-label="Next detail photo">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M9 18l6-6-6-6"></path></svg>
            </button>
        </div>
        <p class="pdp-details__copy">Every body is uniquely beautiful. Our mission at Almerna is to craft delicate, supportive lingerie engineered to celebrate your natural silhouette with lasting everyday comfort.</p>
    </section>

    <!-- Find Your True Bra Size CTA -->
    <div class="pdp-fit-box">
        <svg class="pdp-fit-box__icon" viewBox="0 0 80 48" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
            <path d="M12 10v14M68 10v14M4 34c0 4 4 8 16 8s20-12 20-18c0 6 8 18 20 18s16-4 16-8M4 34c0-10 10-16 20-14s16 8 16 14M76 34c0-10-10-16-20-14s-16 8-16 14"></path>
        </svg>
        <p class="pdp-fit-box__text">Find your <strong>true bra size</strong>, and styles that are so you.</p>
        <a class="btn btn--primary" href="<?php echo esc_url(home_url('/fitting-room/')); ?>">Fitting Room</a>
    </div>

    <!-- There's More To See -->
    <?php if (!empty($related_ids)): ?>
        <section class="pdp-related">
            <h2 class="pdp-related__title">There&rsquo;s more to see</h2>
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

    <!-- Don't Miss Out Split Newsletter -->
    <section class="pdp-newsletter">
        <div class="pdp-newsletter__media">
            <?php echo almerna_asset_img('img/rectangle-50.webp', 'Almerna lace bra newsletter', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>
        <div class="pdp-newsletter__body">
            <h2 class="pdp-newsletter__title">Don&rsquo;t<br>miss out</h2>
            <p class="pdp-newsletter__sub">Sign up for new arrivals, offers, and more!</p>
            <form class="pdp-newsletter__form"
                  data-newsletter-form
                  data-endpoint="<?php echo esc_url(rest_url('almerna/v1/newsletter')); ?>"
                  data-nonce="<?php echo esc_attr(wp_create_nonce('wp_rest')); ?>"
                  novalidate>
                <label class="visually-hidden" for="pdp-newsletter-email">Email address</label>
                <input id="pdp-newsletter-email" class="input" type="email" name="email" placeholder="E-mail" autocomplete="email" required>
                <button type="submit" class="btn btn--primary btn--full">Subscribe</button>
                <p class="newsletter-form__status" data-newsletter-status role="status" aria-live="polite"></p>
                <p class="newsletter-form__consent">
                    By signing up you agree with our <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">Terms &amp; Conditions</a> and <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>.
                </p>
            </form>
        </div>
    </section>
</article>
