<?php
/**
 * Site header.
 *
 * @package Oxa
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="profile" href="https://gmpg.org/xfn/11" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="oxa-sr-only" href="#main"><?php esc_html_e('Skip to content', 'oxa'); ?></a>
<header class="oxa-site-header">
    <div class="oxa-container">
        <nav class="oxa-site-nav" aria-label="<?php esc_attr_e('Primary', 'oxa'); ?>">
            <a class="oxa-site-brand" href="<?php echo esc_url(home_url('/')); ?>">
                <?php bloginfo('name'); ?>
            </a>
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'oxa-site-menu',
                'fallback_cb'    => '__return_empty_string',
                'depth'          => 1,
            ]);
            ?>
        </nav>
    </div>
</header>
