<?php

use Klxm\Fluid\Block;
use Klxm\Fluid\Data\BuiltForm;
use Klxm\Fluid\Data\YFormBridge;
use Redaxo\Core\Content\Article;
use Yakamara\YForm\Form\Definition\Forms;
use Yakamara\YForm\Form\Theme\Theme;

use function Redaxo\Core\View\escape;

/**
 * Output of the element „Formular“ as a view: $b = element (edit(), titleId()), $d = values of its fields.
 *
 * @var Block $b
 * @var array<string, mixed> $d
 */
$form = '';
if ([] !== (array) ($d['fields'] ?? [])) {
    $settings = $d + ['mode' => '' !== trim((string) ($d['mail_to'] ?? '')) ? 'save_mail' : 'save'];
    // YForm with Bulma's class names
    $before = Forms::$defaultTheme;
    Forms::$defaultTheme = new Theme(
        form: 'bk-form', group: 'field', groupInvalid: 'is-invalid', label: 'label', control: 'input', staticControl: 'input is-static', controlInvalid: 'is-danger',
        select: 'bk-select', checkWrapper: 'bk-check', checkInput: '', checkLabel: 'checkbox', radioWrapper: 'bk-check', help: 'help', error: 'help is-danger',
        row: 'columns is-multiline', column: 'column is-%d', fieldset: 'field', legend: 'label', buttons: 'field', submit: 'button is-primary', secondary: 'button is-light',
        buttonSmall: 'is-small', alertError: 'notification is-danger is-light', alertSuccess: 'notification is-success is-light',
    );
    try {
        $form = YFormBridge::runForm(BuiltForm::make($b->id, $settings, Article::getCurrent()));
    } finally {
        Forms::$defaultTheme = $before;
    }
}
?>
<div class="container">
  <div class="columns is-variable is-6">
    <div class="column is-5">
      <h2 id="<?= escape($b->titleId()) ?>" class="title is-2"<?= $b->edit('title') ?>><?= escape((string) ($d['title'] ?? '')) ?></h2>
      <p class="subtitle is-5"<?= $b->edit('intro', 'lines') ?>><?= nl2br(escape((string) ($d['intro'] ?? '')), false) ?></p>
    </div>
    <div class="column"><?= $form ?></div>
  </div>
</div>
