<?php
/**
 * Component renderer.
 *
 * Converts structured component data into HTML by including the
 * component's template.php with a sanitized $props array.
 *
 * Templates receive:
 *   - $props : array of validated, defaulted props
 *   - $component : name of the component
 *   - $schema : component schema (for advanced templates)
 *
 * @package Oxa
 */

declare(strict_types=1);

namespace Oxa\Theme;

if (!defined('ABSPATH')) {
    exit;
}

final class ComponentRenderer
{
    /**
     * Render a single component by name with the given props.
     */
    public static function render(string $componentName, array $props = []): string
    {
        $component = ComponentLoader::get($componentName);
        if ($component === null) {
            return self::renderError(sprintf(
                'Unknown component "%s"',
                $componentName
            ));
        }

        $props = self::applyDefaults($props, $component['schema']);

        // Lazy-enqueue the component's stylesheet on first use.
        $handle = "oxa-component-{$componentName}";
        if (wp_style_is($handle, 'registered') && !wp_style_is($handle, 'enqueued')) {
            wp_enqueue_style($handle);
        }

        ob_start();

        // Make these available to the template by name.
        $component_name = $componentName;
        $schema         = $component['schema'];

        // phpcs:ignore WordPress.PHP.IncludeAndRequire.NotAbsolutePath
        include $component['template'];

        return (string) ob_get_clean();
    }

    /**
     * Render a list (layout) of components.
     *
     * Expected shape per item:
     *   ['component' => 'hero', 'props' => [...]]
     */
    public static function renderLayout(array $layout): string
    {
        $html = '';
        foreach ($layout as $node) {
            if (!is_array($node) || empty($node['component'])) {
                continue;
            }
            $html .= self::render(
                (string) $node['component'],
                isset($node['props']) && is_array($node['props']) ? $node['props'] : []
            );
        }
        return $html;
    }

    /**
     * Walk the schema and fill defaults for missing props.
     * Does not perform deep validation — the plugin owns full validation.
     */
    private static function applyDefaults(array $props, array $schema): array
    {
        $fields = $schema['fields'] ?? [];
        if (!is_array($fields)) {
            return $props;
        }

        foreach ($fields as $key => $definition) {
            if (array_key_exists($key, $props)) {
                continue;
            }
            if (is_array($definition) && array_key_exists('default', $definition)) {
                $props[$key] = $definition['default'];
            }
        }

        return $props;
    }

    private static function renderError(string $message): string
    {
        if (!current_user_can('edit_posts')) {
            return '';
        }
        return sprintf(
            '<div class="oxa-render-error" role="alert">%s</div>',
            esc_html($message)
        );
    }
}
