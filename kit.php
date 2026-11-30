<?php

/*
 * Kit „Bulma“: what the style editor, the section settings and the text editor offer. Everything here are classes and
 * variables of Bulma – the content itself knows nothing about it and also appears in any other kit.
 */

use Redaxo\Core\Translation\I18n;

$t = static fn (string $key): string => I18n::rawMsg('fluid_kit_bulma_' . $key);
// A variant this kit has no view for: left out of the selection
$without = static fn (string ...$variants): array => ['variants' => array_fill_keys($variants, false)];

return [
    'label' => 'Bulma',
    // The same keys as in NativeCSS, so sections keep their background when the kit changes
    'backgrounds' => ['white' => $t('bg_white'), 'muted' => $t('bg_muted'), 'tint' => $t('bg_tint'), 'accent' => $t('bg_accent'), 'dark' => $t('bg_dark')],
    'dark_backgrounds' => ['dark'],
    'text' => [
        'paragraphs' => ['is-size-4' => $t('text_lead'), 'is-size-7' => $t('text_small'), 'notification' => $t('text_note'),
            'notification is-warning is-light' => $t('text_warning'), 'has-text-centered' => $t('text_center')],
        'colors' => ['has-text-primary-on-scheme' => $t('color_primary'), 'has-text-link-on-scheme' => $t('color_link'),
            'has-text-success-on-scheme' => $t('color_success'), 'has-text-danger-on-scheme' => $t('color_danger')],
        'links' => ['button is-primary' => $t('button_primary'), 'button is-link is-light' => $t('button_light'), 'button' => $t('button_plain')],
    ],
    'design' => require __DIR__ . '/design.php',
    'blocks' => [
        'hero' => $without('fullbleed', 'cards', 'type', 'scale', 'collage', 'compare'),
        'media_text' => $without('split', 'overlap', 'morph'),
        'cards' => $without('overlay', 'reel', 'stack', 'scroll'),
        'gallery' => $without('masonry', 'justified'),
        'quote' => $without('reel', 'marquee', 'reveal'),
        'cta' => $without('split', 'big'),
    ],
];
