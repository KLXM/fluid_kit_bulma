<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\BlockModule;
use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Choice;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\Fluid\Kit;
use Klxm\FluidKitBulma\BulmaKit;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

use function nl2br;
use function Redaxo\Core\View\escape;

/**
 * An element of the kit itself, without a view file: fields and output() in one class, like any module of REDAXO.
 * It belongs to this kit ({@see kit()}) and is offered only on websites that use it.
 */
#[AsModule('fluid_kit_bulma.notice', new Translatable('fluid_kit_bulma_notice'))]
#[AsFluidBlock(icon: 'info', group: new Translatable('fluid_block_group_content'), help: new Translatable('fluid_kit_bulma_notice_help'), nestable: true)]
final class Notice extends BlockModule
{
    #[Text(new Translatable('fluid_kit_bulma_notice_title'), maxLength: 120)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_kit_bulma_notice_text'))]
    public string $text = '';

    #[Choice(new Translatable('fluid_kit_bulma_notice_kind'), choices: [
        'info' => new Translatable('fluid_kit_bulma_notice_info'),
        'success' => new Translatable('fluid_kit_bulma_notice_success'),
        'warning' => new Translatable('fluid_kit_bulma_notice_warning'),
        'danger' => new Translatable('fluid_kit_bulma_notice_danger'),
    ])]
    public string $kind = 'info';

    #[Override]
    public static function kit(): Kit
    {
        return BulmaKit::instance();
    }

    #[Override]
    public function output(): string
    {
        return '<div class="container"><article class="message is-' . escape($this->kind) . '">'
            . '<div class="message-header"><p' . $this->edit('title') . '>' . escape($this->title) . '</p></div>'
            . '<div class="message-body"' . $this->edit('text', 'lines') . '>' . nl2br(escape($this->text), false) . '</div>'
            . '</article></div>';
    }
}
