<?php

namespace Klxm\FluidKitBulma\Module\Item;

use Klxm\Fluid\Field\Link;
use Klxm\Fluid\Field\MediaPicker;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\Translatable;

/** An entry of the element „Karten“ */
final class Card
{
    #[MediaPicker(new Translatable('fluid_field_image_optional'), preview: true)]
    public ?Media $image = null;

    #[Text(new Translatable('fluid_field_title'), required: true, maxLength: 90)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_text'), maxLength: 240, rows: 2)]
    public string $text = '';

    #[Link(new Translatable('fluid_field_link'))]
    public string $link = '';
}
