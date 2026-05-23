<?php
/** @var array $props */
declare(strict_types=1);

use function Oxa\Theme\Helpers\array_get;

if (!defined('ABSPATH')) { exit; }

$title    = (string) array_get($props, 'title', '');
$subtitle = (string) array_get($props, 'subtitle', '');
$cta_text = (string) array_get($props, 'cta_text', '');
$cta_link = (string) array_get($props, 'cta_link', '#');
$variant  = (string) array_get($props, 'variant', 'solid');
?>
<section class="oxa-cta oxa-cta--<?php echo esc_attr($variant); ?> oxa-section">
  <div class="oxa-container">
    <div class="oxa-cta__inner oxa-stack">
      <h2 class="oxa-cta__title"><?php echo esc_html($title); ?></h2>
      <?php if ($subtitle !== '') : ?>
        <p class="oxa-cta__subtitle"><?php echo esc_html($subtitle); ?></p>
      <?php endif; ?>
      <?php if ($cta_text !== '') : ?>
        <a class="oxa-btn" href="<?php echo esc_url($cta_link); ?>">
          <?php echo esc_html($cta_text); ?>
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>
