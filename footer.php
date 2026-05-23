<?php
/**
 * Site footer.
 *
 * Pages composed by AI typically include their own `footer` component;
 * this is the fallback for legacy/non-block templates.
 *
 * @package Oxa
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}
?>
<footer class="oxa-site-footer">
    <div class="oxa-container">
        <small>&copy; <?php echo esc_html((string) gmdate('Y')); ?> <?php bloginfo('name'); ?></small>
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
