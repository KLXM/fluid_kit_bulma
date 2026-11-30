<?php

namespace Klxm\FluidKitBulma;

use Klxm\Fluid\Address;
use Klxm\Fluid\Editing;
use Klxm\Fluid\InlineStyle;
use Klxm\Fluid\Media\AltText;
use Klxm\Fluid\RichText;
use Klxm\ImageEditor\ImageEditor;
use Redaxo\Core\Language\Language;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\Translation\I18n;

use function class_exists;
use function parse_url;
use function preg_match;
use function preg_replace;
use function Redaxo\Core\View\escape;
use function str_replace;

use const PHP_URL_HOST;

/** Small helpers for the HTML of the elements and the page frame. */
final class Html
{
    /** Fixed text for visitors in the language of the page (lang files of this package) */
    public static function text(string $key): string
    {
        return I18n::rawMsgInLocale('fluid_kit_bulma_site_' . $key, 'de' === Language::getCurrent()->code ? 'de_de' : 'en_gb');
    }

    /** Headline with emphasis: *word* → <em>; while editing the asterisks stay visible, so they are not lost */
    public static function emphasis(string $text): string
    {
        $mark = Editing::active() ? '<span class="hl-mark">*</span>' : '';

        return (string) preg_replace('~\*([^*]+)\*~u', $mark . '<em class="hl">$1</em>' . $mark, escape($text));
    }

    /** Attributes of a link: value of a link field (redaxo://12, /path, https://…, #anchor) → href, other websites in a new tab */
    public static function link(string $value): string
    {
        $href = RichText::linkUrl($value) ?? ('' === $value ? '#' : Address::localize($value));
        $external = 1 === preg_match('~^https?://~', $href) && parse_url($href, PHP_URL_HOST) !== parse_url(Address::absolute('/'), PHP_URL_HOST);

        return 'href="' . escape($href) . '"' . ($external ? ' target="_blank" rel="noopener"' : '');
    }

    /** Text with formatting (rich text field), safe for output */
    public static function rich(string $html): string
    {
        return RichText::html($html);
    }

    /**
     * Image in Bulma's .image. Ratio '4:3' → class is-4by3. With the addon image_editor in matching sizes, without it the
     * original file.
     */
    public static function image(?Media $media, string $ratio = '', string $sizes = '100vw', string $class = ''): string
    {
        if (null === $media) {
            return Editing::active() ? '<figure class="image bk-empty ' . $class . '"></figure>' : '';
        }
        $src = $media->getUrl();
        $more = '';
        if (class_exists(ImageEditor::class) && null === ImageEditor::editable($media)) {
            $crop = '' !== $ratio ? $ratio : null;
            $src = ImageEditor::url($media->fileName, 1280, $crop);
            $more = ' srcset="' . escape(ImageEditor::srcset($media->fileName, $crop)) . '" sizes="' . escape($sizes) . '"'
                . InlineStyle::attr(ImageEditor::imgStyle($media->fileName));   // focal point
        }

        return '<figure class="image ' . ('' !== $ratio ? 'is-' . str_replace(':', 'by', $ratio) . ' ' : '') . $class . '">'
            . '<img src="' . escape($src) . '"' . $more . ' alt="' . escape(AltText::attribute($media)) . '" loading="lazy" decoding="async"></figure>';
    }
}
