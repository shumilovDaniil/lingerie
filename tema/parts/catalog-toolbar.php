<?php
defined('ABSPATH') || exit;

$base_url = is_product_category() ? get_term_link(get_queried_object()) : almerna_get_shop_url();
if (is_wp_error($base_url)) {
    $base_url = home_url('/shop/');
}

$filters = function_exists('almerna_get_active_catalog_filters')
    ? almerna_get_active_catalog_filters()
    : ['color' => [], 'size' => [], 'min_price' => '', 'max_price' => '', 'orderby' => ''];

$colors = taxonomy_exists('pa_color') ? get_terms(['taxonomy' => 'pa_color', 'hide_empty' => false]) : [];
$sizes  = taxonomy_exists('pa_size') ? get_terms(['taxonomy' => 'pa_size', 'hide_empty' => false]) : [];

$swatch_map = [
    'black'    => '#000000',
    'white'    => '#ffffff',
    'nude'     => '#e6cfc1',
    'beige'    => '#e6cfc1',
    'red'      => '#bd3735',
    'burgundy' => '#5c1f24',
    'brown'    => '#352722',
    'pink'     => '#e8b4bc',
];

$sort_options = [
    'menu_order' => 'Default',
    'date'       => 'Newest',
    'price'      => 'Low to High',
    'price-desc' => 'High to Low',
    'popularity' => 'Popular',
];
$current_orderby = $filters['orderby'] ?: 'menu_order';
$has_active = !empty($filters['color']) || !empty($filters['size']) || $filters['min_price'] !== '' || $filters['max_price'] !== '';
?>
<div class="catalog-toolbar">
    <div class="container">
        <form method="get" action="<?php echo esc_url($base_url); ?>" class="catalog-toolbar__row">
            <div class="catalog-toolbar__filters">
                <?php if (!is_wp_error($colors) && !empty($colors)): ?>
                    <details class="filter-dd">
                        <summary class="filter-dd__summary">
                            <span>Color</span>
                            <?php echo almerna_icon('chevron-down', 'filter-dd__chevron'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </summary>
                        <div class="filter-dd__panel">
                            <ul class="filter-dd__list">
                                <?php foreach ($colors as $term):
                                    $checked = in_array($term->slug, $filters['color'], true);
                                    $hex = $swatch_map[strtolower($term->slug)] ?? '#999999';
                                    ?>
                                    <li>
                                        <label class="filter-dd__option">
                                            <input type="checkbox" name="filter_color[]" value="<?php echo esc_attr($term->slug); ?>" <?php checked($checked); ?>>
                                            <span class="filter-dd__swatch" style="background-color: <?php echo esc_attr($hex); ?>;" aria-hidden="true"></span>
                                            <span><?php echo esc_html($term->name); ?></span>
                                        </label>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="submit" class="btn btn--primary btn--full filter-dd__apply">Apply</button>
                        </div>
                    </details>
                <?php endif; ?>

                <?php if (!is_wp_error($sizes) && !empty($sizes)): ?>
                    <details class="filter-dd">
                        <summary class="filter-dd__summary">
                            <span>Size</span>
                            <?php echo almerna_icon('chevron-down', 'filter-dd__chevron'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </summary>
                        <div class="filter-dd__panel">
                            <ul class="filter-dd__list">
                                <?php foreach ($sizes as $term):
                                    $checked = in_array($term->slug, $filters['size'], true);
                                    ?>
                                    <li>
                                        <label class="filter-dd__option">
                                            <input type="checkbox" name="filter_size[]" value="<?php echo esc_attr($term->slug); ?>" <?php checked($checked); ?>>
                                            <span><?php echo esc_html($term->name); ?></span>
                                        </label>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="submit" class="btn btn--primary btn--full filter-dd__apply">Apply</button>
                        </div>
                    </details>
                <?php endif; ?>

                <details class="filter-dd">
                    <summary class="filter-dd__summary">
                        <span>Price</span>
                        <?php echo almerna_icon('chevron-down', 'filter-dd__chevron'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </summary>
                    <div class="filter-dd__panel">
                        <div class="filter-dd__price-row">
                            <label class="visually-hidden" for="filter-min-price">Minimum price</label>
                            <input id="filter-min-price" class="filter-dd__price-input" type="number" name="min_price" min="0" step="1" placeholder="Min €" value="<?php echo esc_attr($filters['min_price']); ?>">
                            <label class="visually-hidden" for="filter-max-price">Maximum price</label>
                            <input id="filter-max-price" class="filter-dd__price-input" type="number" name="max_price" min="0" step="1" placeholder="Max €" value="<?php echo esc_attr($filters['max_price']); ?>">
                        </div>
                        <button type="submit" class="btn btn--primary btn--full filter-dd__apply">Apply</button>
                    </div>
                </details>
            </div>

            <div class="catalog-toolbar__controls">
                <div class="view-toggle" role="group" aria-label="Grid columns">
                    <button type="button" class="view-toggle__btn" data-view-set="1" aria-pressed="false" aria-label="Single column view">1</button>
                    <button type="button" class="view-toggle__btn" data-view-set="2" aria-pressed="true" aria-label="Two column view">2</button>
                </div>

                <label class="sort-select">
                    <span class="sort-select__label">Sort</span>
                    <select class="sort-select__control" name="orderby" onchange="this.form.submit()" aria-label="Sort products">
                        <?php foreach ($sort_options as $val => $label): ?>
                            <option value="<?php echo esc_attr($val); ?>" <?php selected($current_orderby, $val); ?>><?php echo esc_html($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
        </form>
    </div>
</div>

<?php if ($has_active): ?>
    <div class="active-filters">
        <div class="container active-filters__row">
            <div class="active-filters__chips">
                <?php
                foreach ($filters['size'] as $slug):
                    $remaining = array_diff($filters['size'], [$slug]);
                    $url = !empty($remaining) ? add_query_arg('filter_size', implode(',', $remaining)) : remove_query_arg('filter_size');
                    ?>
                    <a class="chip" href="<?php echo esc_url($url); ?>" aria-label="Remove size filter <?php echo esc_attr(strtoupper($slug)); ?>">
                        <span><?php echo esc_html(strtoupper($slug)); ?></span>
                        <span class="chip__remove"><?php echo almerna_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    </a>
                <?php endforeach; ?>

                <?php
                foreach ($filters['color'] as $slug):
                    $remaining = array_diff($filters['color'], [$slug]);
                    $url = !empty($remaining) ? add_query_arg('filter_color', implode(',', $remaining)) : remove_query_arg('filter_color');
                    $hex = $swatch_map[strtolower($slug)] ?? '#999999';
                    ?>
                    <a class="chip" href="<?php echo esc_url($url); ?>" aria-label="Remove color filter <?php echo esc_attr($slug); ?>">
                        <span class="chip__swatch" style="background-color: <?php echo esc_attr($hex); ?>;" aria-hidden="true"></span>
                        <span><?php echo esc_html(ucfirst($slug)); ?></span>
                        <span class="chip__remove"><?php echo almerna_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    </a>
                <?php endforeach; ?>

                <?php if ($filters['min_price'] !== '' || $filters['max_price'] !== ''):
                    $min_label = $filters['min_price'] !== '' ? '€' . $filters['min_price'] : '€0';
                    $max_label = $filters['max_price'] !== '' ? '€' . $filters['max_price'] : '+';
                    $url = remove_query_arg(['min_price', 'max_price']);
                    ?>
                    <a class="chip" href="<?php echo esc_url($url); ?>" aria-label="Remove price filter">
                        <span><?php echo esc_html($min_label . '–' . $max_label); ?></span>
                        <span class="chip__remove"><?php echo almerna_icon('close'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                    </a>
                <?php endif; ?>
            </div>
            <a class="active-filters__clear" href="<?php echo esc_url($base_url); ?>">Clear All</a>
        </div>
    </div>
<?php endif; ?>
