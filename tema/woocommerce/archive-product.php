<?php
/**
 * The Template for displaying product archives, including the main shop page.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.6.0
 */
defined('ABSPATH') || exit;

get_header();

get_template_part('parts/breadcrumbs');

$term = is_product_category() ? get_queried_object() : null;
$cat_slug = ($term instanceof WP_Term) ? $term->slug : '';
$page_title = woocommerce_page_title(false);
$description = '';
if ($term instanceof WP_Term && term_description($term)) {
    $description = term_description($term);
}
?>
<main id="main-content" class="site-main">
    <section class="category-hero">
        <div class="container">
            <h1 class="category-hero__title"><?php echo esc_html($page_title); ?></h1>
            <?php if ($description !== ''): ?>
                <div class="category-hero__desc"><?php echo wp_kses_post($description); ?></div>
            <?php else: ?>
                <p class="category-hero__desc">You're spoiled for choice with our wide range of lingerie, meticulously made to fit, flatter and fascinate.</p>
            <?php endif; ?>
        </div>
    </section>

    <?php get_template_part('parts/catalog-toolbar'); ?>

    <section class="catalog-section">
        <div class="container">
            <?php wc_print_notices(); ?>

            <?php if (woocommerce_product_loop()): ?>
                <?php
                woocommerce_product_loop_start();
                while (have_posts()) {
                    the_post();
                    wc_get_template_part('content', 'product');
                }
                woocommerce_product_loop_end();

                global $wp_query;
                $current_page = max(1, (int) get_query_var('paged'));
                $max_pages = (int) $wp_query->max_num_pages;
                $per_page = (int) $wp_query->get('posts_per_page') ?: 9;
                ?>

                <?php if ($max_pages > 1): ?>
                    <div class="catalog-more">
                        <?php if ($current_page < $max_pages): ?>
                            <button type="button"
                                    class="btn btn--primary catalog-more__btn"
                                    data-load-more
                                    data-next-page="<?php echo (int) ($current_page + 1); ?>"
                                    data-max-page="<?php echo (int) $max_pages; ?>"
                                    data-per-page="<?php echo (int) $per_page; ?>"
                                    data-category="<?php echo esc_attr($cat_slug); ?>">
                                Load more
                            </button>
                        <?php endif; ?>
                        <div class="catalog-more__fallback" data-pagination-fallback>
                            <?php woocommerce_pagination(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h2>No products found</h2>
                    <p class="empty-state__text">Try adjusting or clearing your selected filters.</p>
                    <a class="btn btn--primary" href="<?php echo esc_url(almerna_get_shop_url()); ?>">View all products</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
