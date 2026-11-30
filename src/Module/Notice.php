<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Choice;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;
use function nl2br;

/**
 * 1. The smallest element: two fields and output(), like any module of REDAXO. edit() makes a text editable on the page.
 */
#[AsModule('bulma.notice', new Translatable('fluid_kit_bulma_notice'))]
#[AsFluidBlock(icon: 'info', group: new Translatable('fluid_block_group_content'), nestable: true)]
final class Notice extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_text'))]
    public string $text = '';

    #[Choice(new Translatable('fluid_kit_bulma_notice_kind'), choices: [
        'info' => new Translatable('fluid_kit_bulma_notice_info'),
        'success' => new Translatable('fluid_kit_bulma_notice_success'),
        'warning' => new Translatable('fluid_kit_bulma_notice_warning'),
        'danger' => new Translatable('fluid_kit_bulma_notice_danger'),
    ])]
    public string $kind = 'info';

    #[Override]
    public function output(): string
    {
        return '<div class="container"><article class="message is-' . escape($this->kind) . '">'
            . '<div class="message-header"><p' . $this->edit('title') . '>' . escape($this->title) . '</p></div>'
            . '<div class="message-body"' . $this->edit('text', 'lines') . '>' . nl2br(escape($this->text), false) . '</div>'
            . '</article></div>';
    }
}
