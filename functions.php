<?php
/**
 * Oxa theme bootstrap.
 *
 * The theme is intentionally thin. Responsibilities are delegated to
 * focused modules under /inc, each with a single concern.
 *
 * Anything AI-related lives in the companion `oxa-ai` plugin.
 *
 * @package Oxa
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('OXA_THEME_VERSION', '0.1.0');
define('OXA_THEME_DIR', trailingslashit(get_template_directory()));
define('OXA_THEME_URI', trailingslashit(get_template_directory_uri()));
define('OXA_COMPONENTS_DIR', OXA_THEME_DIR . 'components/');

require_once OXA_THEME_DIR . 'inc/setup.php';
require_once OXA_THEME_DIR . 'inc/enqueue.php';
require_once OXA_THEME_DIR . 'inc/component-loader.php';
require_once OXA_THEME_DIR . 'inc/component-renderer.php';
require_once OXA_THEME_DIR . 'inc/block-registry.php';
require_once OXA_THEME_DIR . 'inc/helpers.php';
