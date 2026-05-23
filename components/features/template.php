<?php
/**
 * Features grid template.
 *
 * @var array $props
 */

declare(strict_types=1);

use function Oxa\Theme\Helpers\array_get;

if (!defined('ABSPATH')) {
    exit;
}

$heading = (string) array_get($props, 'heading', '');
$intro   = (string) array_get($props, 'intro', '');
$columns = (string) array_get($props, 'columns', '3');
$items   = array_get($props, 'items', []);
if (!is_array($items)) {
    $items = [];
}
?>
<section class="oxa-features oxa-section">
  <div class="oxa-container oxa-stack-lg">
    <?php if ($heading !== '' || $intro !== '') : ?>
      <header class="oxa-features__header oxa-content oxa-stack">
        <?php if ($heading !== '') : ?>
          <h2 class="oxa-features__heading"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($intro !== '') : ?>
          <p class="oxa-features__intro"><?php echo esc_html($intro); ?></p>
        <?php endif; ?>
      </header>
    <?php endif; ?>

    <div class="oxa-grid oxa-grid--<?php echo esc_attr($columns); ?>">
      <?php foreach ($items as $item) : ?>
        <?php if (!is_array($item)) { continue; } ?>
        <article class="oxa-features__item oxa-card">
          <?php $icon = (string) ($item['icon'] ?? ''); if ($icon !== '') : ?>
            <div class="oxa-features__icon" aria-hidden="true"><?php echo esc_html($icon); ?></div>
          <?php endif; ?>
          <h3 class="oxa-features__title"><?php echo esc_html((string) ($item['title'] ?? '')); ?></h3>
          <p class="oxa-features__desc"><?php echo esc_html((string) ($item['description'] ?? '')); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
