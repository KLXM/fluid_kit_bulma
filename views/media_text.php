<?php

use Klxm\Fluid\Block;

/**
 * Text beside image with Bulma's .columns: right · left · auto (alternates in a row of such elements).
 * @var Block $b  @var array $d
 */
$v = $b->variant() ?: 'auto';
$left = 'left' === $v;
if ('auto' === $v) {
    for ($p = $b->prev; $p && 'media_text' === $p->type && 'auto' === ($p->data['variant'] ?? 'auto'); $p = $p->prev) {
        $left = !$left;
    }
}
$media = bulma_image($d['image'] ?? null, '(min-width: 769px) 50vw, 100vw', (string) ($d['ratio'] ?? '4:3'), 'bk-round');
$share = ['text' => ' is-5', 'media' => ' is-7', 'mediaxl' => ' is-8'][$d['split'] ?? 'even'] ?? ' is-6';
$text = trim(strip_tags((string) ($d['text'] ?? '')));
?>
<div class="container">
  <div class="columns is-variable is-6<?= 'top' === ($d['valign'] ?? '') ? '' : ' is-vcentered' ?>">
    <?php $col = '' !== $media ? '<div class="column' . $share . '">' . $media . '</div>' : '' ?>
    <?= $left ? $col : '' ?>
    <div class="column">
      <?= bulma_head($b) ?>
      <?php if ('' !== $text || is_editing()): ?><div class="content"<?= $b->edit('text', 'rich') ?>><?= rich((string) $d['text']) ?></div><?php endif ?>
      <?= bulma_checks(fluid_lines($d['list'] ?? '')) ?>
      <?= bulma_buttons($b) ?>
    </div>
    <?= $left ? '' : $col ?>
  </div>
</div>
