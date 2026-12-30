<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="shell mast">
    <?php if (has_custom_logo()): the_custom_logo(); else: ?>
        <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html(get_bloginfo('name')); ?></a>
    <?php endif; ?>
    <?php if (has_nav_menu('primary')) wp_nav_menu(['theme_location'=>'primary','container'=>'nav','container_aria_label'=>'Primary Menu']); ?>
</header>
