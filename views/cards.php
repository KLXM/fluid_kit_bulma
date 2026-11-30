<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\InlineStyle;

/**
 * Cards with Bulma's .card in a .grid: image (image on top) · horizontal (.media, image beside the text).
 * @var Block $b  @var array $d
 */
$v = 'horizontal' === $b->variant() ? 'horizontal' : 'image';
$items = array_filter((array) ($d['items'] ?? []), static fn ($i) => '' !== trim((string) ($i['title'] ?? '')) || is_editing());
$tag = fluid_htag($d);
$min = 'horizontal' === $v ? '26rem' : (['s' => '14rem', 'l' => '24rem'][$d['size'] ?? 'm'] ?? '18rem');
$more = trim((string) ($d['more_label'] ?? ''));
?>
<div class="container">
  <?= bulma_head($b) ?>
  <?php if ($items): ?>
  <ul class="grid is-gap-4 bk-cards <?= e(InlineStyle::class('--bulma-grid-column-min:min(100%,' . $min . ')')) ?>" role="list">
    <?php foreach ($items as $i => $it):
        $link = trim((string) ($it['link'] ?? ''));
        $label = trim((string) ($it['link_label'] ?? ''));
        $badge = trim((string) ($it['badge'] ?? '')) ?: (!empty($it['featured']) ? lt('Empfohlen') : '');
        $pic = bulma_image(!empty($it['image']) ? (string) $it['image'] : null, '(min-width: 1024px) 400px, (min-width: 640px) 50vw, 100vw', (string) ($d['ratio'] ?? '3:2'));
        $body = ('' !== $badge ? '<p class="mb-2"><span class="tag is-primary"' . $b->edit("items.$i.badge") . '>' . e($badge) . '</span></p>' : '')
            . ('' !== trim((string) ($it['eyebrow'] ?? '')) ? '<p class="bk-eyebrow"' . $b->edit("items.$i.eyebrow") . '>' . e($it['eyebrow']) . '</p>' : '')
            . '<' . $tag . ' class="title is-5">' . ('' !== $link && !is_editing() ? '<a class="bk-cover-link" ' . fluid_link_attrs($link) . '>' . e($it['title']) . '</a>' : '<span' . $b->edit("items.$i.title") . '>' . e((string) ($it['title'] ?? '')) . '</span>') . '</' . $tag . '>'
            . ('' !== trim((string) ($it['text'] ?? '')) ? '<p' . $b->edit("items.$i.text") . '>' . nl2br(e($it['text']), false) . '</p>' : '');
    ?>
    <li class="cell">
      <article class="card bk-card<?= !empty($it['featured']) ? ' is-featured' : '' ?>">
        <?php if ('horizontal' === $v): ?>
        <div class="card-content"><div class="media"><?php if ('' !== $pic): ?><div class="media-left bk-media"><?= $pic ?></div><?php endif ?><div class="media-content"><?= $body ?></div></div></div>
        <?php else: ?>
        <?php if ('' !== $pic): ?><div class="card-image"><?= $pic ?></div><?php endif ?>
        <div class="card-content"><?= $body ?></div>
        <?php endif ?>
        <?php if ('' !== $link && '' !== $label): ?><footer class="card-footer"><span class="card-footer-item has-text-link-on-scheme" aria-hidden="true"><?= e($label) ?></span></footer><?php endif ?>
      </article>
    </li>
    <?php endforeach ?>
  </ul>
  <?php if ('' !== $more && '' !== trim((string) ($d['more_link'] ?? ''))): ?>
  <div class="buttons is-centered mt-5"><a class="button" <?= fluid_link_attrs($d['more_link']) ?>><span<?= $b->edit('more_label') ?>><?= e($more) ?></span></a></div>
  <?php endif ?>
  <?php else: ?><?= bulma_empty('fluid_kit_empty_cards') ?><?php endif ?>
</div>
