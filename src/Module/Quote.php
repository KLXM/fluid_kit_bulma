<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;
use function nl2br;

/**
 * 4. A quote. Empty fields are left out for visitors.
 */
#[AsModule('bulma.quote', new Translatable('fluid_kit_bulma_quote'))]
#[AsFluidBlock(icon: 'quotes', group: new Translatable('fluid_block_group_content'), nestable: true)]
final class Quote extends Element
{
    #[Textarea(new Translatable('fluid_field_text'), required: true, maxLength: 600)]
    public string $text = '';

    #[Text(new Translatable('fluid_kit_bulma_quote_name'), maxLength: 80, width: 'half')]
    public string $name = '';

    #[Text(new Translatable('fluid_kit_bulma_quote_role'), maxLength: 80, width: 'half')]
    public string $role = '';

    #[Override]
    public function output(): string
    {
        $person = '' === $this->name . $this->role ? '' : '<figcaption><p class="has-text-weight-semibold"' . $this->edit('name') . '>' . escape($this->name) . '</p>'
            . '<p class="is-size-7"' . $this->edit('role') . '>' . escape($this->role) . '</p></figcaption>';

        return '<div class="container"><figure class="has-text-centered bk-quote">'
            . '<blockquote class="title is-3"><p' . $this->edit('text', 'lines') . '>' . nl2br(escape($this->text), false) . '</p></blockquote>'
            . $person . '</figure></div>';
    }
}
