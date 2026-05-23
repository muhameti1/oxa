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
<section class="oxa-testimonials oxa-section">
  <div class="oxa-container oxa-stack-lg">
    <?php if ($heading !== '' || $intro !== '') : ?>
      <header class="oxa-testimonials__header oxa-content oxa-stack">
        <?php if ($heading !== '') : ?>
          <h2 class="oxa-testimonials__heading"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($intro !== '') : ?>
          <p class="oxa-testimonials__intro"><?php echo esc_html($intro); ?></p>
        <?php endif; ?>
      </header>
    <?php endif; ?>

    <div class="oxa-grid oxa-grid--3">
      <?php foreach ($items as $item) :
        if (!is_array($item)) { continue; }
        $quote  = (string) ($item['quote']  ?? '');
        $author = (string) ($item['author'] ?? '');
        $role   = (string) ($item['role']   ?? '');
        $avatar = (string) ($item['avatar'] ?? '');
      ?>
        <figure class="oxa-testimonial oxa-card">
          <blockquote class="oxa-testimonial__quote">
            <?php echo esc_html($quote); ?>
          </blockquote>
          <figcaption class="oxa-testimonial__author">
            <?php if ($avatar !== '') : ?>
              <img class="oxa-testimonial__avatar" src="<?php echo esc_url($avatar); ?>" alt="" loading="lazy" width="40" height="40" />
            <?php endif; ?>
            <span class="oxa-testimonial__meta">
              <strong><?php echo esc_html($author); ?></strong>
              <?php if ($role !== '') : ?>
                <span class="oxa-testimonial__role"><?php echo esc_html($role); ?></span>
              <?php endif; ?>
            </span>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
