<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\Data\BuiltForm;
use Klxm\Fluid\Data\YFormBridge;
use Klxm\Fluid\Legal\Legal;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Translation\I18n;
use Yakamara\YForm\Form\Definition\Forms;

/**
 * Form from YForm with Bulma's form classes (bulma_form_theme()): single · split (head beside the form).
 * @var Block $b  @var array $d
 */
$split = 'split' === $b->variant();
$def = YFormBridge::formDefinition((string) ($d['form'] ?? ''));
if (!$def && YFormBridge::available() && [] !== (array) ($d['fields'] ?? [])) {
    $def = BuiltForm::make($b->id, $d, Article::getCurrent());
}
$form = '';
if ($def) {
    $before = Forms::$defaultTheme;
    Forms::$defaultTheme = bulma_form_theme();
    try {
        $form = YFormBridge::runForm($def);
    } finally {
        Forms::$defaultTheme = $before;
    }
} elseif (is_editing()) {
    $form = '<p class="notification is-light">' . e(I18n::rawMsg(YFormBridge::available() ? 'fluid_kit_form_empty' : 'fluid_kit_needs_yform')) . '</p>';
}
$note = trim((string) ($d['note'] ?? ''));
$privacy = '' !== $form ? Legal::url('privacy') : '';
$form .= ('' !== $note || (is_editing() && $def) ? '<p class="help"' . $b->edit('note', 'lines') . '>' . nl2br(e($note), false) . '</p>' : '')
    . ('' !== $privacy ? '<p class="help"><a href="' . e($privacy) . '">' . e(lt('Datenschutzhinweise')) . '</a></p>' : '');
?>
<div class="container">
  <?php if ($split): ?>
  <div class="columns is-variable is-6"><div class="column is-5"><?= bulma_head($b) ?></div><div class="column"><?= $form ?></div></div>
  <?php else: ?><?= bulma_head($b) ?><?= $form ?><?php endif ?>
</div>
