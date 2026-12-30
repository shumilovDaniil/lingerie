<?php
defined('ABSPATH') || exit;

/**
 * Return inline SVG markup from tema/assets/icons/ mapped by semantic key.
 */
function almerna_icon(string $name, string $class = '', string $aria_label = ''): string {
    static $cache = [];

    $map = [
        'search'       => 'search.svg',
        'heart'        => 'group-299-2.svg',
        'user'         => 'user.svg',
        'cart'         => 'group-300-3.svg',
        'burger'       => 'frame-2054-4.svg',
        'caret'        => 'vector-10.svg',
        'chevron-down' => 'chevron-down.svg',
        'chevron-up'   => 'chevron-up.svg',
        'arrow-right'  => 'arrow-right.svg',
        'close'        => 'x.svg',
        'check'        => 'check.svg',
        'social'       => 'frame-1952-4.svg',
    ];

    if (!isset($map[$name])) {
        return '';
    }

    $file = $map[$name];
    if (!isset($cache[$file])) {
        $path = get_theme_file_path('assets/icons/' . $file);
        $cache[$file] = is_file($path) ? (string) file_get_contents($path) : '';
    }

    $svg = $cache[$file];
    if ($svg === '') {
        return '';
    }

    $attrs = [];
    if ($class !== '') {
        $attrs[] = 'class="' . esc_attr($class) . '"';
    }
    if ($aria_label !== '') {
        $attrs[] = 'role="img"';
        $attrs[] = 'aria-label="' . esc_attr($aria_label) . '"';
    } else {
        $attrs[] = 'aria-hidden="true"';
    }
    $attrs[] = 'focusable="false"';

    return (string) preg_replace('/<svg\b/', '<svg ' . implode(' ', $attrs), $svg, 1);
}
