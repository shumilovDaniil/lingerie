<?php
/**
 * Template Name: About Brand
 */
defined('ABSPATH') || exit;

get_header();
get_template_part('parts/breadcrumbs', null, [
    'items' => [
        ['label' => 'Home', 'url' => home_url('/')],
        ['label' => 'About Us', 'url' => ''],
    ],
]);
?>
<main id="main-content" class="site-main">
    <div class="container page-shell">
        <section class="about-hero">
            <div class="about-hero__media">
                <?php echo almerna_asset_img('img/3x8a6643-2.webp', 'Almerna mission and craftsmanship', ['loading' => 'eager', 'sizes' => '(min-width: 768px) 50vw, 100vw']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </div>
            <div class="about-hero__body">
                <p class="about-hero__eyebrow">Our Mission</p>
                <h1>Elaborated for All Body Shapes</h1>
                <p class="about-hero__text">At Almerna, we believe comfort and elegance belong together. Every piece is thoughtfully engineered with soft fabrics, delicate lace, and supportive tailoring made to celebrate your natural silhouette.</p>
                <a class="btn btn--primary" href="<?php echo esc_url(almerna_get_shop_url()); ?>">Explore Collection</a>
            </div>
        </section>

        <section class="about-values">
            <article class="about-values__card">
                <h2 class="about-values__title">High Quality Materials</h2>
                <p class="about-values__text">Breathable European lace and silky microfiber selected for lasting softness and skin-friendly wear.</p>
            </article>
            <article class="about-values__card">
                <h2 class="about-values__title">Inclusive Fit</h2>
                <p class="about-values__text">Graded patterns tested across diverse band and cup sizes for balanced support all day.</p>
            </article>
            <article class="about-values__card">
                <h2 class="about-values__title">Effortless Care</h2>
                <p class="about-values__text">Free shipping, free 30-day returns, and complimentary gift wrapping on orders over &euro;40.</p>
            </article>
        </section>

        <?php
        if (have_posts()):
            while (have_posts()):
                the_post();
                $raw = trim((string) get_the_content());
                if ($raw !== ''):
                    ?>
                    <section class="editor-content">
                        <?php the_content(); ?>
                    </section>
                    <?php
                endif;
            endwhile;
        endif;
        ?>
    </div>
</main>
<?php get_footer(); ?>
