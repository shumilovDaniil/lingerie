<article <?php post_class(); ?>>
    <?php if (is_singular()): ?>
        <h1 class="page-shell__title"><?php the_title(); ?></h1>
        <div class="editor-content">
            <?php the_content(); wp_link_pages(); ?>
        </div>
    <?php else: ?>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php the_excerpt(); ?>
    <?php endif; ?>
</article>
