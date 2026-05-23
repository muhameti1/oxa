<?php
/**
 * Singular fallback (posts).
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
    <?php while (have_posts()) : the_post(); ?>
        <article class="oxa-stack oxa-content" <?php post_class(); ?>>
            <header><h1><?php the_title(); ?></h1></header>
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
