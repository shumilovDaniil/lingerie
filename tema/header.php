<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content">Skip to content</a>

<div class="announcement-bar">
    <div class="announcement-bar__inner">
        <div class="announcement-bar__meta">
            <span>EUR</span>
            <span>Germany</span>
        </div>
        <p class="announcement-bar__text">Free shipping &amp; free returns</p>
        <div class="announcement-bar__meta announcement-bar__meta--right">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>">Support</a>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="container--wide site-header__bar">
        <div class="site-header__left">
            <button type="button"
                    class="icon-btn icon-btn--burger site-header__mobile-only"
                    data-drawer-open
                    aria-expanded="false"
                    aria-label="Open menu">
                <?php echo almerna_icon('burger'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
            <button type="button"
                    class="icon-btn site-header__mobile-only"
                    data-search-toggle
                    aria-expanded="false"
                    aria-label="Search">
                <?php echo almerna_icon('search'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
            <div class="site-header__desktop-only">
                <?php get_template_part('parts/logo'); ?>
            </div>
        </div>

        <div class="site-header__logo site-header__mobile-only">
            <?php get_template_part('parts/logo'); ?>
        </div>

        <nav class="site-header__nav" aria-label="Primary Menu">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-header__menu',
                ]);
            } else {
                almerna_render_fallback_primary_menu('site-header__menu');
            }
            ?>
        </nav>

        <div class="site-header__right">
            <button type="button"
                    class="icon-btn site-header__desktop-only"
                    data-search-toggle
                    aria-expanded="false"
                    aria-label="Search">
                <?php echo almerna_icon('search'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
            <a class="icon-btn" href="<?php echo esc_url(home_url('/wishlist/')); ?>" aria-label="Wishlist">
                <?php echo almerna_icon('heart'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="icon-btn__count" data-wishlist-count data-count="0">0</span>
            </a>
            <a class="icon-btn site-header__desktop-only" href="<?php echo esc_url(almerna_get_account_url()); ?>" aria-label="My Account">
                <?php echo almerna_icon('user'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </a>
            <?php $cart_count = almerna_get_cart_count(); ?>
            <a class="icon-btn" href="<?php echo esc_url(almerna_get_cart_url()); ?>" data-cart-open aria-expanded="false" aria-label="Shopping Cart">
                <?php echo almerna_icon('cart'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="icon-btn__count" data-cart-count data-count="<?php echo (int) $cart_count; ?>"><?php echo (int) $cart_count; ?></span>
            </a>
        </div>
    </div>
</header>

<div class="search-overlay"
     data-search-overlay
     data-endpoint="<?php echo esc_url(rest_url('almerna/v1/search')); ?>"
     role="dialog"
     aria-modal="true"
     aria-label="Search products"
     aria-hidden="true">
    <div class="search-overlay__backdrop" data-search-close></div>
    <div class="search-overlay__panel">
        <div class="container">
            <div class="search-overlay__top">
                <form class="search-overlay__form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" data-search-form>
                    <?php echo almerna_icon('search', 'search-overlay__icon'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <label class="visually-hidden" for="site-search-input">Search products</label>
                    <input id="site-search-input"
                           class="search-overlay__input"
                           type="search"
                           name="s"
                           placeholder="Search bras, lace, push up, nightwear..."
                           autocomplete="off"
                           value="<?php echo esc_attr(get_search_query()); ?>"
                           data-search-input>
                    <?php if (class_exists('WooCommerce')): ?>
                        <input type="hidden" name="post_type" value="product">
                    <?php endif; ?>
                </form>
                <button type="button" class="icon-btn" data-search-close aria-label="Close search">
                    <?php echo almerna_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </button>
            </div>

            <div class="search-overlay__chips">
                <span class="search-overlay__chips-label">Popular:</span>
                <?php foreach (['Push Up', 'Lace', 'Soft', 'Bralette', 'T-Shirt'] as $chip): ?>
                    <button type="button" class="search-overlay__chip" data-search-chip="<?php echo esc_attr($chip); ?>"><?php echo esc_html($chip); ?></button>
                <?php endforeach; ?>
            </div>

            <p class="search-overlay__status" data-search-status role="status" aria-live="polite"></p>
            <div class="search-overlay__results" data-search-results></div>
            <div class="search-overlay__more" data-search-more hidden></div>
        </div>
    </div>
</div>

<?php get_template_part('parts/mobile-menu'); ?>
