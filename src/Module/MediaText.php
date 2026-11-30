<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Choice;
use Klxm\Fluid\Field\Link;
use Klxm\Fluid\Field\MediaPicker;
use Klxm\Fluid\Field\RichText;
use Klxm\Fluid\Field\Text;
use Klxm\FluidKitBulma\Element;
use Klxm\FluidKitBulma\Html;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;


/**
 * 5. Text beside an image. The choice decides on which side the image is.
 */
#[AsModule('bulma.media_text', new Translatable('fluid_kit_bulma_media_text'))]
#[AsFluidBlock(icon: 'image', group: new Translatable('fluid_block_group_content'), nestable: true)]
final class MediaText extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[RichText(new Translatable('fluid_field_text'))]
    public string $text = '';

    #[MediaPicker(new Translatable('fluid_field_image'), preview: true)]
    public ?Media $image = null;

    #[Choice(new Translatable('fluid_kit_bulma_side'), choices: ['right' => new Translatable('fluid_kit_bulma_side_right'), 'left' => new Translatable('fluid_kit_bulma_side_left')], width: 'half')]
    public string $side = 'right';

    #[Text(new Translatable('fluid_field_button_label'), maxLength: 40, width: 'half')]
    public string $buttonLabel = '';

    #[Link(new Translatable('fluid_field_button_link'), width: 'half')]
    public string $buttonLink = '';

    #[Override]
    public function output(): string
    {
        $text = '<div class="column">' . '<h2 id="' . escape($this->context()->titleId()) . '" class="title is-2"' . $this->edit('title') . '>' . escape($this->title) . '</h2>'
            . '<div class="content"' . $this->edit('text', 'rich') . '>' . Html::rich($this->text) . '</div>'
            . $this->button($this->buttonLabel, $this->buttonLink, 'button_label') . '</div>';
        $image = '<div class="column is-6">' . Html::image($this->image, '4:3', '(min-width: 769px) 50vw, 100vw', 'bk-round') . '</div>';

        return '<div class="container"><div class="columns is-vcentered is-variable is-6">'
            . ('left' === $this->side ? $image . $text : $text . $image) . '</div></div>';
    }
}
