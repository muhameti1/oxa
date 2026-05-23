<?php
/**
 * Asset enqueue.
 *
 * Loads global tokens + base styles, then dynamically enqueues
 * each component stylesheet only when that component appears on the page.
 *
 * @package Oxa
 */

declare(strict_types=1);

namespace Oxa\Theme\Enqueue;

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style(
        'oxa-tokens',
        OXA_THEME_URI . 'assets/css/tokens.css',
        [],
        OXA_THEME_VERSION
    );

    wp_enqueue_style(
        'oxa-base',
        OXA_THEME_URI . 'assets/css/main.css',
        ['oxa-tokens'],
        OXA_THEME_VERSION
    );

    wp_enqueue_script(
        'oxa-main',
        OXA_THEME_URI . 'assets/js/main.js',
        [],
        OXA_THEME_VERSION,
        ['strategy' => 'defer', 'in_footer' => true]
    );
});

/**
 * Register all component stylesheets so the renderer can request them
 * lazily as it renders each component.
 */
add_action('wp_enqueue_scripts', static function (): void {
    $components = \Oxa\Theme\ComponentLoader::all();

    foreach ($components as $name => $component) {
        $relative = "components/{$name}/styles.css";
        if (!file_exists(OXA_THEME_DIR . $relative)) {
            continue;
        }
        wp_register_style(
            "oxa-component-{$name}",
            OXA_THEME_URI . $relative,
            ['oxa-tokens'],
            OXA_THEME_VERSION
        );
    }
}, 20);
