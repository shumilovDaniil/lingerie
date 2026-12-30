<?php get_header(); ?>
<main class="shell">
    <?php if (have_posts()):
        while (have_posts()): the_post();
            get_template_part('parts/content');
        endwhile;
        the_posts_pagination();
    else: ?>
        <h1><?php echo is_404() ? 'Page not found' : 'No posts found'; ?></h1>
    <?php endif; ?>
</main>
<?php get_footer(); ?>
