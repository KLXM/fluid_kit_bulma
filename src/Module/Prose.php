<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\RichText;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Klxm\FluidKitBulma\Html;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;


/**
 * 2. Text with formatting. The mode 'rich' gives editors the formatting bar, the formats come from kit.php.
 */
#[AsModule('bulma.prose', new Translatable('fluid_kit_bulma_prose'))]
#[AsFluidBlock(icon: 'paragraph', group: new Translatable('fluid_block_group_content'), nestable: true)]
final class Prose extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_intro'), maxLength: 400, rows: 2)]
    public string $intro = '';

    #[RichText(new Translatable('fluid_field_text'))]
    public string $text = '';

    #[Override]
    public function output(): string
    {
        return '<div class="container">' . $this->head($this->title, $this->intro)
            . '<div class="content bk-text"' . $this->edit('text', 'rich') . '>' . Html::rich($this->text) . '</div></div>';
    }
}
