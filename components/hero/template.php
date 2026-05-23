<?php
/**
 * Hero component template.
 *
 * @var array  $props
 * @var string $component_name
 * @var array  $schema
 */

declare(strict_types=1);

use function Oxa\Theme\Helpers\array_get;

if (!defined('ABSPATH')) {
    exit;
}

$align    = array_get($props, 'align', 'center');
$eyebrow  = (string) array_get($props, 'eyebrow', '');
$title    = (string) array_get($props, 'title', '');
$subtitle = (string) array_get($props, 'subtitle', '');

$primary_text   = (string) array_get($props, 'primary_cta_text', '');
$primary_link   = (string) array_get($props, 'primary_cta_link', '#');
$secondary_text = (string) array_get($props, 'secondary_cta_text', '');
$secondary_link = (string) array_get($props, 'secondary_cta_link', '#');
?>
<section class="oxa-hero oxa-section oxa-hero--align-<?php echo esc_attr($align); ?>">
  <div class="oxa-container">
    <div class="oxa-hero__inner oxa-stack">
      <?php if ($eyebrow !== '') : ?>
        <span class="oxa-eyebrow"><?php echo esc_html($eyebrow); ?></span>
      <?php endif; ?>

      <h1 class="oxa-hero__title"><?php echo esc_html($title); ?></h1>

      <?php if ($subtitle !== '') : ?>
        <p class="oxa-hero__subtitle"><?php echo esc_html($subtitle); ?></p>
      <?php endif; ?>

      <?php if ($primary_text !== '' || $secondary_text !== '') : ?>
        <div class="oxa-hero__ctas">
          <?php if ($primary_text !== '') : ?>
            <a class="oxa-btn" href="<?php echo esc_url($primary_link); ?>">
              <?php echo esc_html($primary_text); ?>
            </a>
          <?php endif; ?>
          <?php if ($secondary_text !== '') : ?>
            <a class="oxa-btn oxa-btn--ghost" href="<?php echo esc_url($secondary_link); ?>">
              <?php echo esc_html($secondary_text); ?>
            </a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
