<?php

/*
 * Page frame of the kit „Bulma“. KitHead writes the styles of the kit, renderContent() the elements of the page.
 */

use Klxm\Fluid\Address;
use Klxm\Fluid\Editing;
use Klxm\Fluid\KitHead;
use Klxm\Fluid\Legal\Legal;
use Klxm\Fluid\Settings;
use Klxm\FluidKitBulma\BulmaTemplate;
use Klxm\FluidKitBulma\Html;
use Redaxo\Core\Content\Article;
use Redaxo\Core\Content\ArticleContent;
use Redaxo\Core\Language\Language;

use function Redaxo\Core\View\escape;

return static function (ArticleContent $content): void {
    $article = $content->article;
    $main = $content->renderContent();
    // every page has one h1 (WCAG 1.3.1, 2.4.6): without an intro element the page name, visually hidden
    if (!preg_match('~<h1[\s>]~i', $main) && !Editing::active()) {
        $main = '<h1 class="is-sr-only">' . escape($article->name) . '</h1>' . $main;
    }
    $root = BulmaTemplate::root();
    $name = $root->name ?? Settings::name(true);
    $home = Article::get(BulmaTemplate::startId());
    $languages = Address::languages($article);
    $current = static fn (int $id): string => $id === $article->id ? ' aria-current="page"' : '';
    ?><!doctype html>
<html lang="<?= escape(Language::getCurrent()->code) ?>" <?= KitHead::htmlAttributes() ?>>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?= KitHead::render() ?>
</head>
<body>
<a class="bk-skip button is-primary" href="#main"><?= escape(Html::text('skip')) ?></a>
<header>
  <nav class="navbar has-shadow" aria-label="<?= escape(Html::text('navigation')) ?>">
    <div class="container">
      <div class="navbar-brand">
        <a class="navbar-item has-text-weight-bold is-size-5" href="<?= escape($home?->getUrl() ?? '/') ?>"><?= escape($name) ?></a>
        <button type="button" class="navbar-burger" aria-label="<?= escape(Html::text('menu')) ?>" aria-expanded="false" aria-controls="bk-menu"><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span></button>
      </div>
      <div class="navbar-menu" id="bk-menu">
        <div class="navbar-end">
          <?php foreach (BulmaTemplate::menu($root) as $category): $children = BulmaTemplate::menu($category) ?>
          <?php if ([] === $children): ?>
          <a class="navbar-item" href="<?= escape($category->getUrl()) ?>"<?= $current($category->id) ?>><?= escape($category->name) ?></a>
          <?php else: ?>
          <details class="navbar-item has-dropdown bk-dropdown" name="bk-nav">
            <summary class="navbar-link"><?= escape($category->name) ?></summary>
            <div class="navbar-dropdown">
              <a class="navbar-item" href="<?= escape($category->getUrl()) ?>"<?= $current($category->id) ?>><?= escape(Html::text('overview')) ?></a>
              <?php foreach ($children as $child): ?>
              <a class="navbar-item" href="<?= escape($child->getUrl()) ?>"<?= $current($child->id) ?>><?= escape($child->name) ?></a>
              <?php endforeach ?>
            </div>
          </details>
          <?php endif ?>
          <?php endforeach ?>
          <?php if (count($languages) > 1): foreach ($languages as $language): ?>
          <a class="navbar-item" href="<?= escape($language['url']) ?>" hreflang="<?= escape($language['code']) ?>" lang="<?= escape($language['code']) ?>"<?= $language['current'] ? ' aria-current="true"' : '' ?>><?= escape($language['name']) ?></a>
          <?php endforeach; endif ?>
        </div>
      </div>
    </div>
  </nav>
</header>
<main id="main" tabindex="-1">
<?= $main ?>
</main>
<footer class="footer">
  <div class="container">
    <div class="level">
      <p class="level-left">© <?= date('Y') ?> <?= escape($name) ?></p>
      <nav class="level-right" aria-label="<?= escape(Html::text('legal')) ?>">
        <?php foreach (Legal::links() as $link): ?><a class="level-item" href="<?= escape($link['href']) ?>"><?= escape($link['label']) ?></a><?php endforeach ?>
      </nav>
    </div>
  </div>
</footer>
</body>
</html>
<?php };
