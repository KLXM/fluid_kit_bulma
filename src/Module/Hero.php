<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Link;
use Klxm\Fluid\Field\MediaPicker;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Klxm\FluidKitBulma\Html;
use Override;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\Translatable;

use function Redaxo\Core\View\escape;
use function nl2br;

/**
 * 6. The start of a page (h1) with two display variants: beside an image or as a small page header.
 */
#[AsModule('bulma.hero', new Translatable('fluid_kit_bulma_hero'))]
#[AsFluidBlock(icon: 'star', group: new Translatable('fluid_block_group_header'), variants: ['split' => new Translatable('fluid_kit_bulma_hero_split'), 'compact' => new Translatable('fluid_kit_bulma_hero_compact')])]
final class Hero extends Element
{
    #[Text(new Translatable('fluid_field_title'), required: true, note: new Translatable('fluid_kit_bulma_hero_title_note'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_text_optional'), maxLength: 400, rows: 2)]
    public string $text = '';

    #[Text(new Translatable('fluid_field_button_label'), maxLength: 40, width: 'half')]
    public string $buttonLabel = '';

    #[Link(new Translatable('fluid_field_button_link'), width: 'half')]
    public string $buttonLink = '';

    #[Text(new Translatable('fluid_field_button2_label'), maxLength: 40, width: 'half', variants: ['split'])]
    public string $button2Label = '';

    #[Link(new Translatable('fluid_field_button2_link'), width: 'half', variants: ['split'])]
    public string $button2Link = '';

    #[MediaPicker(new Translatable('fluid_field_image_optional'), preview: true, variants: ['split'])]
    public ?Media $image = null;

    #[Override]
    public function output(): string
    {
        $compact = 'compact' === $this->context()->variant();
        $text = '<h1 id="' . escape($this->context()->titleId()) . '" class="title ' . ($compact ? 'is-2' : 'is-1') . '"' . $this->edit('title') . '>' . Html::emphasis($this->title) . '</h1>'
            . '<p class="subtitle is-4"' . $this->edit('text', 'lines') . '>' . nl2br(escape($this->text), false) . '</p>'
            . '<div class="buttons are-medium">' . $this->button($this->buttonLabel, $this->buttonLink, 'button_label') . ($compact ? '' : $this->button($this->button2Label, $this->button2Link, 'button2_label', 'is-light')) . '</div>';

        return '<div class="hero' . ($compact ? ' is-small' : '') . '"><div class="hero-body"><div class="container">'
            . ($compact || null === $this->image ? $text : '<div class="columns is-vcentered is-variable is-6"><div class="column">' . $text . '</div>'
                . '<div class="column is-5">' . Html::image($this->image, '4:3', '(min-width: 769px) 42vw, 100vw', 'bk-round') . '</div></div>')
            . '</div></div></div>';
    }
}
