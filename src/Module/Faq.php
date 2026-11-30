<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Collection;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Klxm\FluidKitBulma\Html;
use Klxm\FluidKitBulma\Module\Item\Question;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;

/**
 * 7. A list: each entry is a small class with its own fields (Item/Question). `items.0.q` is the path of a field in it.
 */
#[AsModule('bulma.faq', new Translatable('fluid_kit_bulma_faq'))]
#[AsFluidBlock(icon: 'question', group: new Translatable('fluid_block_group_content'), nestable: true, jsonld: ['type' => 'faq', 'items' => 'items', 'question' => 'q', 'answer' => 'a'])]
final class Faq extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_intro'), maxLength: 400, rows: 2)]
    public string $intro = '';

    /** @var list<Question> */
    #[Collection(new Translatable('fluid_kit_bulma_faq'), item: Question::class, itemLabel: new Translatable('fluid_kit_bulma_faq_item'), titleField: 'q', max: 30)]
    public array $items = [];

    #[Override]
    public function output(): string
    {
        $list = '';
        foreach ($this->items as $i => $item) {
            $list .= '<details class="card bk-details"><summary class="card-header"><span class="card-header-title"' . $this->edit("items.$i.q") . '>' . escape($item->q) . '</span></summary>'
                . '<div class="card-content content"' . $this->edit("items.$i.a", 'rich') . '>' . Html::rich($item->a) . '</div></details>';
        }

        return '<div class="container"><div class="columns is-variable is-6">'
            . '<div class="column is-5">' . $this->head($this->title, $this->intro) . '</div><div class="column">' . $list . '</div></div></div>';
    }
}
