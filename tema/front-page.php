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

$emblem = almerna_asset_img('img/image-23.webp', get_bloginfo('name'), [
    'class'   => 'comfort-section__emblem',
    'loading' => 'lazy',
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

    <!-- Block 1: Editorial Promo Mosaic (2-up + full-width split) -->
    <section class="promo-mosaic">
        <div class="promo-mosaic__top">
            <a class="promo-mosaic__tile" href="<?php echo esc_url($bras_url); ?>">
                <?php echo almerna_asset_img('img/rectangle-33.webp', 'Must have intimates bras', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="promo-mosaic__scrim" aria-hidden="true"></span>
                <div class="promo-mosaic__content">
                    <h2 class="promo-mosaic__title">Must Have Intimates <strong>Bra</strong></h2>
                    <span class="promo-mosaic__cta">Shop Bra</span>
                </div>
            </a>
            <a class="promo-mosaic__tile" href="<?php echo esc_url($shop_url); ?>">
                <?php echo almerna_asset_img('img/rectangle-37.webp', 'Your perfect summer body', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="promo-mosaic__scrim" aria-hidden="true"></span>
                <div class="promo-mosaic__content">
                    <h2 class="promo-mosaic__title">Your Perfect Summer <strong>Body</strong></h2>
                    <span class="promo-mosaic__cta">Shop Body</span>
                </div>
            </a>
        </div>
        <a class="promo-mosaic__wide" href="<?php echo esc_url($shop_url); ?>">
            <div class="promo-mosaic__wide-content">
                <h2 class="promo-mosaic__title">Your Perfect Summer <strong>Nightwear</strong></h2>
                <span class="promo-mosaic__cta">Shop Nightwear</span>
            </div>
            <div class="promo-mosaic__wide-media">
                <?php echo almerna_asset_img('img/rectangle-37-2.webp', 'Summer nightwear collection', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
        </a>
    </section>

    <!-- Block 2: Quiz Banner -->
    <section class="home-section">
        <div class="container">
            <div class="quiz-banner">
                <?php echo almerna_asset_img('img/rectangle-37-3.webp', 'Find your bra size', ['class' => 'quiz-banner__media', 'loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="quiz-banner__scrim" aria-hidden="true"></span>
                <div class="quiz-banner__content">
                    <h2 class="quiz-banner__title">80% of women are wearing <strong>the wrong bra</strong> size, are you?</h2>
                    <a class="quiz-banner__btn" href="<?php echo esc_url($bras_url); ?>">Take our Quiz</a>
                </div>
            </div>

            <!-- Block 3: 3-column Service Strip -->
            <div class="service-strip">
                <div class="service-strip__item">
                    <svg class="service-strip__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="3" y="8" width="18" height="4"></rect>
                        <path d="M12 8v13M5 12v9h14v-9M7.5 8a2.5 2.5 0 0 1 0-5C10 3 12 8 12 8s2-5 4.5-5a2.5 2.5 0 0 1 0 5"></path>
                    </svg>
                    <div class="service-strip__body">
                        <h3 class="service-strip__title">Complimentary Gift Wrapping</h3>
                        <p class="service-strip__text">Free Luxury Gift Wrap on orders over &euro;40</p>
                        <a class="service-strip__link" href="<?php echo esc_url(home_url('/about/')); ?>">More info</a>
                    </div>
                </div>
                <div class="service-strip__item">
                    <svg class="service-strip__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <path d="M2 10h20"></path>
                    </svg>
                    <div class="service-strip__body">
                        <h3 class="service-strip__title">Pay Later with Klarna</h3>
                        <p class="service-strip__text">No interest. No fees. No credit agreement.</p>
                        <a class="service-strip__link" href="<?php echo esc_url(home_url('/payments/')); ?>">Payments</a>
                    </div>
                </div>
                <div class="service-strip__item">
                    <svg class="service-strip__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"></circle>
                        <path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"></path>
                    </svg>
                    <div class="service-strip__body">
                        <h3 class="service-strip__title">Worldwide Shipping</h3>
                        <p class="service-strip__text">International courier shipping</p>
                        <a class="service-strip__link" href="<?php echo esc_url(home_url('/shipping-delivery/')); ?>">Shipping Info</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Block 4: Comfort Carousel -->
    <section class="comfort-section">
        <div class="container comfort-section__head">
            <?php echo $emblem; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <h2 class="comfort-section__title">Almerna &ndash; we make things comfortable</h2>
        </div>
        <div class="comfort-carousel" data-carousel>
            <button type="button" class="comfort-carousel__btn comfort-carousel__btn--prev" data-carousel-prev aria-label="Previous slide">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M15 18l-6-6 6-6"></path></svg>
            </button>
            <div class="comfort-carousel__track" data-carousel-track>
                <div class="comfort-carousel__slide">
                    <?php echo almerna_asset_img('img/3x8a5115-4-2.webp', 'Delicate black lace detail', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
                <div class="comfort-carousel__slide">
                    <?php echo almerna_asset_img('img/3x8a5115-4.webp', 'Silk robe lace sleeve detail', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
                <div class="comfort-carousel__slide">
                    <?php echo almerna_asset_img('img/rectangle-50.webp', 'White floral lace bra detail', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </div>
            </div>
            <button type="button" class="comfort-carousel__btn comfort-carousel__btn--next" data-carousel-next aria-label="Next slide">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M9 18l6-6-6-6"></path></svg>
            </button>
        </div>
    </section>

    <!-- Block 5: Social Lookbook -->
    <section class="lookbook-section">
        <div class="container lookbook-section__head">
            <h2 class="lookbook-section__title">Almerna looks <strong>good</strong> at you</h2>
        </div>
        <div class="lookbook-grid">
            <a class="lookbook-tile" href="<?php echo esc_url($bras_url); ?>">
                <?php echo almerna_asset_img('img/frame-313-4.webp', 'Almerna lookbook 1', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="lookbook-tile__cta">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle></svg>
                    Shop now
                </span>
            </a>
            <a class="lookbook-tile lookbook-tile--featured" href="<?php echo esc_url($bras_url); ?>">
                <?php echo almerna_asset_img('img/frame-313-5.webp', 'Almerna lookbook 2', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="lookbook-tile__cta">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle></svg>
                    Shop now
                </span>
            </a>
            <a class="lookbook-tile" href="<?php echo esc_url($bras_url); ?>">
                <?php echo almerna_asset_img('img/frame-313-8.webp', 'Almerna lookbook 3', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="lookbook-tile__cta">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle></svg>
                    Shop now
                </span>
            </a>
            <a class="lookbook-tile" href="<?php echo esc_url($bras_url); ?>">
                <?php echo almerna_asset_img('img/frame-313-9.webp', 'Almerna lookbook 4', ['loading' => 'lazy']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="lookbook-tile__cta">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle></svg>
                    Shop now
                </span>
            </a>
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
