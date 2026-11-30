<?php

/*
 * Page frame of the kit „Bulma“: .navbar (dropdowns are <details>, so they work without script and with the keyboard),
 * content, .footer. Menu, languages and legal pages come from fluid plus.
 */

use Klxm\Fluid\Address;
use Klxm\Fluid\Kit;
use Klxm\Fluid\KitHead;
use Klxm\Fluid\Settings;
use Klxm\FluidPlus\Kit\Native\FluidTemplate;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Content\ArticleContent;
use Redaxo\Core\Content\Category;
use Redaxo\Core\Language\Language;
use Yakamara\YRewrite\YRewrite;

return static function (ArticleContent $content): void {
    $kit = Kit::active();
    $main = $content->renderContent();
    $article = $content->article;
    $domain = YRewrite::getCurrentDomain();
    $homeId = $domain?->getStartId() ?: Article::getSiteStartArticleId();
    $home = Article::get($homeId)?->getUrl() ?? '/';
    // website below a mount point: its name is that of the category, otherwise that of the settings
    $name = ($domain && $domain->getMountId() > 0 ? Category::get($domain->getMountId())?->name : null) ?? Settings::name(true);
    $menu = FluidTemplate::menu();
    $langs = Address::languages($article);
    $legal = fluid_legal_links();
    $item = static function (array $m): string {
        $cur = $m['current'] ? ' aria-current="page"' : '';
        if (!$m['children']) {
            return '<a class="navbar-item' . ($m['active'] ? ' bk-active' : '') . '" href="' . e($m['href']) . '"' . fluid_nav_target($m) . $cur . '>' . e($m['label']) . '</a>';
        }
        $h = '<details class="navbar-item has-dropdown bk-dropdown" name="bk-nav"><summary class="navbar-link">' . e($m['label']) . '</summary><div class="navbar-dropdown">'
            . '<a class="navbar-item" href="' . e($m['href']) . '"' . $cur . '>' . e(lt('Übersicht: {name}', ['name' => $m['label']])) . '</a>';
        foreach ($m['children'] as $c) {
            $h .= '<a class="navbar-item" href="' . e($c['href']) . '"' . fluid_nav_target($c) . ($c['current'] ? ' aria-current="page"' : '') . '>' . e($c['label']) . '</a>';
        }

        return $h . '</div></details>';
    };
?><!doctype html>
<html lang="<?= e(Language::getCurrent()->code) ?>" <?= KitHead::htmlAttributes() ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= KitHead::render() ?>
</head>
<body>
<a class="bk-skip button is-primary" href="#main"><?= e(lt('Zum Inhalt springen')) ?></a>
<header>
  <nav class="navbar has-shadow" aria-label="<?= e(lt('Hauptnavigation')) ?>">
    <div class="container">
      <div class="navbar-brand">
        <a class="navbar-item has-text-weight-bold is-size-5" href="<?= e($home) ?>"<?= $article->id === $homeId ? ' aria-current="page"' : '' ?>><?= e($name) ?></a>
        <?php if ($menu): ?><button type="button" class="navbar-burger" aria-label="<?= e(lt('Menü')) ?>" aria-expanded="false" aria-controls="bk-menu"><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span></button><?php endif ?>
      </div>
      <?php if ($menu || count($langs) > 1): ?>
      <div class="navbar-menu" id="bk-menu">
        <div class="navbar-end" data-fluid-nav="main">
          <?= implode('', array_map($item, $menu)) ?>
          <?php if (count($langs) > 1): foreach ($langs as $l): ?><a class="navbar-item" href="<?= e($l['url']) ?>" hreflang="<?= e($l['code']) ?>" lang="<?= e($l['code']) ?>" title="<?= e($l['name']) ?>"<?= $l['current'] ? ' aria-current="true"' : '' ?>><?= e(strtoupper($l['code'])) ?></a><?php endforeach; endif ?>
        </div>
      </div>
      <?php endif ?>
    </div>
  </nav>
</header>
<main id="main" tabindex="-1">
<?= $main ?>
</main>
<footer class="footer">
  <div class="container">
    <div class="level">
      <div class="level-left"><p class="level-item">© <?= date('Y') ?> <?= e($name) ?></p></div>
      <?php if ($legal): ?><nav class="level-right" aria-label="<?= e(lt('Rechtliches')) ?>"><?php foreach ($legal as $l): ?><a class="level-item" href="<?= e($l['href']) ?>"><?= e($l['label']) ?></a><?php endforeach ?></nav><?php endif ?>
    </div>
  </div>
</footer>
</body>
</html>
<?php };
