<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Link;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;
use function nl2br;

/**
 * 3. A call to action with a button. The link field opens the link picker.
 */
#[AsModule('bulma.cta', new Translatable('fluid_kit_bulma_cta'))]
#[AsFluidBlock(icon: 'megaphone', group: new Translatable('fluid_block_group_content'), background: 'accent')]
final class Cta extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_text_optional'), maxLength: 400, rows: 2)]
    public string $text = '';

    #[Text(new Translatable('fluid_field_button_label'), maxLength: 40, width: 'half')]
    public string $buttonLabel = '';

    #[Link(new Translatable('fluid_field_button_link'), width: 'half')]
    public string $buttonLink = '';

    #[Override]
    public function output(): string
    {
        return '<div class="container"><div class="columns is-vcentered"><div class="column">'
            . '<h2 id="' . escape($this->context()->titleId()) . '" class="title is-3"' . $this->edit('title') . '>' . escape($this->title) . '</h2>'
            . '<p class="subtitle is-5"' . $this->edit('text', 'lines') . '>' . nl2br(escape($this->text), false) . '</p></div>'
            . '<div class="column is-narrow">' . $this->button($this->buttonLabel, $this->buttonLink, 'button_label', 'is-dark is-medium') . '</div>'
            . '</div></div>';
    }
}
