<?php
defined('ABSPATH') || exit;

get_header();
$query_text = get_search_query();
get_template_part('parts/breadcrumbs', null, [
    'items' => [
        ['label' => 'Home', 'url' => home_url('/')],
        ['label' => 'Search', 'url' => ''],
    ],
]);
?>
<main id="main-content" class="site-main">
    <section class="category-hero">
        <div class="container">
            <h1 class="category-hero__title">Search Results</h1>
            <?php if ($query_text !== ''): ?>
                <p class="category-hero__desc">Showing results for &ldquo;<?php echo esc_html($query_text); ?>&rdquo;</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="catalog-section">
        <div class="container">
            <?php if (have_posts()):
                $products_found = [];
                $other_posts = [];
                while (have_posts()) {
                    the_post();
                    if (get_post_type() === 'product' && function_exists('wc_get_product')) {
                        $products_found[] = wc_get_product(get_the_ID());
                    } else {
                        $other_posts[] = get_post();
                    }
                }
                if (!empty($products_found)):
                    ?>
                    <ul class="product-grid" data-product-grid data-view="2">
                        <?php
                        global $product;
                        foreach ($products_found as $item) {
                            if (!$item) {
                                continue;
                            }
                            $product = $item;
                            wc_get_template_part('content', 'product');
                        }
                        wp_reset_postdata();
                        ?>
                    </ul>
                    <?php
                endif;
                if (!empty($other_posts)):
                    ?>
                    <div class="search-results-list">
                        <?php foreach ($other_posts as $p): ?>
                            <article class="search-results-item">
                                <h2><a href="<?php echo esc_url(get_permalink($p)); ?>"><?php echo esc_html(get_the_title($p)); ?></a></h2>
                                <p><?php echo esc_html(wp_trim_words(wp_strip_all_tags($p->post_content), 24)); ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                    <?php
                endif;
                the_posts_pagination();
            else: ?>
                <div class="empty-state">
                    <h2>Nothing found</h2>
                    <p class="empty-state__text">We could not find any matching items. Try another keyword or explore our catalog.</p>
                    <a class="btn btn--primary" href="<?php echo esc_url(almerna_get_shop_url()); ?>">Browse Catalog</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
