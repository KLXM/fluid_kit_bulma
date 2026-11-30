<?php

namespace Klxm\FluidKitBulma\Module\Item;

use Klxm\Fluid\Field\Checkbox;
use Klxm\Fluid\Field\Choice;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Redaxo\Core\Translation\Translatable;

/** A field of the element „Formular“ */
final class FormField
{
    #[Choice(new Translatable('fluid_field_kind'), choices: [
        'text' => new Translatable('fluid_formtype_text'),
        'email' => new Translatable('fluid_formtype_email'),
        'select' => new Translatable('fluid_formtype_select'),
        'textarea' => new Translatable('fluid_formtype_textarea'),
        'checkbox' => new Translatable('fluid_formtype_checkbox'),
    ], width: 'half')]
    public string $type = 'text';

    #[Checkbox(new Translatable('fluid_kit_bulma_form_required'), width: 'half')]
    public bool $required = false;

    #[Text(new Translatable('fluid_kit_bulma_form_label'), required: true, maxLength: 300)]
    public string $label = '';

    #[Textarea(new Translatable('fluid_kit_bulma_form_options'), rows: 3)]
    public string $options = '';
}
