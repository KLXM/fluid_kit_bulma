<?php

namespace Klxm\FluidKitBulma\Module\Item;

use Klxm\Fluid\Field\RichText;
use Klxm\Fluid\Field\Text;
use Redaxo\Core\Translation\Translatable;

/** An entry of the element „FAQ“ */
final class Question
{
    #[Text(new Translatable('fluid_kit_bulma_faq_q'), required: true, maxLength: 200)]
    public string $q = '';

    #[RichText(new Translatable('fluid_kit_bulma_faq_a'), required: true)]
    public string $a = '';
}
