<?php

use Klxm\Fluid\Block;

/**
 * Call to action: band (Bulma's .notification.is-primary) · box (.box). @var Block $b  @var array $d
 */
$band = 'box' !== $b->variant();
$text = trim((string) ($d['text'] ?? ''));
?>
<div class="container">
  <div class="<?= $band ? 'notification is-primary' : 'box' ?> bk-cta">
    <div class="columns is-vcentered">
      <div class="column">
        <?= bulma_eyebrow($b) ?>
        <h2 id="<?= e($b->titleId()) ?>" class="title is-3"<?= $b->edit('title') ?>><?= fluid_title((string) ($d['title'] ?? '')) ?></h2>
        <?php if ('' !== $text || is_editing()): ?><p class="subtitle is-5"<?= $b->edit('text') ?>><?= nl2br(e($text), false) ?></p><?php endif ?>
      </div>
      <div class="column is-narrow"><?= bulma_buttons($b, 'are-medium', $band ? 'is-dark' : 'is-primary', $band ? 'is-primary is-inverted' : 'is-light') ?></div>
    </div>
  </div>
</div>
