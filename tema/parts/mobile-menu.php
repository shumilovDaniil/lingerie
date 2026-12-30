<?php
defined('ABSPATH') || exit;
?>
<div class="drawer" data-drawer hidden role="dialog" aria-modal="true" aria-label="Navigation menu">
    <div class="drawer__backdrop" data-drawer-close></div>
    <div class="drawer__panel">
        <div class="drawer__head">
            <span class="drawer__title">Menu</span>
            <button type="button" class="icon-btn" data-drawer-close aria-label="Close menu">
                <?php echo almerna_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
        </div>
        <div class="drawer__body">
            <nav aria-label="Mobile menu">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu([
                        'theme_location' => 'primary',
                        'container'      => false,
                        'menu_class'     => 'drawer__menu',
                    ]);
                } else {
                    almerna_render_fallback_primary_menu('drawer__menu');
                }
                ?>
            </nav>
            <div class="drawer__links">
                <a href="<?php echo esc_url(almerna_get_account_url()); ?>">My Account</a>
                <a href="<?php echo esc_url(home_url('/wishlist/')); ?>">Wishlist</a>
                <a href="<?php echo esc_url(home_url('/contact/')); ?>">Support</a>
            </div>
        </div>
    </div>
</div>
