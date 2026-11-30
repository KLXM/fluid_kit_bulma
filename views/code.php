<?php

use Klxm\Fluid\Block;

/** Code samples in Bulma's .card and <pre>. @var Block $b  @var array $d */
$items = array_filter((array) ($d['items'] ?? []), static fn ($i) => '' !== trim((string) ($i['code'] ?? '')));
?>
<div class="container">
  <?= bulma_head($b) ?>
  <?php foreach ($items as $i => $it): $file = trim((string) ($it['file'] ?? '')) ?>
  <figure class="card bk-code">
    <?php if ('' !== $file || is_editing()): ?><figcaption class="card-header"><span class="card-header-title"<?= $b->edit("items.$i.file") ?>><?= e($file) ?></span></figcaption><?php endif ?>
    <pre tabindex="0"><code><?= e(rtrim((string) $it['code'])) ?></code></pre>
  </figure>
  <?php endforeach ?>
  <?php if ('' !== trim((string) ($d['note'] ?? ''))): ?><p class="help"<?= $b->edit('note') ?>><?= e($d['note']) ?></p><?php endif ?>
</div>
