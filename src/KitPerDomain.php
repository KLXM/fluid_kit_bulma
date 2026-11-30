<?php

namespace Klxm\FluidKitBulma;

use Klxm\Fluid\Kit;
use Redaxo\Core\Core;
use Redaxo\Core\ExtensionPoint\ExtensionPoint;
use Redaxo\Core\Http\Request;
use Yakamara\YRewrite\Domain;
use Yakamara\YRewrite\YRewrite;

use function array_map;
use function array_values;
use function class_exists;
use function in_array;

/**
 * One REDAXO, several websites, each with its own kit: on the domains in the addon's setting `domains` (host names,
 * written by `fluid-kit-bulma:site`) the website appears in kit „Bulma“, everywhere else in the kit of the settings.
 *
 * In a project the same takes three lines, see README.
 */
final class KitPerDomain
{
    /** @internal self-test: kit „Bulma“ regardless of the domain */
    public static bool $force = false;

    /** @param ExtensionPoint<string> $ep */
    public static function choose(ExtensionPoint $ep): string
    {
        if (self::$force) {
            return BulmaKit::KEY;
        }
        $domain = self::domain();

        return null !== $domain && in_array($domain->getName(), self::domains(), true) && null !== Kit::get(BulmaKit::KEY)
            ? BulmaKit::KEY : (string) $ep->subject;
    }

    /** @return list<string> host names of the websites in kit „Bulma“ */
    public static function domains(): array
    {
        return array_values(array_map(strval(...), (array) FluidKitBulmaAddon::instance()->getConfig('domains', [])));
    }

    /** Domain of the website; in the backend that of the article being edited */
    private static function domain(): ?Domain
    {
        if (!class_exists(YRewrite::class)) {
            return null;
        }
        $article = Core::isBackend() ? Request::get('article_id', 'int', 0) : 0;

        return $article > 0 ? YRewrite::getDomainByArticleId($article) : YRewrite::getCurrentDomain();
    }
}
