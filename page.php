<?php
/**
 * Static page template.
 *
 * Renders `the_content()` which, for AI-generated pages, will be a
 * sequence of `oxa/component` blocks that the renderer expands.
 *
 * @package Oxa
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main id="main" class="oxa-page">
    <?php while (have_posts()) : the_post(); ?>
        <?php the_content(); ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
