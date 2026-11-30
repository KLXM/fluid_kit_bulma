<?php

use Klxm\Fluid\Block;

/**
 * Questions & answers: native <details>, styled as Bulma's .card – Bulma itself has no accordion.
 * @var Block $b  @var array $d
 */
$split = 'stacked' !== $b->variant();
$list = '';
foreach ((array) ($d['items'] ?? []) as $i => $it) {
    $list .= '<details class="card bk-details" name="' . e($b->domId()) . '"><summary class="card-header"><span class="card-header-title"' . $b->edit("items.$i.q") . '>' . e($it['q'] ?? '') . '</span></summary>'
        . '<div class="card-content content"' . $b->edit("items.$i.a", 'rich') . '>' . rich((string) ($it['a'] ?? '')) . '</div></details>';
}
$list = '' !== $list ? $list : bulma_empty('fluid_kit_empty_faq');
?>
<div class="container">
  <?php if ($split): ?>
  <div class="columns is-variable is-6"><div class="column is-5"><?= bulma_head($b) ?></div><div class="column"><?= $list ?></div></div>
  <?php else: ?><?= bulma_head($b, 'has-text-centered') ?><?= $list ?><?php endif ?>
</div>
