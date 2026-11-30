<?php

use Klxm\Fluid\Block;

/**
 * Intro (h1) with Bulma's .hero: split (text beside image, .columns) · centered (image below) · compact (page header).
 * @var Block $b  @var array $d
 */
$v = in_array($b->variant(), ['centered', 'compact'], true) ? $b->variant() : 'split';
$lead = trim((string) ($d['text'] ?? ''));
$text = bulma_eyebrow($b)
    . '<h1 id="' . e($b->titleId()) . '" class="title ' . ('compact' === $v ? 'is-2' : 'is-1') . '"' . $b->edit('title') . '>' . fluid_title((string) ($d['title'] ?? '')) . '</h1>'
    . ('' !== $lead || is_editing() ? '<p class="subtitle is-4"' . $b->edit('text') . '>' . nl2br(e($lead), false) . '</p>' : '')
    . bulma_buttons($b, 'centered' === $v ? 'are-medium is-centered' : 'are-medium')
    . bulma_checks(fluid_lines($d['points'] ?? ''));
$media = 'compact' === $v ? '' : bulma_image($d['image'] ?? null, 'split' === $v ? '(min-width: 769px) 50vw, 100vw' : '(min-width: 1344px) 1344px, 100vw',
    'split' === $v ? (string) ($d['ratio'] ?? '4:5') : '16:9', 'bk-round', ['eager' => true]);
?>
<div class="hero<?= 'compact' === $v ? ' is-small' : '' ?>">
  <div class="hero-body">
    <div class="container<?= 'centered' === $v ? ' has-text-centered' : '' ?>">
      <?php if ('split' === $v && '' !== $media): ?>
      <div class="columns is-vcentered is-variable is-6">
        <div class="column"><?= $text ?></div>
        <div class="column is-5"><?= $media ?></div>
      </div>
      <?php else: ?>
      <?= $text ?>
      <?php if ('' !== $media): ?><div class="block mt-6"><?= $media ?></div><?php endif ?>
      <?php endif ?>
    </div>
  </div>
</div>
