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
            <a class="icon-btn" href="<?php echo esc_url(almerna_get_cart_url()); ?>" aria-label="Shopping Cart">
                <?php echo almerna_icon('cart'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="icon-btn__count" data-cart-count data-count="<?php echo (int) $cart_count; ?>"><?php echo (int) $cart_count; ?></span>
            </a>
        </div>
    </div>

    <div class="search-panel" data-search-panel hidden>
        <div class="container">
            <form class="search-panel__form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                <label class="visually-hidden" for="site-search-input">Search products</label>
                <input id="site-search-input" class="input" type="search" name="s" placeholder="Search lingerie, bras, nightwear..." value="<?php echo esc_attr(get_search_query()); ?>">
                <?php if (class_exists('WooCommerce')): ?>
                    <input type="hidden" name="post_type" value="product">
                <?php endif; ?>
                <button type="submit" class="btn btn--primary search-panel__submit">Search</button>
            </form>
        </div>
    </div>
</header>

<?php get_template_part('parts/mobile-menu'); ?>
