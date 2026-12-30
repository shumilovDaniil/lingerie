<?php
/**
 * The Template for displaying all single products.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 1.6.4
 */
defined('ABSPATH') || exit;

get_header();
get_template_part('parts/breadcrumbs');
?>
<main id="main-content" class="site-main">
    <div class="container product-detail">
        <?php wc_print_notices(); ?>
        <?php while (have_posts()): ?>
            <?php the_post(); ?>
            <?php wc_get_template_part('content', 'single-product'); ?>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer(); ?>
