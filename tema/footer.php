<?php
defined('ABSPATH') || exit;

$footer_groups = [
    'footer_main'    => 'Main',
    'footer_info'    => 'Information',
    'footer_company' => 'Company',
];
$emblem = almerna_asset_img('img/image-23.webp', get_bloginfo('name'), ['loading' => 'eager']);
?>
<footer class="site-footer">
    <div class="container">
        <div class="site-footer__top">
            <div class="site-footer__emblem">
                <?php if ($emblem !== ''): ?>
                    <?php echo $emblem; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <?php endif; ?>
            </div>

            <div class="site-footer__cols">
                <?php foreach ($footer_groups as $location => $title): ?>
                    <details class="site-footer__group" data-footer-accordion open>
                        <summary class="site-footer__heading">
                            <span><?php echo esc_html($title); ?></span>
                            <?php echo almerna_icon('chevron-down', 'site-footer__chevron'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </summary>
                        <?php
                        if (has_nav_menu($location)) {
                            wp_nav_menu([
                                'theme_location' => $location,
                                'container'      => false,
                                'menu_class'     => 'site-footer__menu',
                            ]);
                        } else {
                            almerna_render_fallback_footer_menu($location);
                        }
                        ?>
                    </details>
                <?php endforeach; ?>
            </div>

            <div class="site-footer__newsletter">
                <h2 class="site-footer__newsletter-title">Join Our Mailing List</h2>
                <?php get_template_part('parts/newsletter-form'); ?>
            </div>
        </div>

        <div class="site-footer__bottom">
            <div class="site-footer__legal">
                <span>&copy;<?php echo esc_html(wp_date('Y') . '. ' . get_bloginfo('name')); ?></span>
                <a href="<?php echo esc_url(home_url('/terms-and-conditions/')); ?>">Terms &amp; Conditions</a>
                <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Policy</a>
            </div>
            <div class="site-footer__social" aria-label="Social media">
                <?php echo almerna_icon('social', '', 'Facebook and Instagram'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
        </div>
    </div>
</footer>
<?php get_template_part('parts/cart-drawer'); ?>
<?php wp_footer(); ?>
</body>
</html>
