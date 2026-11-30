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
use function rtrim;

/**
 * 10. A code sample: the text is escaped, so nothing in it runs.
 */
#[AsModule('bulma.code', new Translatable('fluid_kit_bulma_code'))]
#[AsFluidBlock(icon: 'code', group: new Translatable('fluid_block_group_content'), nestable: true)]
final class Code extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_intro'), maxLength: 400, rows: 2)]
    public string $intro = '';

    #[Text(new Translatable('fluid_kit_bulma_code_file'), maxLength: 120)]
    public string $file = '';

    #[Textarea(new Translatable('fluid_kit_bulma_code'), required: true, maxLength: 12000, rows: 12, search: false)]
    public string $code = '';

    #[Override]
    public function output(): string
    {
        return '<div class="container">' . $this->head($this->title, $this->intro)
            . '<figure class="card bk-code"><figcaption class="card-header"><span class="card-header-title"' . $this->edit('file') . '>' . escape($this->file) . '</span></figcaption>'
            . '<pre tabindex="0"><code>' . escape(rtrim($this->code)) . '</code></pre></figure></div>';
    }
}
