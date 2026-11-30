<?php

namespace Klxm\FluidKitBulma;

use Klxm\Fluid\BlockModule;
use Klxm\Fluid\Editing;
use Klxm\Fluid\Kit;
use Override;

use function nl2br;
use function Redaxo\Core\View\escape;
use function trim;

/**
 * Base of the kit's elements: says which kit they belong to and saves a little typing. An element itself is a module
 * like any other – fields as properties, output() for the HTML.
 */
abstract class Element extends BlockModule
{
    #[Override]
    public static function kit(): Kit
    {
        return BulmaKit::instance();
    }

    /** Headline and introduction of a section – shown empty while editing, so they can be filled on the page */
    protected function head(string $title, string $intro = '', string $class = ''): string
    {
        $html = '';
        if ('' !== trim($title) || Editing::active()) {
            $html .= '<h2 id="' . escape($this->context()->titleId()) . '" class="title is-2"' . $this->edit('title') . '>' . escape($title) . '</h2>';
        }
        if ('' !== trim($intro) || Editing::active()) {
            $html .= '<p class="subtitle is-5"' . $this->edit('intro', 'lines') . '>' . nl2br(escape($intro), false) . '</p>';
        }

        return '' !== $html ? '<header class="block bk-head ' . $class . '">' . $html . '</header>' : '';
    }

    /** A button in Bulma's look; $field is the field of its label (editable on the page) */
    protected function button(string $label, string $link, string $field, string $class = 'is-primary'): string
    {
        if ('' === trim($label)) {
            return '';
        }

        return '<a class="button ' . $class . '" ' . Html::link($link) . '><span' . $this->edit($field) . '>' . escape($label) . '</span></a>';
    }
}
