<?php
// v1.1 | 2026-12-19
/**
 * Server-side render: MU plugin breadcrumb output.
 *
 * No SCOS breadcrumb renderer → builder placeholder, nothing elsewhere
 * (stray output breaks Breakdance's AJAX handler).
 *
 * @var array $propertiesData
 */

if (!defined('ABSPATH')) {
    exit;
}

$html = '';

if (function_exists('bw_render_breadcrumbs')) {
    $html = bw_render_breadcrumbs();
} elseif (shortcode_exists('breadcrumbs')) {
    $html = do_shortcode('[breadcrumbs]');
} elseif (shortcode_exists('bw_breadcrumbs')) {
    $html = do_shortcode('[bw_breadcrumbs]');
} else {
    if (\BrighterElements\Builder_Context::is_builder()) {
        echo '<div class="bde-scos-breadcrumbs__placeholder">'
            . esc_html__('Site Essentials breadcrumbs are not available (SCOS not active).', 'site-essentials')
            . '</div>';
    }
    return;
}

echo $html;
