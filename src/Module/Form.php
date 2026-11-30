<?php

namespace Klxm\FluidKitBulma\Module;

use Klxm\Fluid\Field\AsFluidBlock;
use Klxm\Fluid\Field\Collection;
use Klxm\Fluid\Field\Text;
use Klxm\Fluid\Field\Textarea;
use Klxm\FluidKitBulma\Element;
use Klxm\FluidKitBulma\Module\Item\FormField;
use Redaxo\Core\Content\AsModule;
use Redaxo\Core\Translation\Translatable;


/**
 * 12. A form (needs the addon YForm, otherwise the element is not offered). YForm checks, saves and mails; Theme only names
 * the CSS classes. This one uses a view file (views/form.php) – for longer HTML that reads better than strings.
 */
#[AsModule('bulma.form', new Translatable('fluid_kit_bulma_form'))]
#[AsFluidBlock(icon: 'envelope-simple', group: new Translatable('fluid_block_group_data'), requires: 'yform', nestable: true)]
final class Form extends Element
{
    #[Text(new Translatable('fluid_field_title'), maxLength: 110)]
    public string $title = '';

    #[Textarea(new Translatable('fluid_field_intro'), maxLength: 400, rows: 2)]
    public string $intro = '';

    /** @var list<FormField> */
    #[Collection(new Translatable('fluid_kit_bulma_form_fields'), item: FormField::class, itemLabel: new Translatable('fluid_kit_bulma_form_field'), titleField: 'label', max: 20)]
    public array $fields = [];

    #[Text(new Translatable('fluid_kit_bulma_form_mail'), note: new Translatable('fluid_kit_bulma_form_mail_note'), maxLength: 300, width: 'half')]
    public string $mailTo = '';

    #[Text(new Translatable('fluid_kit_bulma_form_submit'), maxLength: 40, width: 'half')]
    public string $submit = '';

    #[Textarea(new Translatable('fluid_kit_bulma_form_success'), maxLength: 600, rows: 2)]
    public string $success = '';
}
