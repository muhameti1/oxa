<?php
/**
 * Theme setup: feature flags, supports, menus, image sizes.
 *
 * @package Oxa
 */

declare(strict_types=1);

namespace Oxa\Theme\Setup;

if (!defined('ABSPATH')) {
    exit;
}

add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);
    add_theme_support('editor-styles');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('custom-units');

    register_nav_menus([
        'primary' => __('Primary Menu', 'oxa'),
        'footer'  => __('Footer Menu', 'oxa'),
    ]);

    load_theme_textdomain('oxa', OXA_THEME_DIR . 'languages');
});

/**
 * Remove Gutenberg patterns we do not want AI confused by.
 * The theme exposes its own component registry; bundled patterns
 * would only add noise to AI generation prompts.
 */
add_action('after_setup_theme', static function (): void {
    remove_theme_support('core-block-patterns');
});
