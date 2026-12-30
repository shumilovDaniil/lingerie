<?php
defined('ABSPATH') || exit;
if (has_custom_logo()):
    the_custom_logo();
else:
    $logo_html = almerna_asset_img('img/image-20.webp', get_bloginfo('name'), ['loading' => 'eager']);
    ?>
    <a class="site-header__logo" href="<?php echo esc_url(home_url('/')); ?>" rel="home">
        <?php if ($logo_html !== ''): ?>
            <?php echo $logo_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        <?php else: ?>
            <span class="site-header__logo-text"><?php echo esc_html(get_bloginfo('name')); ?></span>
        <?php endif; ?>
    </a>
<?php endif; ?>
