<?php

namespace Klxm\FluidKitBulma;

use Klxm\Fluid\AsFluidKit;
use Klxm\Fluid\Editing;
use Klxm\Fluid\Kit;
use Override;
use Redaxo\Core\Content\Article;

use function dirname;

/**
 * Kit „Bulma“: no parent kit, own page frame and own views with the classes of Bulma (https://bulma.io, MIT). The
 * stylesheet of Bulma is used unchanged; css/kit.css adds only what Bulma has no class for.
 */
#[AsFluidKit(self::KEY, 'Bulma')]
final class BulmaKit extends Kit
{
    public const string KEY = 'bulma';

    /** The kit's files are next to src/ */
    #[Override]
    public function path(string $file = ''): string
    {
        return dirname(__DIR__) . ('' !== $file ? '/' . $file : '');
    }

    /** Bulma, the design values on top of it, then the few styles of this kit */
    #[Override]
    public function head(Article $article): string
    {
        $h = self::titleTags($article)
            . self::stylesheets([$this->assetUrl('css/bulma.min.css')])
            . $this->design()->head()
            . self::stylesheets([$this->assetUrl('css/kit.css'), ...$this->kitCss()]);

        return $h . (Editing::active() ? '' : self::script($this->assetUrl('js/kit.js'), true));
    }

    #[Override]
    public function htmlClass(): string
    {
        return 'kit-bulma';
    }
}
