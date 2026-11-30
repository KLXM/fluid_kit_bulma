<?php

/**
 * Helpers of the kit „Bulma“. The general ones – escaping, links, images from the media pool, rich text, visitor texts –
 * are those of fluid plus (they output no framework classes); here is what builds Bulma's markup.
 */

use Klxm\Fluid\Block;
use Klxm\Fluid\Media\ImagePlaces;
use Klxm\FluidPlus\Kit\Native\NativeKit;
use Klxm\ImageEditor\ImageEditor;
use Redaxo\Core\Translation\I18n;
use Yakamara\YForm\Form\Theme\Theme;

require_once NativeKit::instance()->path('functions.php');

/** Head of a section: label, headline, introduction */
function bulma_head(Block $b, string $class = ''): string
{
    $d = $b->data;
    $h = bulma_eyebrow($b);
    if ('' !== trim((string) ($d['title'] ?? '')) || is_editing()) {
        $h .= '<h2 id="' . e($b->titleId()) . '" class="title is-2"' . $b->edit('title') . '>' . fluid_title((string) ($d['title'] ?? '')) . '</h2>';
    }
    $intro = trim((string) ($d['intro'] ?? ''));
    if ('' !== $intro || (is_editing() && array_key_exists('intro', $d))) {
        $h .= '<p class="subtitle is-5"' . $b->edit('intro', 'lines') . '>' . nl2br(e($intro), false) . '</p>';
    }

    return '' !== $h ? '<header class="block bk-head' . ('' !== $class ? ' ' . e($class) : '') . '">' . $h . '</header>' : '';
}

function bulma_eyebrow(Block $b): string
{
    $text = trim((string) ($b->data['eyebrow'] ?? ''));

    return '' !== $text || is_editing() ? '<p class="bk-eyebrow"' . $b->edit('eyebrow') . '>' . e($text) . '</p>' : '';
}

/** Buttons of an element (fields button_* and button2_*) */
function bulma_buttons(Block $b, string $class = '', string $first = 'is-primary', string $second = 'is-light'): string
{
    $h = '';
    foreach (['button' => $first, 'button2' => $second] as $k => $style) {
        $label = trim((string) ($b->data[$k . '_label'] ?? ''));
        $link = trim((string) ($b->data[$k . '_link'] ?? ''));
        if ('' === $label || ('' === $link && !is_editing())) {
            continue;
        }
        $h .= '<a class="button ' . $style . '" ' . fluid_link_attrs($link) . '><span' . $b->edit($k . '_label') . '>' . e($label) . '</span>' . fluid_ext_note(fluid_link($link)) . '</a>';
    }

    return '' !== $h ? '<div class="buttons' . ('' !== $class ? ' ' . e($class) : '') . '">' . $h . '</div>' : '';
}

/** List with check marks */
function bulma_checks(array $lines): string
{
    return $lines ? '<ul class="bk-checks" role="list">' . implode('', array_map(static fn (string $l): string => '<li>' . icon('check-circle') . '<span>' . e($l) . '</span></li>', $lines)) . '</ul>' : '';
}

/** Image in Bulma's .image with fixed aspect ratio (4:3 → is-4by3); fit „original“ keeps the image's own proportions */
function bulma_image(?string $file, string $sizes, string $ratio = '', string $class = '', array $opt = []): string
{
    $place = $file ? ImagePlaces::peek($file) : null;
    $fit = null !== $place ? $place->fit->value : ($file && class_exists(ImageEditor::class) ? (ImageEditor::stored($file)['fit'] ?? '') : '');
    $ratio = 'original' === $fit || 1 !== preg_match('~^\d+:\d+$~', $ratio) ? '' : $ratio;
    $cls = trim('image ' . ('' !== $ratio ? 'is-' . str_replace(':', 'by', '21:9' === $ratio ? '2:1' : $ratio) : '') . ' ' . $class);
    $pic = img($file, $sizes, ('' !== $ratio ? ['ratio' => $ratio] : []) + $opt);
    if ('' !== $pic) {
        return '<figure class="' . e($cls) . '">' . $pic . '</figure>';
    }

    return is_editing() ? '<figure class="' . e($cls) . ' bk-empty"><span class="has-ratio">' . e(I18n::rawMsg('fluid_field_image')) . '</span></figure>' : '';
}

/** Note in an empty element (editors only) */
function bulma_empty(string $key): string
{
    return is_editing() ? '<p class="notification is-light">' . I18n::msg($key) . '</p>' : '';
}

/** YForm in Bulma: the class names of its form elements */
function bulma_form_theme(): Theme
{
    return new Theme(
        form: 'bk-form', group: 'field', groupInvalid: 'is-invalid', label: 'label', control: 'input', staticControl: 'input is-static', controlInvalid: 'is-danger',
        select: 'bk-select', checkWrapper: 'bk-check', checkInput: '', checkLabel: 'checkbox', radioWrapper: 'bk-check', help: 'help', error: 'help is-danger',
        row: 'columns is-multiline', column: 'column is-%d', fieldset: 'field', legend: 'label', buttons: 'field', submit: 'button is-primary', secondary: 'button is-light',
        buttonSmall: 'is-small', alertError: 'notification is-danger is-light', alertSuccess: 'notification is-success is-light',
    );
}
