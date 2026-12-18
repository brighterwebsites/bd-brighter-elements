<?php
// v1.1 | 2026-12-19
/**
 * Server-side render: MU plugin TLDR output. Empty when no field value.
 *
 * No [tldr] shortcode (SCOS not active) → builder placeholder, nothing
 * elsewhere (stray output breaks Breakdance's AJAX handler).
 *
 * @var array $propertiesData
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!shortcode_exists('tldr')) {
    if (\BrighterElements\Builder_Context::is_builder()) {
        echo '<div class="bde-scos-tldr__placeholder">'
            . esc_html__('Site Essentials TL;DR is not available (SCOS not active).', 'site-essentials')
            . '</div>';
    }
    return;
}

echo do_shortcode('[tldr]');
