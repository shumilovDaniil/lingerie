<?php
defined('ABSPATH') || exit;

get_header();
?>
<main id="main-content" class="site-main">
    <div class="container error-page">
        <p class="error-page__code" aria-hidden="true">404</p>
        <h1>Page not found</h1>
        <p class="empty-state__text">The page you are looking for may have been moved or no longer exists.</p>
        <div class="error-page__actions">
            <a class="btn btn--primary" href="<?php echo esc_url(home_url('/')); ?>">Back to Home</a>
            <a class="btn btn--outline" href="<?php echo esc_url(almerna_get_shop_url()); ?>">Shop Collection</a>
        </div>
    </div>
</main>
<?php get_footer(); ?>
