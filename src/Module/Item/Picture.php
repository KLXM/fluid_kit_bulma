<?php

namespace Klxm\FluidKitBulma\Module\Item;

use Klxm\Fluid\Field\MediaPicker;
use Klxm\Fluid\Field\Text;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\Translatable;

/** An entry of the element „Galerie“ */
final class Picture
{
    #[MediaPicker(new Translatable('fluid_field_image'), preview: true)]
    public ?Media $image = null;

    #[Text(new Translatable('fluid_field_caption_optional'), maxLength: 140)]
    public string $caption = '';
}
