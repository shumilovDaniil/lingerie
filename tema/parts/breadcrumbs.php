<?php
defined('ABSPATH') || exit;

$items = $args['items'] ?? [];
if (empty($items) && function_exists('woocommerce_breadcrumb') && (is_woocommerce() || is_cart() || is_checkout())) {
    woocommerce_breadcrumb([
        'delimiter'   => ' <span class="breadcrumbs__sep" aria-hidden="true">/</span> ',
        'wrap_before' => '<nav class="breadcrumbs" aria-label="Breadcrumb"><div class="container">',
        'wrap_after'  => '</div></nav>',
        'before'      => '',
        'after'       => '',
        'home'        => 'Home',
    ]);
    return;
}

if (empty($items)) {
    return;
}
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <div class="container">
        <ol class="breadcrumbs__list">
            <?php
            $last_index = count($items) - 1;
            foreach ($items as $idx => $item):
                $is_last = ($idx === $last_index);
                ?>
                <li>
                    <?php if (!$is_last && !empty($item['url'])): ?>
                        <a class="breadcrumbs__link" href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
                    <?php else: ?>
                        <span class="breadcrumbs__current" aria-current="page"><?php echo esc_html($item['label']); ?></span>
                    <?php endif; ?>
                </li>
                <?php if (!$is_last): ?>
                    <li class="breadcrumbs__sep" aria-hidden="true">/</li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ol>
    </div>
</nav>
