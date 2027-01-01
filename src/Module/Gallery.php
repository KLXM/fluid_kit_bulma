<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Editing;
use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Collection;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Klxm\FluidKitBulma\Html;
use Klxm\FluidKitBulma\Module\Item\Picture;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;

/**
 * 9. Images in Bulma's grid; js/kit.js shows them large in a <dialog>. Without script the links open the image.
 */
#[AsModule('bulma.gallery', new Translatable('fluid_kit_bulma_gallery'))]
#[AsFluidBlock(icon: 'images', group: new Translatable('fluid_block_group_content'), nestable: true)]
final class Gallery extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_intro'), maxLength: 400, rows: 2)]
    public string $intro = '';

    /** @var list<Picture> */
    #[Collection(new Translatable('fluid_kit_bulma_gallery'), item: Picture::class, itemLabel: new Translatable('fluid_kit_bulma_gallery_item'), titleField: 'caption', max: 60)]
    public array $items = [];

    #[Override]
    public function output(): string
    {
        $images = '';
        foreach ($this->items as $i => $item) {
            if (null === $item->image) {
                continue;
            }
            $image = Html::image($item->image, '4:3', '(min-width: 769px) 33vw, 50vw', 'bk-round');
            $images .= '<li class="cell">'
                . (Editing::active() ? $image : '<a class="bk-zoom" href="' . escape($item->image->getUrl()) . '" data-caption="' . escape($item->caption) . '">' . $image
                    // the link needs a name even if the image is decorative or has no alt text (WCAG F89)
                    . '<span class="is-sr-only">' . escape(Html::text('zoom')) . '</span></a>')
                . '<p class="is-size-7 mt-1"' . $this->edit("items.$i.caption") . '>' . escape($item->caption) . '</p></li>';
        }

        return '<div class="container">' . $this->head($this->title, $this->intro)
            . '<div class="fixed-grid has-3-cols has-2-cols-mobile"><ul class="grid is-gap-3" role="list" data-bk-gallery>' . $images . '</ul></div></div>';
    }
}
