<?php

use Klxm\Fluid\Block;
use Redaxo\Core\MediaPool\Media;

/**
 * Gallery with Bulma's .fixed-grid; large view in a <dialog> (js/kit.js) – without script the links open the image.
 * @var Block $b  @var array $d
 */
$cols = in_array((string) ($d['columns'] ?? ''), ['2', '3', '4', '5'], true) ? (string) $d['columns'] : '3';
$lightbox = !empty($d['lightbox']) && !is_editing();
$items = array_filter((array) ($d['images'] ?? []), static fn ($it) => str_starts_with((string) Media::get((string) ($it['image'] ?? ''))?->type, 'image/'));
$sizes = '(min-width: 769px) ' . (int) (100 / (int) $cols) . 'vw, 50vw';
?>
<div class="container">
  <?= bulma_head($b) ?>
  <?php if ($items): ?>
  <div class="fixed-grid has-<?= 1 === count($items) ? '1' : $cols ?>-cols has-<?= 1 === count($items) ? '1' : '2' ?>-cols-mobile">
    <ul class="grid is-gap-3" role="list"<?= $lightbox ? ' data-bk-gallery' : '' ?>>
      <?php $n = 0; foreach ($items as $i => $it): ++$n;
          $caption = trim((string) ($it['caption'] ?? ''));
          $pic = bulma_image((string) $it['image'], $sizes, 1 === count($items) ? '' : (string) ($d['ratio'] ?? '4:3'), 'bk-round');
      ?>
      <li class="cell">
        <?php if ($lightbox): ?><a class="bk-zoom"<?= fluid_lightbox_link((string) $it['image'], $caption) ?>><?= $pic ?><span class="is-sr-only"><?= e(lt('Bild {n} vergrößern', ['n' => $n])) ?></span></a><?php else: ?><?= $pic ?><?php endif ?>
        <?php if (!empty($d['captions']) && ('' !== $caption || is_editing())): ?><p class="is-size-7 mt-1"<?= $b->edit("images.$i.caption") ?>><?= e($caption) ?></p><?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
  <?php else: ?><?= bulma_empty('fluid_kit_empty_gallery') ?><?php endif ?>
</div>
