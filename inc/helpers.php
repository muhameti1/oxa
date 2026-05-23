<?php
/**
 * Generic helpers used across the theme.
 *
 * @package Oxa
 */

declare(strict_types=1);

namespace Oxa\Theme\Helpers;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Safely read a nested key out of an array using dot-notation.
 *
 *   array_get($props, 'cta.link', '#');
 */
function array_get(array $source, string $path, mixed $default = null): mixed
{
    $segments = explode('.', $path);
    $cursor   = $source;

    foreach ($segments as $segment) {
        if (!is_array($cursor) || !array_key_exists($segment, $cursor)) {
            return $default;
        }
        $cursor = $cursor[$segment];
    }

    return $cursor;
}

/**
 * Cast an arbitrary value into a safe HTML attribute string.
 */
function attr(mixed $value): string
{
    if (is_bool($value)) {
        return $value ? 'true' : 'false';
    }
    if (is_scalar($value)) {
        return esc_attr((string) $value);
    }
    return '';
}

/**
 * Render a string of inline component props as `data-*` attributes,
 * useful for hydration on the client side.
 */
function data_attrs(array $props): string
{
    $out = [];
    foreach ($props as $key => $value) {
        if (!is_scalar($value)) {
            continue;
        }
        $out[] = sprintf('data-%s="%s"', sanitize_key($key), attr($value));
    }
    return implode(' ', $out);
}
