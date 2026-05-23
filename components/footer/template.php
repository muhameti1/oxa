<?php
/** @var array $props */
declare(strict_types=1);

use function Oxa\Theme\Helpers\array_get;

if (!defined('ABSPATH')) { exit; }

$brand     = (string) array_get($props, 'brand', '');
$tagline   = (string) array_get($props, 'tagline', '');
$copyright = (string) array_get($props, 'copyright', '');
$columns   = array_get($props, 'columns', []);
if (!is_array($columns)) { $columns = []; }
?>
<footer class="oxa-footer oxa-section">
  <div class="oxa-container">
    <div class="oxa-footer__grid">
      <div class="oxa-footer__brand oxa-stack">
        <?php if ($brand !== '') : ?>
          <strong class="oxa-footer__brand-name"><?php echo esc_html($brand); ?></strong>
        <?php endif; ?>
        <?php if ($tagline !== '') : ?>
          <p class="oxa-footer__tagline"><?php echo esc_html($tagline); ?></p>
        <?php endif; ?>
      </div>

      <?php foreach ($columns as $column) :
        if (!is_array($column)) { continue; }
        $title = (string) ($column['title'] ?? '');
        $links = is_array($column['links'] ?? null) ? $column['links'] : [];
      ?>
        <div class="oxa-footer__column">
          <h4 class="oxa-footer__col-title"><?php echo esc_html($title); ?></h4>
          <ul class="oxa-footer__links" role="list">
            <?php foreach ($links as $link) :
              if (!is_array($link)) { continue; }
              $label = (string) ($link['label'] ?? '');
              $url   = (string) ($link['url']   ?? '#');
              if ($label === '') { continue; }
            ?>
              <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>

    <?php if ($copyright !== '') : ?>
      <div class="oxa-footer__legal">
        <small><?php echo esc_html($copyright); ?></small>
      </div>
    <?php endif; ?>
  </div>
</footer>
