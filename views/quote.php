<?php

use Klxm\Fluid\Block;

/**
 * Quote: single (large) · grid (Bulma's .box). @var Block $b  @var array $d
 */
$single = 'grid' !== $b->variant();
$items = array_filter((array) ($d['items'] ?? []), static fn ($i) => '' !== trim((string) ($i['text'] ?? '')));
$figure = static function (array $it, int|string $i) use ($b, $single): string {
    $pic = !empty($it['image']) ? img((string) $it['image'], '48px', ['ratio' => '1:1', 'alt' => '', 'class' => 'is-rounded']) : '';
    $person = '' === trim(($it['name'] ?? '') . ($it['role'] ?? '')) ? '' : '<figcaption class="media is-align-items-center' . ($single ? ' is-justify-content-center' : '') . '">'
        . ('' !== $pic ? '<div class="media-left"><div class="image is-48x48">' . $pic . '</div></div>' : '')
        . '<div' . ($single ? '' : ' class="media-content"') . '><p class="has-text-weight-semibold"' . $b->edit("items.$i.name") . '>' . e($it['name'] ?? '') . '</p>'
        . ('' !== trim((string) ($it['role'] ?? '')) ? '<p class="is-size-7"' . $b->edit("items.$i.role") . '>' . e($it['role']) . '</p>' : '') . '</div></figcaption>';

    return '<figure class="' . ($single ? 'has-text-centered bk-quote' : 'box bk-quote-box') . '"><blockquote class="block ' . ($single ? 'title is-3' : 'is-size-5') . '"><p' . $b->edit("items.$i.text") . '>'
        . nl2br(e($it['text']), false) . '</p></blockquote>' . $person . '</figure>';
};
?>
<div class="container">
  <?= bulma_head($b, $single ? 'has-text-centered' : '') ?>
  <?php if ($items && $single): ?><?= $figure(reset($items), array_key_first($items)) ?>
  <?php elseif ($items): ?>
  <ul class="columns is-multiline" role="list"><?php foreach ($items as $i => $it): ?><li class="column is-half-tablet is-one-third-widescreen"><?= $figure($it, $i) ?></li><?php endforeach ?></ul>
  <?php else: ?><?= bulma_empty('fluid_kit_empty_quote') ?><?php endif ?>
</div>
