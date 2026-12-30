<?php
/**
 * Template Name: Wishlist
 */
defined('ABSPATH') || exit;

get_header();
get_template_part('parts/breadcrumbs', null, [
    'items' => [
        ['label' => 'Home', 'url' => home_url('/')],
        ['label' => 'Wishlist', 'url' => ''],
    ],
]);

$ids = function_exists('almerna_get_wishlist_ids') ? almerna_get_wishlist_ids() : [];
$products = [];
if (!empty($ids) && function_exists('wc_get_products')) {
    $products = wc_get_products([
        'include' => $ids,
        'status'  => 'publish',
        'limit'   => 50,
    ]);
}
?>
<main id="main-content" class="site-main">
    <section class="category-hero">
        <div class="container">
            <h1 class="category-hero__title">Wishlist</h1>
        </div>
    </section>

    <section class="catalog-section">
        <div class="container">
            <?php if (!empty($products)): ?>
                <ul class="product-grid" data-product-grid data-view="2">
                    <?php
                    global $product;
                    foreach ($products as $item) {
                        $product = $item;
                        wc_get_template_part('content', 'product');
                    }
                    wp_reset_postdata();
                    ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <h2>Nothing there yet</h2>
                    <p class="empty-state__text">Add products to your wishlist while browsing the catalog.</p>
                    <a class="btn btn--primary" href="<?php echo esc_url(almerna_get_shop_url()); ?>">Return to Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
