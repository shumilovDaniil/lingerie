<?php
defined('ABSPATH') || exit;

get_header();

$shop_url = almerna_get_shop_url();
$bras_term = get_term_by('slug', 'bras', 'product_cat');
$bras_url = ($bras_term && !is_wp_error($bras_term)) ? get_term_link($bras_term) : $shop_url;
if (is_wp_error($bras_url)) {
    $bras_url = $shop_url;
}

$hero_img = almerna_asset_img('img/rectangle-33.webp', 'Almerna new season lingerie collection', [
    'class'         => 'home-hero__media',
    'loading'       => 'eager',
    'fetchpriority' => 'high',
]);

$featured_products = [];
if (function_exists('wc_get_products')) {
    $featured_products = wc_get_products([
        'status'  => 'publish',
        'limit'   => 6,
        'orderby' => 'menu_order',
        'order'   => 'ASC',
    ]);
}
?>
<main id="main-content" class="site-main">
    <section class="home-hero-wrap">
        <div class="container--wide">
            <div class="home-hero">
                <div class="home-hero__content">
                    <h1 class="home-hero__title">New Season Collection</h1>
                    <p class="home-hero__subtitle">Free Luxury Gift Wrap on orders over &euro;40. Thoughtfully crafted lingerie for every shape.</p>
                    <div class="home-hero__actions">
                        <a class="btn btn--primary" href="<?php echo esc_url($bras_url); ?>">Shop Now</a>
                        <a class="btn btn--outline" href="<?php echo esc_url($shop_url); ?>">Explore Catalog</a>
                    </div>
                </div>
                <div class="home-hero__media-wrap">
                    <?php echo $hero_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="home-section__head">
                <h2 class="home-section__title">Shop Our Trending Products</h2>
            </div>
            <div class="category-grid">
                <a class="category-tile" href="<?php echo esc_url($bras_url); ?>">
                    <?php echo almerna_asset_img('img/rectangle-37.webp', 'Bras collection', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="category-tile__scrim" aria-hidden="true"></span>
                    <span class="category-tile__label">Bras</span>
                </a>
                <a class="category-tile" href="<?php echo esc_url($shop_url); ?>">
                    <?php echo almerna_asset_img('img/rectangle-37-2.webp', 'Body collection', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="category-tile__scrim" aria-hidden="true"></span>
                    <span class="category-tile__label">Body</span>
                </a>
                <a class="category-tile" href="<?php echo esc_url($shop_url); ?>">
                    <?php echo almerna_asset_img('img/rectangle-37-3.webp', 'Nightwear collection', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="category-tile__scrim" aria-hidden="true"></span>
                    <span class="category-tile__label">Nightwear</span>
                </a>
            </div>
        </div>
    </section>

    <?php if (!empty($featured_products)): ?>
        <section class="home-section home-section--subtle">
            <div class="container">
                <div class="home-section__head">
                    <h2 class="home-section__title">Shop Our Products</h2>
                </div>
                <ul class="product-grid" data-product-grid data-view="2">
                    <?php
                    global $product;
                    foreach ($featured_products as $item) {
                        $product = $item;
                        wc_get_template_part('content', 'product');
                    }
                    wp_reset_postdata();
                    ?>
                </ul>
                <div class="home-section__footer">
                    <a class="btn btn--primary" href="<?php echo esc_url($bras_url); ?>">View All Products</a>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="home-section">
        <div class="container">
            <div class="promo-split">
                <a class="promo-card" href="<?php echo esc_url($bras_url); ?>">
                    <?php echo almerna_asset_img('img/rectangle-50.webp', 'Must have intimates', ['loading' => 'lazy', 'sizes' => '(min-width: 768px) 50vw, 100vw']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="promo-card__scrim" aria-hidden="true"></span>
                    <div class="promo-card__content">
                        <p class="promo-card__eyebrow">Must Have Intimates</p>
                        <h2 class="promo-card__title">Bras</h2>
                        <span class="promo-card__link">Shop Bra</span>
                    </div>
                </a>
                <a class="promo-card" href="<?php echo esc_url($shop_url); ?>">
                    <?php echo almerna_asset_img('img/3x8a5115-4-2.webp', 'Your perfect summer', ['loading' => 'lazy', 'sizes' => '(min-width: 768px) 50vw, 100vw']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <span class="promo-card__scrim" aria-hidden="true"></span>
                    <div class="promo-card__content">
                        <p class="promo-card__eyebrow">Your Perfect Summer</p>
                        <h2 class="promo-card__title">Body &amp; Sets</h2>
                        <span class="promo-card__link">Shop Body</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="home-section home-section--subtle">
        <div class="container">
            <div class="service-grid">
                <div>
                    <h3 class="service-item__title">Complimentary Gift Wrapping</h3>
                    <p class="service-item__text">Free luxury gift wrap on orders over &euro;40.</p>
                </div>
                <div>
                    <h3 class="service-item__title">Free Shipping &amp; Returns</h3>
                    <p class="service-item__text">Fast delivery and hassle-free 30-day returns.</p>
                </div>
                <div>
                    <h3 class="service-item__title">Elaborated for All Shapes</h3>
                    <p class="service-item__text">High-quality materials crafted for everyday comfort.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="container">
            <div class="editorial-banner">
                <div class="editorial-banner__media">
                    <?php echo almerna_asset_img('img/rectangle-39.webp', 'Almerna fitting guide', ['loading' => 'lazy', 'sizes' => '(min-width: 768px) 55vw, 100vw']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
                <div class="editorial-banner__body">
                    <h2>80% of women are wearing the wrong bra size</h2>
                    <p class="editorial-banner__text">Explore our curated sizing and silhouettes meticulously designed to fit, flatter, and support comfortably all day.</p>
                    <a class="btn btn--outline" href="<?php echo esc_url($bras_url); ?>">Find Your Fit</a>
                </div>
            </div>
        </div>
    </section>

    <?php
    if (have_posts()):
        while (have_posts()):
            the_post();
            $raw_content = trim((string) get_the_content());
            $plain_content = trim(wp_strip_all_tags($raw_content));
            $is_starter_placeholder = strpos($plain_content, 'Open “Pages → Home” to add your first block.') !== false
                || strpos($plain_content, 'Откройте «Страницы → Главная»') !== false;
            if ($raw_content !== '' && !$is_starter_placeholder):
                ?>
                <section class="home-section">
                    <div class="container editor-content">
                        <?php the_content(); ?>
                    </div>
                </section>
                <?php
            endif;
        endwhile;
    endif;
    ?>
</main>
<?php get_footer(); ?>
