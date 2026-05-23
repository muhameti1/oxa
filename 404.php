<?php
/**
 * 404 template.
 *
 * @package Oxa
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main id="main" class="oxa-container oxa-section">
    <div class="oxa-content oxa-stack" style="text-align:center;">
        <h1><?php esc_html_e('Page not found', 'oxa'); ?></h1>
        <p><?php esc_html_e('The page you are looking for does not exist or has moved.', 'oxa'); ?></p>
        <p><a class="oxa-btn" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Back to home', 'oxa'); ?></a></p>
    </div>
</main>
<?php
get_footer();
