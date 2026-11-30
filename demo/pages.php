<?php

/*
 * Content of the demo website (German): 'type' is the element (src/Module), 'data' its fields, 'tunes' the section.
 * Links: 'slug:elemente' = the page with this slug.
 */

$github = 'https://github.com/KLXM/fluid_kit_bulma';

return [
    ['slug' => 'start', 'title' => 'Bulma-Kit', 'seo_title' => 'Bulma-Kit: das Einsteiger-Beispiel für fluid', 'description' => 'Ein eigenes Kit für fluid mit dem CSS-Framework Bulma: klein, kommentiert, zum Nachbauen.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'split', 'title' => 'Dein Framework, *dein Kit*', 'text' => 'Ein komplettes Kit für fluid mit Bulma. Klein genug, um es in Ruhe zu lesen und selbst nachzubauen.',
            'button_label' => 'So geht es', 'button_link' => 'slug:eigenes-kit', 'button2_label' => 'Code auf GitHub', 'button2_link' => $github, 'image' => 'pexels-wohnzimmer-nachher.jpg']],
        ['type' => 'cards', 'tunes' => ['background' => 'muted'], 'data' => ['title' => 'Du kannst das schon', 'intro' => 'Wer ein REDAXO-Modul schreibt, schreibt auch ein Element. fluid macht es auf der Website bearbeitbar.', 'items' => [
            ['title' => 'Elemente sind Module', 'text' => 'Felder und Ausgabe stehen in einer Klasse. Mehr braucht es nicht.', 'link' => 'slug:elemente'],
            ['title' => 'Ein normales Template', 'text' => 'Kopf, Menü und Fuß sind dein HTML, das Menü eine einfache Schleife über die Kategorien.', 'link' => 'slug:eigenes-kit'],
            ['title' => 'Nur fluid nötig', 'text' => 'Core und fluid reichen. YForm, yrewrite und der Bild-Editor sind möglich, aber kein Muss.', 'link' => 'slug:eigenes-kit'],
        ]]],
        ['type' => 'media_text', 'data' => ['title' => 'Bearbeiten auf der Website', 'text' => '<p>Texte direkt auf der Seite, Elemente per Drag-and-drop, Felder in der Seitenleiste. Das bringt fluid für jedes Kit mit.</p>', 'image' => 'fluid-module-leiste2.jpg', 'side' => 'right']],
        ['type' => 'media_text', 'data' => ['title' => 'Ein REDAXO, zwei Websites', 'text' => '<p>Diese Website läuft in derselben Installation wie fluid.klxm.de. yrewrite gibt ihr eine Domain, ein kleiner Extension Point das Kit.</p>', 'image' => 'fluid-yrewrite-seite.jpg', 'side' => 'left', 'button_label' => 'Kit je Domain', 'button_link' => 'slug:eigenes-kit']],
        ['type' => 'cta', 'data' => ['title' => 'Lust auf ein eigenes?', 'text' => 'In acht Schritten vom leeren Ordner zum Kit.', 'button_label' => 'Eigenes Kit bauen', 'button_link' => 'slug:eigenes-kit']],
    ]],
    ['slug' => 'elemente', 'title' => 'Elemente', 'menu' => true, 'description' => 'Alle Elemente des Bulma-Kits, vom einfachsten zum größten.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'compact', 'title' => 'Alle Elemente', 'text' => 'In der Reihenfolge, in der es sich lohnt, sie zu lesen.']],
        ['type' => 'notice', 'data' => ['title' => 'Meldung', 'text' => 'Das einfachste Element: drei Felder, eine Ausgabe.', 'kind' => 'info']],
        ['type' => 'prose', 'data' => ['title' => 'Text', 'intro' => 'Formatierter Text mit den Klassen von Bulma.', 'text' => '<p class="is-size-4">Absatzformate, Farben und Buttons im Texteditor legt das Kit fest.</p><p>Links, <strong>Hervorhebungen</strong> und Listen:</p><ul><li>Größen wie <code>is-size-4</code></li><li>Farben wie <code>has-text-primary-on-scheme</code></li></ul><p class="notification">Ein Absatz im Format „Hinweis“.</p>']],
        ['type' => 'quote', 'tunes' => ['background' => 'tint'], 'data' => ['text' => 'Ein Kit ist eine Handvoll PHP-Dateien.', 'name' => 'Aus der Anleitung', 'role' => 'Beispieltext']],
        ['type' => 'media_text', 'data' => ['title' => 'Text & Bild', 'text' => '<p>Nebeneinander, auf dem Telefon untereinander.</p>', 'image' => 'ncss-film-poster.jpg', 'side' => 'left']],
        ['type' => 'faq', 'tunes' => ['background' => 'muted'], 'data' => ['title' => 'Fragen & Antworten', 'intro' => 'Eine Liste: jeder Eintrag ist eine kleine Klasse mit eigenen Feldern.', 'items' => [
            ['q' => 'Brauche ich fluid plus?', 'a' => '<p>Nein. fluid genügt.</p>'],
            ['q' => 'Brauche ich View-Dateien?', 'a' => '<p>Nein. Die Ausgabe steht in der Klasse. Bei längerem HTML kannst du sie in eine Datei auslagern, das Formular zeigt es.</p>'],
            ['q' => 'Geht das auch mit Tailwind oder Bootstrap?', 'a' => '<p>Ja. Das Kit lädt sein eigenes CSS, fluid schreibt keines vor.</p>'],
        ]]],
        ['type' => 'cards', 'data' => ['title' => 'Karten', 'intro' => 'Die ganze Karte ist klickbar, der Link steckt im Titel.', 'items' => [
            ['title' => 'Mit Bild', 'text' => 'Bild, Titel, Text und Link.', 'image' => 'fluid-kern.jpg', 'link' => 'slug:start'],
            ['title' => 'Und noch eine', 'text' => 'Das Raster füllt sich von selbst.', 'image' => 'fluid-pakete.jpg', 'link' => 'slug:eigenes-kit'],
            ['title' => 'Ohne Link', 'text' => 'Dann ist sie nur eine Karte.', 'image' => 'ncss-film-poster.jpg'],
        ]]],
        ['type' => 'gallery', 'tunes' => ['background' => 'muted'], 'data' => ['title' => 'Galerie', 'intro' => 'Ein Klick zeigt das Bild groß.', 'items' => [
            ['image' => 'pexels-wohnzimmer-vorher.jpg', 'caption' => 'Vorher'], ['image' => 'pexels-wohnzimmer-nachher.jpg', 'caption' => 'Nachher'], ['image' => 'ncss-film-poster.jpg', 'caption' => 'Vier Stimmungen'],
        ]]],
        ['type' => 'layout', 'data' => ['preset' => '1-1-1', 'gap' => 'normal'], 'children' => [
            [1, ['type' => 'prose', 'data' => ['title' => 'Spalten', 'text' => '<p>Stellt andere Elemente nebeneinander.</p>']]],
            [2, ['type' => 'prose', 'tunes' => ['background' => 'tint'], 'data' => ['title' => 'Hell', 'text' => '<p>Jede Spalte kann ihren eigenen Hintergrund haben.</p>']]],
            [3, ['type' => 'prose', 'tunes' => ['background' => 'dark'], 'data' => ['title' => 'Dunkel', 'text' => '<p>Auf dunklen Flächen wechselt die Textfarbe mit.</p>']]],
        ]],
        ['type' => 'cta', 'data' => ['title' => 'Aufruf', 'text' => 'Ein farbiges Band mit Button.', 'button_label' => 'Eigenes Kit bauen', 'button_link' => 'slug:eigenes-kit']],
    ]],
    ['slug' => 'formular', 'title' => 'Formular', 'menu' => true, 'parent' => 'elemente', 'description' => 'YForm mit den Formularklassen von Bulma.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'compact', 'title' => 'Formular', 'text' => 'YForm prüft und speichert, Bulma gibt das Aussehen vor.']],
        ['type' => 'form', 'data' => ['title' => 'Ausprobieren', 'intro' => 'Ein Beispielformular, auf der Website zusammengestellt. Bitte keine echten Daten eingeben.', 'submit' => 'Absenden', 'success' => 'Danke, das Formular funktioniert.', 'fields' => [
            ['type' => 'text', 'label' => 'Name', 'required' => true], ['type' => 'email', 'label' => 'E-Mail'], ['type' => 'select', 'label' => 'Thema', 'options' => "Kit\nEditor\nyrewrite"], ['type' => 'textarea', 'label' => 'Nachricht'],
        ]]],
    ]],
    ['slug' => 'eigenes-kit', 'title' => 'Eigenes Kit', 'menu' => true, 'description' => 'In acht Schritten zum eigenen Kit für fluid, für Einsteiger.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'compact', 'title' => 'In acht Schritten zum eigenen Kit', 'text' => 'Für alle, die schon einmal ein REDAXO-Modul geschrieben haben.']],
        ['type' => 'code', 'data' => ['title' => '1. Installieren', 'intro' => 'REDAXO 6 und fluid, mehr nicht.', 'file' => 'Terminal', 'code' => <<<'TXT'
            composer require klxm/fluid
            php bin/console migrate
            TXT]],
        ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['title' => '2. Kit anmelden', 'intro' => 'Eine Klasse mit Attribut. head() sagt, welches CSS geladen wird. Danach steht das Kit in den Website-Einstellungen zur Auswahl.', 'file' => 'src/Kit/MeinKit.php', 'code' => <<<'PHP'
            #[AsFluidKit('meinkit', 'Mein Kit')]
            final class MeinKit extends Kit
            {
                public function head(Article $article): string
                {
                    return self::titleTags($article)
                        . self::stylesheets([$this->assetUrl('css/bulma.min.css')])
                        . $this->design()->head();
                }
            }
            PHP]],
        ['type' => 'code', 'data' => ['title' => '3. Das erste Element', 'intro' => 'Ein Modul wie immer: Felder und Ausgabe. edit() macht den Text auf der Website bearbeitbar.', 'file' => 'src/Module/Hinweis.php', 'code' => <<<'PHP'
            #[AsModule('meinkit.hinweis', 'Hinweis')]
            #[AsFluidBlock(icon: 'info')]
            final class Hinweis extends BlockModule
            {
                #[Text('Titel')]
                public string $title = '';

                public static function kit(): Kit
                {
                    return MeinKit::instance();
                }

                public function output(): string
                {
                    return '<p class="notification"' . $this->edit('title') . '>' . escape($this->title) . '</p>';
                }
            }
            PHP]],
        ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['title' => '4. Template', 'intro' => 'Dein HTML. KitHead lädt die Styles des Kits, das Menü ist eine Schleife.', 'file' => 'src/Template/DefaultTemplate.view.php', 'code' => <<<'PHP'
            <head>
              <?= KitHead::render() ?>
            </head>
            <body>
              <nav class="navbar">
                <?php foreach (Category::getRootCategories(true) as $category): ?>
                  <a class="navbar-item" href="<?= escape($category->getUrl()) ?>"><?= escape($category->name) ?></a>
                <?php endforeach ?>
              </nav>
              <main><?= $content->renderContent() ?></main>
            </body>
            PHP]],
        ['type' => 'code', 'data' => ['title' => '5. Formatierter Text', 'intro' => 'Das Feld RichText und der Modus „rich“ geben der Redaktion die Formatleiste.', 'file' => 'src/Module/Text.php', 'code' => <<<'PHP'
            #[RichText('Text')]
            public string $text = '';

            // in output()
            '<div class="content"' . $this->edit('text', 'rich') . '>' . Html::rich($this->text) . '</div>'
            PHP]],
        ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['title' => '6. Listen', 'intro' => 'Eine Sammlung von Einträgen, jeder eine kleine Klasse mit eigenen Feldern.', 'file' => 'src/Module/Faq.php', 'code' => <<<'PHP'
            #[Collection('Fragen', item: Question::class)]
            public array $items = [];

            // in output()
            foreach ($this->items as $i => $item) {
                $html .= '<h3' . $this->edit("items.$i.q") . '>' . escape($item->q) . '</h3>';
            }
            PHP]],
        ['type' => 'code', 'data' => ['title' => '7. Farben für die Redaktion', 'intro' => 'Die Design-Leiste schreibt CSS-Variablen, hier direkt die von Bulma.', 'file' => 'design.php', 'code' => <<<'PHP'
            ['name' => 'primary_h', 'label' => 'Farbton', 'type' => 'range',
             'var' => '--bulma-primary-h', 'min' => 0, 'max' => 360, 'default' => 171, 'unit' => 'deg'],
            PHP]],
        ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['title' => '8. Kit je Domain', 'intro' => 'Nur wenn du mehrere Websites in einer Installation hast (mit yrewrite).', 'file' => 'src/Project.php', 'code' => <<<'PHP'
            Extension::register('FLUID_KIT', static fn (ExtensionPoint $ep): string =>
                'bulma.example.org' === YRewrite::getCurrentDomain()?->getName() ? 'meinkit' : $ep->subject);
            PHP]],
        ['type' => 'cta', 'data' => ['title' => 'Alles im Quelltext', 'text' => 'Die Klassen sind nummeriert, fang bei 1 an.', 'button_label' => 'Code auf GitHub', 'button_link' => $github]],
    ]],
];
