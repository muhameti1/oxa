<?php
/**
 * Register the single generic dynamic block `oxa/component`.
 *
 * Every component in /components/ is exposed through this one block.
 * The block's `component` and `props` attributes drive the renderer,
 * which means there is exactly one block type to maintain regardless
 * of how many components exist.
 *
 * AI providers do not generate Gutenberg HTML directly. They generate
 * structured JSON, which the plugin converts into a sequence of
 * <!-- wp:oxa/component {...} /--> comments. WordPress then calls
 * back into render_callback below.
 *
 * @package Oxa
 */

declare(strict_types=1);

namespace Oxa\Theme\Blocks;

use Oxa\Theme\ComponentLoader;
use Oxa\Theme\ComponentRenderer;

if (!defined('ABSPATH')) {
    exit;
}

add_action('init', static function (): void {
    register_block_type('oxa/component', [
        'api_version'     => 3,
        'title'           => 'Oxa Component',
        'category'        => 'oxa',
        'description'     => 'Renders a registered Oxa component from structured props.',
        'attributes'      => [
            'component' => [
                'type'    => 'string',
                'default' => '',
            ],
            'props'     => [
                'type'    => 'object',
                'default' => new \stdClass(),
            ],
        ],
        'supports'        => [
            'html'           => false,
            'reusable'       => false,
            'inserter'       => true,
            'customClassName' => false,
        ],
        'render_callback' => __NAMESPACE__ . '\\render_component_block',
    ]);
});

add_filter('block_categories_all', static function (array $categories): array {
    foreach ($categories as $category) {
        if (($category['slug'] ?? '') === 'oxa') {
            return $categories;
        }
    }
    array_unshift($categories, [
        'slug'  => 'oxa',
        'title' => 'Oxa',
    ]);
    return $categories;
}, 10, 1);

function render_component_block(array $attributes): string
{
    $component = (string) ($attributes['component'] ?? '');
    if ($component === '') {
        return '';
    }

    $props = $attributes['props'] ?? [];
    if (is_object($props)) {
        $props = (array) $props;
    }
    if (!is_array($props)) {
        $props = [];
    }

    return ComponentRenderer::render($component, $props);
}

/**
 * Expose the component registry to the block editor so we can later ship
 * an editor sidebar that lists available components.
 */
add_action('enqueue_block_editor_assets', static function (): void {
    $payload = [
        'components' => ComponentLoader::schemas(),
        'restRoot'   => esc_url_raw(rest_url('oxa/v1/')),
        'nonce'      => wp_create_nonce('wp_rest'),
    ];
    wp_add_inline_script(
        'wp-blocks',
        'window.OXA = ' . wp_json_encode($payload) . ';',
        'before'
    );
});
