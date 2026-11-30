<?php

/*
 * Style editor of the kit „Bulma“: each value is a variable of Bulma. Colors in Bulma consist of hue, saturation and
 * lightness (all shades are calculated from them), therefore sliders instead of a color picker.
 */

use Redaxo\Core\Translation\I18n;

$t = static fn (string $key): string => I18n::rawMsg('fluid_kit_bulma_design_' . $key);
$range = static fn (string $name, string $var, float $min, float $max, float $default, string $unit, float $step = 1): array => [
    'name' => $name, 'label' => $t($name), 'type' => 'range', 'var' => $var, 'min' => $min, 'max' => $max, 'step' => $step, 'default' => $default, 'unit' => $unit,
];

$sans = 'Inter,"SF Pro","Segoe UI",Roboto,Oxygen,Ubuntu,"Helvetica Neue",Helvetica,Arial,sans-serif';

return [
    'groups' => [
        ['id' => 'primary', 'label' => $t('group_primary'), 'tokens' => [
            $range('primary_h', '--bulma-primary-h', 0, 360, 171, 'deg'),
            $range('primary_s', '--bulma-primary-s', 0, 100, 100, '%'),
            $range('primary_l', '--bulma-primary-l', 20, 80, 41, '%'),
            ['name' => 'primary_text', 'label' => $t('primary_text'), 'type' => 'choice', 'var' => '--bulma-primary-invert-l', 'default' => 'dark',
                'options' => ['dark' => $t('text_dark'), 'light' => $t('text_light')], 'values' => ['dark' => '5%', 'light' => '100%']],
        ]],
        ['id' => 'link', 'label' => $t('group_link'), 'tokens' => [
            $range('link_h', '--bulma-link-h', 0, 360, 233, 'deg'),
            $range('link_s', '--bulma-link-s', 0, 100, 100, '%'),
            $range('link_l', '--bk-link-l', 20, 60, 45, '%'),
        ]],
        ['id' => 'scheme', 'label' => $t('group_scheme'), 'tokens' => [
            ['name' => 'scheme', 'label' => $t('scheme'), 'type' => 'choice', 'class' => 'theme-{value}', 'default' => 'auto',
                'options' => ['auto' => $t('scheme_auto'), 'light' => $t('scheme_light'), 'dark' => $t('scheme_dark')]],
            $range('scheme_h', '--bulma-scheme-h', 0, 360, 221, ''),
            $range('scheme_s', '--bulma-scheme-s', 0, 60, 14, '%'),
        ]],
        ['id' => 'type', 'label' => $t('group_type'), 'tokens' => [
            ['name' => 'font_body', 'label' => $t('font_body'), 'type' => 'font', 'var' => '--bulma-family-primary', 'default' => 'bulma'],
            ['name' => 'font_head', 'label' => $t('font_head'), 'type' => 'font', 'var' => '--bulma-family-secondary', 'default' => 'bulma'],
            $range('heading_weight', '--bk-heading-weight', 400, 900, 700, '', 100),
        ]],
        ['id' => 'shape', 'label' => $t('group_shape'), 'tokens' => [
            $range('radius', '--bulma-radius', 0, 1.5, 0.375, 'rem', 0.125),
            $range('radius_large', '--bulma-radius-large', 0, 2, 0.75, 'rem', 0.125),
        ]],
    ],
    'fonts' => [
        'bulma' => ['label' => 'Bulma (' . $t('font_system') . ')', 'stack' => $sans],
        'serif' => ['label' => $t('font_serif'), 'stack' => '"Iowan Old Style","Palatino Linotype",Palatino,Georgia,serif'],
        'rounded' => ['label' => $t('font_rounded'), 'stack' => 'ui-rounded,"SF Pro Rounded","Hiragino Maru Gothic ProN",Nunito,"Segoe UI",sans-serif'],
    ],
    'presets' => [
        'bulma' => ['label' => 'Bulma', 'description' => $t('preset_bulma'), 'values' => []],
        'forest' => ['label' => $t('preset_forest'), 'description' => $t('preset_forest_desc'), 'values' => ['primary_h' => 150, 'primary_s' => 60, 'primary_l' => 26, 'primary_text' => 'light',
            'link_h' => 150, 'link_s' => 60, 'link_l' => 26, 'scheme_h' => 90, 'scheme_s' => 12, 'font_head' => 'serif', 'radius' => 0.25, 'radius_large' => 0.5]],
        'berry' => ['label' => $t('preset_berry'), 'description' => $t('preset_berry_desc'), 'values' => ['primary_h' => 330, 'primary_s' => 75, 'primary_l' => 38, 'primary_text' => 'light',
            'link_h' => 290, 'link_s' => 55, 'link_l' => 40, 'scheme_h' => 320, 'scheme_s' => 14, 'font_body' => 'rounded', 'font_head' => 'rounded', 'radius' => 1, 'radius_large' => 1.5]],
        'night' => ['label' => $t('preset_night'), 'description' => $t('preset_night_desc'), 'values' => ['scheme' => 'dark', 'primary_h' => 45, 'primary_s' => 95, 'primary_l' => 55,
            'link_h' => 45, 'link_s' => 90, 'scheme_h' => 225, 'scheme_s' => 30]],
    ],
];
