<?php
/**
 * Default fallback template.
 *
 * Oxa is built for the block editor; this fallback exists for non-FSE
 * routes and theme-check compatibility.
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
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article class="oxa-stack" <?php post_class(); ?>>
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p><?php esc_html_e('Nothing here yet.', 'oxa'); ?></p>
    <?php endif; ?>
</main>
<?php
get_footer();
