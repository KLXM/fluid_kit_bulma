<?php

use Klxm\Fluid\Block;

/**
 * Body text in Bulma's .content: standard · article (with table of contents, .menu) · columns.
 * @var Block $b  @var array $d
 */
$v = in_array($b->variant(), ['article', 'columns'], true) ? $b->variant() : 'standard';
$html = rich((string) ($d['text'] ?? ''));
$toc = [];
if ('article' === $v) {
    [$html, $toc] = fluid_toc($html, $b->domId());
}
$toc = !empty($d['toc']) && count($toc) > 1 ? $toc : [];
$measure = in_array($d['measure'] ?? '', ['narrow', 'wide', 'full'], true) ? $d['measure'] : 'normal';
$meta = trim((string) ($d['meta'] ?? ''));
$content = '<div class="content prose' . ('columns' === $v ? ' bk-columns' : ' bk-measure-' . $measure) . (!empty($d['dropcap']) ? ' bk-dropcap' : '') . '"' . $b->edit('text', 'rich') . '>' . $html . '</div>';
?>
<div class="container">
  <?= bulma_head($b) ?>
  <?php if ('article' === $v && '' !== $meta): ?><p class="block has-text-grey"<?= $b->edit('meta') ?>><?= e($meta) ?></p><?php endif ?>
  <?php if ($toc): ?>
  <div class="columns is-variable is-6">
    <div class="column is-3">
      <nav class="menu" aria-labelledby="<?= e($b->domId()) ?>-toc">
        <p class="menu-label" id="<?= e($b->domId()) ?>-toc"><?= e(lt('Inhalt')) ?></p>
        <ul class="menu-list"><?php foreach ($toc as $t): ?><li><a href="#<?= e($t['id']) ?>"><?= e($t['label']) ?></a></li><?php endforeach ?></ul>
      </nav>
    </div>
    <div class="column"><?= $content ?></div>
  </div>
  <?php else: ?><?= $content ?><?php endif ?>
</div>
