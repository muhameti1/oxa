<?php
/** @var array $props */
declare(strict_types=1);

use function Oxa\Theme\Helpers\array_get;

if (!defined('ABSPATH')) { exit; }

$heading  = (string) array_get($props, 'heading', '');
$intro    = (string) array_get($props, 'intro', '');
$currency = (string) array_get($props, 'currency', '$');
$period   = (string) array_get($props, 'period', '/month');
$tiers    = array_get($props, 'tiers', []);
if (!is_array($tiers)) { $tiers = []; }
?>
<section class="oxa-pricing oxa-section">
  <div class="oxa-container oxa-stack-lg">
    <?php if ($heading !== '' || $intro !== '') : ?>
      <header class="oxa-pricing__header oxa-content oxa-stack">
        <?php if ($heading !== '') : ?>
          <h2 class="oxa-pricing__heading"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($intro !== '') : ?>
          <p class="oxa-pricing__intro"><?php echo esc_html($intro); ?></p>
        <?php endif; ?>
      </header>
    <?php endif; ?>

    <div class="oxa-grid oxa-grid--3 oxa-pricing__grid">
      <?php foreach ($tiers as $tier) :
        if (!is_array($tier)) { continue; }
        $name      = (string) ($tier['name'] ?? '');
        $price     = (string) ($tier['price'] ?? '');
        $tagline   = (string) ($tier['tagline'] ?? '');
        $features  = is_array($tier['features'] ?? null) ? $tier['features'] : [];
        $cta_text  = (string) ($tier['cta_text'] ?? '');
        $cta_link  = (string) ($tier['cta_link'] ?? '#');
        $highlight = !empty($tier['highlight']);
        $is_numeric = is_numeric($price);
      ?>
        <article class="oxa-pricing__tier oxa-card<?php echo $highlight ? ' oxa-pricing__tier--highlight' : ''; ?>">
          <header class="oxa-pricing__tier-head">
            <h3 class="oxa-pricing__tier-name"><?php echo esc_html($name); ?></h3>
            <?php if ($tagline !== '') : ?>
              <p class="oxa-pricing__tier-tagline"><?php echo esc_html($tagline); ?></p>
            <?php endif; ?>
          </header>

          <div class="oxa-pricing__price">
            <?php if ($is_numeric) : ?>
              <span class="oxa-pricing__currency"><?php echo esc_html($currency); ?></span>
              <span class="oxa-pricing__amount"><?php echo esc_html($price); ?></span>
              <span class="oxa-pricing__period"><?php echo esc_html($period); ?></span>
            <?php else : ?>
              <span class="oxa-pricing__amount"><?php echo esc_html($price); ?></span>
            <?php endif; ?>
          </div>

          <ul class="oxa-pricing__features" role="list">
            <?php foreach ($features as $feature) :
              if (!is_array($feature)) { continue; }
              $label = (string) ($feature['label'] ?? '');
              if ($label === '') { continue; }
            ?>
              <li><?php echo esc_html($label); ?></li>
            <?php endforeach; ?>
          </ul>

          <?php if ($cta_text !== '') : ?>
            <a class="oxa-btn<?php echo $highlight ? '' : ' oxa-btn--ghost'; ?>" href="<?php echo esc_url($cta_link); ?>">
              <?php echo esc_html($cta_text); ?>
            </a>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
