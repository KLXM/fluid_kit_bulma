<?php

namespace Klxm\FluidKitBulma;

use Klxm\Fluid\BlockModule;
use Override;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Content\ArticleContent;
use Redaxo\Core\Content\AsTemplate;
use Redaxo\Core\Content\Category;
use Redaxo\Core\Content\ContentSection;
use Redaxo\Core\Content\Template;
use Redaxo\Core\View\HasView;
use Yakamara\YRewrite\YRewrite;

use function array_filter;
use function array_map;
use function array_values;
use function class_exists;
use function in_array;
use function is_a;

/** Page frame: an ordinary template of REDAXO, the markup is in BulmaTemplate.view.php. */
#[AsTemplate('bulma', 'Bulma')]
final class BulmaTemplate extends Template
{
    use HasView;

    #[Override]
    public function render(ArticleContent $content): string
    {
        return $this->renderView($content);
    }

    /** Of the elements only those of this kit; ordinary modules as usual */
    #[Override]
    public function isModuleAllowed(ContentSection $section, string $module): bool
    {
        return !is_a($module, BlockModule::class, true) || $module::kit() instanceof BulmaKit;
    }

    /** Start page: that of the domain (yrewrite), otherwise that of the website */
    public static function startId(): int
    {
        return (class_exists(YRewrite::class) ? YRewrite::getCurrentDomain()?->getStartId() : null) ?: Article::getSiteStartArticleId();
    }

    /** Category the website starts at (yrewrite: mount point of the domain), null = top level */
    public static function root(): ?Category
    {
        $mount = class_exists(YRewrite::class) ? (int) YRewrite::getCurrentDomain()?->getMountId() : 0;

        return $mount > 0 ? Category::get($mount) : null;
    }

    /** @return list<Category> Menu items below a category (online and permitted) – an ordinary loop over the structure */
    public static function menu(?Category $parent): array
    {
        $root = self::root();
        $items = array_values(array_filter($parent?->getChildren(true) ?? Category::getRootCategories(true), static fn (Category $c): bool => $c->isPermitted()));
        if (null !== $root || null !== $parent || !class_exists(YRewrite::class)) {
            return $items;
        }
        // main website: without the websites of other domains
        $foreign = array_map(static fn ($domain): int => $domain->getMountId(), YRewrite::getDomains());

        return array_values(array_filter($items, static fn (Category $c): bool => !in_array($c->id, $foreign, true)));
    }
}
