<?php get_header(); ?>
<main id="main-content" class="site-main">
    <div class="container page-shell">
        <?php if (have_posts()):
            while (have_posts()): the_post();
                get_template_part('parts/content');
            endwhile;
            the_posts_pagination();
        else: ?>
            <h1 class="page-shell__title"><?php echo is_404() ? 'Page not found' : 'No posts found'; ?></h1>
        <?php endif; ?>
    </div>
</main>
<?php get_footer(); ?>
