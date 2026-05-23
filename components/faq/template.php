<?php
/** @var array $props */
declare(strict_types=1);

use function Oxa\Theme\Helpers\array_get;

if (!defined('ABSPATH')) { exit; }

$heading = (string) array_get($props, 'heading', '');
$intro   = (string) array_get($props, 'intro', '');
$items   = array_get($props, 'items', []);
if (!is_array($items)) { $items = []; }
?>
<section class="oxa-faq oxa-section">
  <div class="oxa-container oxa-content oxa-stack-lg">
    <?php if ($heading !== '' || $intro !== '') : ?>
      <header class="oxa-faq__header oxa-stack">
        <?php if ($heading !== '') : ?>
          <h2 class="oxa-faq__heading"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($intro !== '') : ?>
          <p class="oxa-faq__intro"><?php echo esc_html($intro); ?></p>
        <?php endif; ?>
      </header>
    <?php endif; ?>

    <ul class="oxa-faq__list" role="list">
      <?php foreach ($items as $item) :
        if (!is_array($item)) { continue; }
        $q = (string) ($item['question'] ?? '');
        $a = (string) ($item['answer']   ?? '');
        if ($q === '' || $a === '') { continue; }
      ?>
        <li class="oxa-faq__item">
          <details class="oxa-faq__details">
            <summary class="oxa-faq__question"><?php echo esc_html($q); ?></summary>
            <div class="oxa-faq__answer"><p><?php echo esc_html($a); ?></p></div>
          </details>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
