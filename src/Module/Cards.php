<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Editing;
use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Collection;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Klxm\FluidKitBulma\Html;
use Klxm\FluidKitBulma\Module\Item\Card;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;
use function nl2br;

/**
 * 8. Cards in a grid. The title carries the link, the CSS stretches it over the whole card (.bk-cover-link).
 */
#[AsModule('bulma.cards', new Translatable('fluid_kit_bulma_cards'))]
#[AsFluidBlock(icon: 'copy', group: new Translatable('fluid_block_group_content'), nestable: true)]
final class Cards extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_intro'), maxLength: 400, rows: 2)]
    public string $intro = '';

    /** @var list<Card> */
    #[Collection(new Translatable('fluid_kit_bulma_cards'), item: Card::class, itemLabel: new Translatable('fluid_kit_bulma_cards_item'), titleField: 'title', max: 12)]
    public array $items = [];

    #[Override]
    public function output(): string
    {
        $cards = '';
        foreach ($this->items as $i => $item) {
            // while editing a text instead of a link, so a click edits it
            $title = '' !== $item->link && !Editing::active()
                ? '<a class="bk-cover-link" ' . Html::link($item->link) . '>' . escape($item->title) . '</a>'
                : '<span' . $this->edit("items.$i.title") . '>' . escape($item->title) . '</span>';
            $cards .= '<li class="cell"><article class="card bk-card">'
                . (null !== $item->image ? '<div class="card-image">' . Html::image($item->image, '3:2', '(min-width: 1024px) 400px, 100vw') . '</div>' : '')
                . '<div class="card-content"><h3 class="title is-5">' . $title . '</h3>'
                . '<p' . $this->edit("items.$i.text") . '>' . nl2br(escape($item->text), false) . '</p></div></article></li>';
        }

        return '<div class="container">' . $this->head($this->title, $this->intro)
            . '<ul class="grid is-gap-4 bk-cards" role="list">' . $cards . '</ul></div>';
    }
}
