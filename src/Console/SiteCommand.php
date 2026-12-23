<?php

namespace Klxm\FluidKitBulma\Console;

use Klxm\Fluid\BlockModule;
use Klxm\Fluid\FluidAddon;
use Klxm\FluidKitBulma\BulmaKit;
use Klxm\FluidKitBulma\FluidKitBulmaAddon;
use Klxm\FluidKitBulma\KitPerDomain;
use Redaxo\Core\Cache\Cache;
use Redaxo\Core\Console\AbstractCommand;
use Redaxo\Core\Content\ArticleRevision;
use Redaxo\Core\Content\CategoryHandler;
use Redaxo\Core\Content\ContentHandler;
use Redaxo\Core\Database\Sql;
use Redaxo\Core\Language\Language;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Style\SymfonyStyle;
use Yakamara\YRewrite\YRewrite;

use function array_map;
use function array_unique;
use function array_values;
use function class_exists;
use function dirname;
use function in_array;
use function is_array;
use function is_string;
use function str_starts_with;
use function substr;

/**
 * The demo website in kit „Bulma“: a category tree of its own, a yrewrite domain with this mount point and the kit for
 * that domain. Existing content stays; running it again only refills the pages (with --update).
 */
#[AsCommand(name: 'fluid-kit-bulma:site', description: 'Creates the demo website in kit "Bulma" on a domain of its own (pages, yrewrite domain, kit of the domain)')]
final class SiteCommand extends AbstractCommand
{
    public function __invoke(SymfonyStyle $io,
        #[Option(description: 'Domain of the website, e.g. bulma.example.org')] string $domain = '',
        #[Option(description: 'Refill the existing pages (their content in the start language is replaced)')] bool $update = false): int
    {
        if (1 !== preg_match('~^[a-z0-9.-]+(:\d+)?$~', $domain)) {
            $io->error('Name the domain: --domain=bulma.example.org');

            return self::FAILURE;
        }
        if (!class_exists(YRewrite::class)) {
            $io->error('A domain of its own needs yakamara/yrewrite. Without it: choose the kit in the website settings and the template "Bulma" for your pages.');

            return self::FAILURE;
        }
        $addon = FluidKitBulmaAddon::instance();
        /** @var list<array<string, mixed>> $pages */
        $pages = (static fn (string $file): array => (array) require $file)(dirname(__DIR__, 2) . '/demo/pages.php');
        $lang = Language::getStartId();
        /** @var array<string, int> $ids slug => id of an earlier run */
        $ids = (array) $addon->getConfig('pages', []);

        $new = [];
        foreach ($pages as $i => $page) {
            $slug = (string) $page['slug'];
            if (isset($ids[$slug]) && Sql::factory()->getArray('SELECT id FROM rex_article WHERE id = ?', [$ids[$slug]])) {
                continue;
            }
            // the first page is the mount point, the others are below it
            $parent = 0 === $i ? null : $ids[(string) ($page['parent'] ?? $pages[0]['slug'])];
            $ids[$slug] = CategoryHandler::add(['parent_id' => $parent, 'priority' => 99, 'name' => (string) $page['title'], 'status' => 1])->id;
            $new[] = $slug;
        }
        $addon->setConfig('pages', $ids);
        // the website has one language: offline in the others, where yrewrite would list the pages under another domain
        foreach ($ids as $id) {
            Sql::factory()->setQuery('UPDATE rex_article_translation SET template = ?, status = 1 WHERE article_id = ? AND language_id = ?', ['bulma', $id, $lang]);
            Sql::factory()->setQuery('UPDATE rex_article_translation SET status = 0 WHERE article_id = ? AND language_id <> ?', [$id, $lang]);
        }

        foreach ($pages as $page) {
            $slug = (string) $page['slug'];
            if (!in_array($slug, $new, true) && !$update) {
                continue;
            }
            Sql::factory()->setQuery('DELETE FROM rex_article_slice WHERE article_id = ? AND language_id = ?', [$ids[$slug], $lang]);
            Sql::factory()->setQuery('UPDATE rex_article SET yrewrite_title = ?, yrewrite_description = ? WHERE id = ?',
                [(string) ($page['seo_title'] ?? ''), (string) ($page['description'] ?? ''), $ids[$slug]]);
            foreach ($page['blocks'] as $block) {
                $this->add($ids[$slug], $lang, $block, [], $ids);
                foreach ($block['children'] ?? [] as [$col, $child]) {
                    $this->add($ids[$slug], $lang, $child, ['col' => $col], $ids);
                }
            }
        }

        $root = $ids[(string) $pages[0]['slug']];
        $row = Sql::factory()->getArray('SELECT id FROM rex_yrewrite_domain WHERE domain = ?', [$domain]);
        if (!$row) {
            Sql::factory()->setQuery('INSERT INTO rex_yrewrite_domain SET domain = ?, mount_id = ?, start_id = ?, notfound_id = ?, clangs = ?, clang_start = ?, clang_start_auto = "", clang_start_hidden = "|1|", robots = ?, title_scheme = ?, description = ""',
                [$domain, $root, $root, $root, '|' . $lang . '|', $lang, "User-agent: *\nDisallow:", '%T']);
            $io->note('yrewrite domain "' . $domain . '" created.');
        }
        $addon->setConfig('domains', array_values(array_unique([...KitPerDomain::domains(), $domain])));
        Cache::delete();
        YRewrite::deleteCache();
        $io->success('Website in kit "' . BulmaKit::instance()->label() . '" on ' . $domain . ' (' . ($new ? 'created: ' . implode(', ', $new) : ($update ? 'refilled' : 'unchanged')) . ').');

        return self::SUCCESS;
    }

    /**
     * @param array<string, mixed> $block
     * @param array<string, mixed> $tunes
     * @param array<string, int> $ids
     */
    private function add(int $article, int $lang, array $block, array $tunes, array $ids): void
    {
        $map = static function (mixed $v) use (&$map, $ids): mixed {
            if (is_array($v)) {
                return array_map($map, $v);
            }

            return is_string($v) && str_starts_with($v, 'slug:') ? 'redaxo://' . $ids[substr($v, 5)] : $v;
        };
        foreach (array_unique([ArticleRevision::LIVE, FluidAddon::revision()]) as $revision) {
            ContentHandler::addSlice($article, $lang, 1, 'bulma.' . $block['type'], BlockModule::store($map($block['data'] ?? []), $tunes + ($block['tunes'] ?? [])), revision: $revision);
        }
    }
}
