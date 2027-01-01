<?php

namespace Klxm\FluidKitBulma\Console;

use Klxm\Fluid\BlockModule;
use Klxm\Fluid\FluidAddon;
use Klxm\Fluid\Settings;
use Klxm\FluidKitBulma\BulmaKit;
use Klxm\FluidKitBulma\FluidKitBulmaAddon;
use Klxm\FluidKitBulma\KitPerDomain;
use Redaxo\Core\Cache\Cache;
use Redaxo\Core\Console\AbstractCommand;
use Redaxo\Core\Content\ArticleHandler;
use Redaxo\Core\Content\ArticleRevision;
use Redaxo\Core\Content\CategoryHandler;
use Redaxo\Core\Content\ContentHandler;
use Redaxo\Core\Core;
use Redaxo\Core\Database\Sql;
use Redaxo\Core\Filesystem\File;
use Redaxo\Core\Filesystem\Path;
use Redaxo\Core\Language\Language;
use Redaxo\Core\MediaPool\Media;
use Redaxo\Core\MediaPool\MediaHandler;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\HttpFoundation\File\File as UploadFile;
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
 * The demo website in kit „Bulma“. Two ways:
 *
 * - without --domain as the main website of a fresh installation (fluid only): start page and pages at the top level,
 *   the kit as the website's kit;
 * - with --domain as a website of its own next to others: a category tree, a yrewrite domain with this mount point and
 *   the kit for that domain.
 *
 * The images come from demo/media (only missing ones are added). Pages with elements whose addon is missing (the form
 * needs YForm) are left out. Existing content stays; running it again only refills the pages (with --update).
 */
#[AsCommand(name: 'fluid-kit-bulma:site', description: 'Creates the demo website in kit "Bulma": as the main website or, with --domain, on a domain of its own (yrewrite)')]
final class SiteCommand extends AbstractCommand
{
    public function __invoke(SymfonyStyle $io,
        #[Option(description: 'Domain of its own, e.g. bulma.example.org (needs yrewrite); without: the main website')] string $domain = '',
        #[Option(description: 'Refill the existing pages (their content in the start language is replaced)')] bool $update = false): int
    {
        $main = '' === $domain;
        if (!$main && 1 !== preg_match('~^[a-z0-9.-]+(:\d+)?$~', $domain)) {
            $io->error('Invalid domain, e.g. --domain=bulma.example.org');

            return self::FAILURE;
        }
        if (!$main && !class_exists(YRewrite::class)) {
            $io->error('A domain of its own needs yakamara/yrewrite. Without --domain the pages become the main website.');

            return self::FAILURE;
        }
        $addon = FluidKitBulmaAddon::instance();
        $images = self::media();
        /** @var list<array<string, mixed>> $pages */
        $pages = (static fn (string $file): array => (array) require $file)(dirname(__DIR__, 2) . '/demo/pages.php');
        // leave out pages with elements that are not available here (form without YForm)
        $pages = array_values(array_filter($pages, static fn (array $page): bool => [] === array_filter((array) $page['blocks'],
            static fn (array $b): bool => !self::available((string) $b['type']))));
        $lang = Language::getStartId();
        /** @var array<string, int> $ids slug => id of an earlier run */
        $ids = (array) $addon->getConfig('pages', []);

        $new = [];
        foreach ($pages as $i => $page) {
            $slug = (string) $page['slug'];
            if (isset($ids[$slug]) && Sql::factory()->getArray('SELECT id FROM rex_article WHERE id = ?', [$ids[$slug]])) {
                continue;
            }
            if ($main && 0 === $i) {
                // main website: the start page is an article at the top level, the menu lists the pages beside it
                $ids[$slug] = ArticleHandler::add(['category_id' => null, 'priority' => 1, 'name' => (string) $page['title'], 'status' => 1])->id;
            } else {
                // own domain: the first page is the mount point, the others are below it
                $parent = isset($page['parent']) ? $ids[(string) $page['parent']] : ($main ? null : $ids[(string) $pages[0]['slug']]);
                $ids[$slug] = CategoryHandler::add(['parent_id' => $parent, 'priority' => 99, 'name' => (string) $page['title'], 'status' => 1])->id;
            }
            $new[] = $slug;
        }
        $addon->setConfig('pages', $ids);
        $root = $ids[(string) $pages[0]['slug']];
        foreach ($pages as $page) {
            $id = $ids[(string) $page['slug']];
            Sql::factory()->setQuery('UPDATE rex_article_translation SET template = ?, status = 1 WHERE article_id = ? AND language_id = ?', ['bulma', $id, $lang]);
            // own domain with one language: offline in the others, where yrewrite would list the pages under another domain
            if (!$main) {
                Sql::factory()->setQuery('UPDATE rex_article_translation SET status = 0 WHERE article_id = ? AND language_id <> ?', [$id, $lang]);
            }
        }

        foreach ($pages as $page) {
            $slug = (string) $page['slug'];
            if (!in_array($slug, $new, true) && !$update) {
                continue;
            }
            Sql::factory()->setQuery('DELETE FROM rex_article_slice WHERE article_id = ? AND language_id = ?', [$ids[$slug], $lang]);
            if (class_exists(YRewrite::class)) {
                Sql::factory()->setQuery('UPDATE rex_article SET yrewrite_title = ?, yrewrite_description = ? WHERE id = ?',
                    [(string) ($page['seo_title'] ?? ''), (string) ($page['description'] ?? ''), $ids[$slug]]);
            }
            foreach ($page['blocks'] as $block) {
                $this->add($ids[$slug], $lang, $block, [], $ids);
                foreach ($block['children'] ?? [] as [$col, $child]) {
                    $this->add($ids[$slug], $lang, $child, ['col' => $col], $ids);
                }
            }
        }

        if ($main) {
            Core::setConfig('start_article_id', $root);
            Core::setConfig('notfound_article_id', $root);
            // several kits: choose „Bulma“ for the website (with fluid alone it is the only kit anyway)
            if (isset(Settings::schema()['kit'])) {
                Settings::save('kit', ['kit' => BulmaKit::KEY] + Settings::all());
            }
        } else {
            $row = Sql::factory()->getArray('SELECT id FROM rex_yrewrite_domain WHERE domain = ?', [$domain]);
            if (!$row) {
                Sql::factory()->setQuery('INSERT INTO rex_yrewrite_domain SET domain = ?, mount_id = ?, start_id = ?, notfound_id = ?, clangs = ?, clang_start = ?, clang_start_auto = "", clang_start_hidden = "|1|", robots = ?, title_scheme = ?, description = ""',
                    [$domain, $root, $root, $root, '|' . $lang . '|', $lang, "User-agent: *\nDisallow:", '%T']);
                $io->note('yrewrite domain "' . $domain . '" created.');
            }
            $addon->setConfig('domains', array_values(array_unique([...KitPerDomain::domains(), $domain])));
        }
        Cache::delete();
        if (class_exists(YRewrite::class)) {
            YRewrite::deleteCache();
        }
        if ([] !== $images) {
            $io->note('Images added to the media pool: ' . implode(', ', $images));
        }
        $io->success('Website in kit "' . BulmaKit::instance()->label() . '" ' . ($main ? 'as the main website' : 'on ' . $domain)
            . ' (' . ($new ? 'created: ' . implode(', ', $new) : ($update ? 'refilled' : 'unchanged')) . ').');

        return self::SUCCESS;
    }

    private static function available(string $type): bool
    {
        $class = BlockModule::classFor('bulma.' . $type);

        return null !== $class && $class::available();
    }

    /**
     * Images of demo/media into the media pool – only missing ones.
     *
     * @return list<string> added files
     */
    private static function media(): array
    {
        $added = [];
        foreach (glob(dirname(__DIR__, 2) . '/demo/media/*.jpg') ?: [] as $file) {
            $name = basename($file);
            if (null !== Media::get($name)) {
                continue;
            }
            $tmp = Path::cache('fluid_kit_bulma/' . $name);
            File::copy($file, $tmp);
            MediaHandler::add(['category_id' => null, 'title' => pathinfo($name, PATHINFO_FILENAME), 'file' => new UploadFile($tmp)], subindexing: false);
            File::delete($tmp);
            Media::clearInstances($name);
            $added[] = $name;
        }

        return $added;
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
