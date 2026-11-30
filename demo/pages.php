<?php

/*
 * Content of the demo website (German). 'redaxo' links: 'slug:elemente' → the page, 'fluid:/kits' → the main website.
 * The same element data as in NativeCSS – only the output differs.
 */

$kit = 'https://github.com/KLXM/fluid_kit_bulma';

return [
    ['slug' => 'start', 'title' => 'Bulma-Kit', 'seo_title' => 'Bulma-Kit: ein Beispiel-Kit für fluid plus', 'description' => 'Beispiel-Kit für fluid plus: dieselben Elemente, ausgegeben mit dem CSS-Framework Bulma.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'split', 'eyebrow' => 'Beispiel-Kit für fluid plus', 'title' => 'Dieselben Elemente, *anderes Framework*',
            'text' => 'Diese Website läuft in derselben REDAXO-Installation wie fluid.klxm.de. Nur das Kit ist ein anderes: Hier kommt alles aus Bulma.',
            'button_label' => 'Elemente ansehen', 'button_link' => 'slug:elemente', 'button2_label' => 'Code auf GitHub', 'button2_link' => $kit,
            'points' => "Elf Elemente, ein eigenes dazu\nBulma 1.0.4, unverändert\nBearbeiten wie gewohnt auf der Website", 'image' => 'pexels-wohnzimmer-nachher.jpg', 'ratio' => '4:3']],
        ['type' => 'cards', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'image', 'eyebrow' => 'So funktioniert es', 'title' => 'Was ein Kit mitbringt',
            'intro' => 'Inhalte und Felder gehören fluid plus. Ein Kit bestimmt nur, wie sie aussehen.', 'size' => 'm', 'items' => [
                ['title' => 'Ausgabe', 'text' => 'Wie bei Modulen direkt in der Klasse oder in einer View-Datei, ganz wie du willst.', 'link' => 'slug:elemente', 'link_label' => 'Alle Elemente'],
                ['title' => 'Seitenrahmen', 'text' => 'Kopf, Menü und Fuß in einer Datei. Das Menü liefert fluid plus als Array.', 'link' => 'slug:eigenes-kit', 'link_label' => 'Eigenes Kit'],
                ['title' => 'Design', 'text' => 'Farben, Schrift und Ecken stellt die Design-Leiste ein, hier sind es die Variablen von Bulma.', 'link' => 'slug:eigenes-kit', 'link_label' => 'Design-Werte'],
            ]]],
        ['type' => 'media_text', 'data' => ['variant' => 'auto', 'eyebrow' => 'Bearbeiten', 'title' => 'Der Editor bleibt gleich', 'text' => '<p>Texte direkt auf der Seite, Elemente per Drag-and-drop, Felder in der Seitenleiste: Das alles hängt nicht am Kit. Wer fluid kennt, arbeitet hier sofort.</p>',
            'image' => 'fluid-module-leiste2.jpg', 'ratio' => '3:2']],
        ['type' => 'media_text', 'data' => ['variant' => 'auto', 'eyebrow' => 'Zwei Websites', 'title' => 'Ein REDAXO, zwei Domains', 'text' => '<p>yrewrite ordnet der Domain einen Bereich im Strukturbaum zu. Ein kleiner Extension Point wählt das Kit je Domain.</p>',
            'list' => "Eigene Startseite und eigenes Menü\nGemeinsamer Medienpool\nGemeinsame Benutzer und Rechte", 'button_label' => 'So geht das', 'button_link' => 'slug:eigenes-kit', 'image' => 'fluid-yrewrite-seite.jpg', 'ratio' => '3:2']],
        ['type' => 'cta', 'data' => ['variant' => 'band', 'title' => 'Zum Vergleich: das Kit NativeCSS', 'text' => 'fluid.klxm.de zeigt das mitgelieferte Kit mit allen Elementen.', 'button_label' => 'Zu fluid', 'button_link' => 'https://fluid.klxm.de/']],
    ]],
    ['slug' => 'elemente', 'title' => 'Elemente', 'menu' => true, 'description' => 'Die elf Elemente des Bulma-Kits mit ihren Varianten.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'compact', 'title' => 'Elf Elemente', 'text' => 'Dazu ein eigenes nur für dieses Kit. Alle Inhalte sind auf der Website bearbeitbar.']],
        ['type' => 'richtext', 'data' => ['variant' => 'standard', 'title' => 'Text', 'text' => '<p class="is-size-4">Fließtext steht in <code>.content</code> von Bulma, die Absatzformate sind Helferklassen des Frameworks.</p><p>Links, <strong>Hervorhebungen</strong> und Listen kommen ohne eigenes CSS aus:</p><ul><li>Größen wie <code>is-size-4</code></li><li>Farben wie <code>has-text-primary-on-scheme</code></li><li>Buttons wie <code>button is-primary</code></li></ul><p class="notification">Dieser Hinweis ist ein Absatz mit dem Format „Hinweis“.</p>']],
        ['type' => 'layout', 'tunes' => ['background' => 'muted'], 'data' => ['preset' => '1-1-1', 'gap' => 'normal'], 'children' => [
            [1, ['type' => 'richtext', 'data' => ['title' => 'Spalten', 'text' => '<p>Das Element „Layout“ stellt andere Elemente nebeneinander.</p>']]],
            [2, ['type' => 'richtext', 'tunes' => ['background' => 'tint'], 'data' => ['title' => 'Hintergrund', 'text' => '<p>Jede Spalte kann ihren eigenen Hintergrund haben.</p>']]],
            [3, ['type' => 'richtext', 'tunes' => ['background' => 'dark'], 'data' => ['title' => 'Dunkel', 'text' => '<p>Auf dunklen Flächen wechselt die Textfarbe mit.</p>']]],
        ]],
        ['type' => 'media_text', 'data' => ['variant' => 'left', 'title' => 'Text & Bild', 'text' => '<p>Nebeneinander mit <code>.columns</code>, auf dem Telefon untereinander.</p>', 'image' => 'ncss-film-poster.jpg', 'ratio' => '16:9']],
        ['type' => 'cards', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'horizontal', 'title' => 'Karten', 'intro' => 'Hier in der Variante „Querformat“.', 'items' => [
            ['title' => 'Ganze Karte klickbar', 'text' => 'Der Titel trägt den Link, die Fläche gehört dazu.', 'image' => 'fluid-kern.jpg', 'link' => 'slug:start'],
            ['title' => 'Hervorgehoben', 'text' => 'Mit Rahmen und Marke.', 'image' => 'fluid-pakete.jpg', 'featured' => true, 'badge' => 'Neu'],
        ]]],
        ['type' => 'gallery', 'data' => ['variant' => 'grid', 'title' => 'Galerie', 'columns' => '3', 'ratio' => '4:3', 'captions' => true, 'lightbox' => true, 'images' => [
            ['image' => 'pexels-wohnzimmer-vorher.jpg', 'caption' => 'Vorher'], ['image' => 'pexels-wohnzimmer-nachher.jpg', 'caption' => 'Nachher'], ['image' => 'ncss-film-poster.jpg', 'caption' => 'Vier Stimmungen'],
        ]]],
        ['type' => 'quote', 'tunes' => ['background' => 'tint'], 'data' => ['variant' => 'single', 'items' => [['text' => 'Ein Kit ist eine Handvoll PHP-Dateien.', 'name' => 'Aus der Anleitung', 'role' => 'Beispieltext']]]],
        ['type' => 'faq', 'data' => ['variant' => 'split', 'title' => 'Fragen & Antworten', 'intro' => 'Bulma hat kein Akkordeon. Das Kit nutzt <details> im Aussehen einer Karte.', 'items' => [
            ['q' => 'Warum nur elf Elemente?', 'a' => '<p>Es ist ein Beispiel. Das Kit NativeCSS bringt die vollständige Auswahl mit.</p>'],
            ['q' => 'Was passiert mit Elementen, die das Kit nicht ausgibt?', 'a' => '<p>Der Editor bietet sie hier nicht an. Vorhandene Inhalte bleiben gespeichert und erscheinen wieder, sobald ein Kit sie ausgibt.</p>'],
            ['q' => 'Geht das auch mit Tailwind oder Bootstrap?', 'a' => '<p>Ja. Das Kit braucht kein Eltern-Kit und bringt sein CSS selbst mit.</p>'],
        ]]],
        ['module' => 'fluid_kit_bulma.notice', 'data' => ['title' => 'Ein eigenes Element des Kits', 'text' => 'Die „Meldung“ ist eine Klasse mit Feldern und Ausgabe wie ein normales Modul, ohne View-Datei. Es gibt sie nur in diesem Kit.', 'kind' => 'info']],
        ['type' => 'cta', 'tunes' => ['background' => 'muted'], 'data' => ['variant' => 'box', 'title' => 'Aufruf', 'text' => 'Als Kasten oder als farbiges Band.', 'button_label' => 'Eigenes Kit bauen', 'button_link' => 'slug:eigenes-kit', 'button2_label' => 'Formular', 'button2_link' => 'slug:formular']],
    ]],
    ['slug' => 'formular', 'title' => 'Formular', 'menu' => true, 'parent' => 'elemente', 'description' => 'YForm mit den Formularklassen von Bulma.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'compact', 'title' => 'Formular', 'text' => 'YForm prüft und speichert, Bulma gibt das Aussehen vor.']],
        ['type' => 'form', 'data' => ['variant' => 'split', 'title' => 'Ausprobieren', 'intro' => 'Ein Beispielformular, auf der Website zusammengestellt. Bitte keine echten Daten eingeben.', 'form' => '', 'mode' => 'save', 'submit' => 'Absenden',
            'form_name' => 'Bulma-Beispiel', 'success' => 'Danke, das Formular funktioniert.', 'fields' => [
                ['type' => 'text', 'label' => 'Name', 'required' => true, 'name' => 'name'], ['type' => 'email', 'label' => 'E-Mail'],
                ['type' => 'select', 'label' => 'Thema', 'options' => "Kit\nEditor\nyrewrite"], ['type' => 'textarea', 'label' => 'Nachricht'],
            ]]],
    ]],
    ['slug' => 'eigenes-kit', 'title' => 'Eigenes Kit', 'menu' => true, 'description' => 'So entsteht ein Kit für fluid plus mit dem eigenen CSS-Framework.', 'blocks' => [
        ['type' => 'hero', 'data' => ['variant' => 'compact', 'title' => 'Ein eigenes Kit', 'text' => 'Eine Klasse, deine Ausgabe, das CSS deines Frameworks.']],
        ['type' => 'code', 'data' => ['title' => 'Anmelden', 'intro' => 'Eine Klasse mit Attribut, in einem Paket oder im Projekt. Ohne Eltern-Kit steht das Kit für sich; mit parent: \'native\' erbt es alles von NativeCSS.', 'items' => [
            ['file' => 'src/MeinKit.php', 'lang' => 'php', 'code' => <<<'PHP'
                #[AsFluidKit('meinkit', 'Mein Kit')]
                final class MeinKit extends Kit {}
                PHP],
        ]]],
        ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['title' => 'Eigene Elemente', 'intro' => 'Ein eigenes Element ist ein Modul: Felder und Ausgabe stehen in einer Klasse. Eine View-Datei geht auch, ist aber nicht nötig.', 'items' => [
            ['file' => 'src/Module/Hinweis.php', 'lang' => 'php', 'code' => <<<'PHP'
                #[AsModule('meinkit.hinweis', 'Hinweis')]
                #[AsFluidBlock(icon: 'info')]
                final class Hinweis extends BlockModule
                {
                    #[Text('Titel')]
                    public string $title = '';

                    public static function kit(): Kit
                    {
                        return Kit::active();
                    }

                    public function output(): string
                    {
                        return '<p class="notification"' . $this->edit('title') . '>' . escape($this->title) . '</p>';
                    }
                }
                PHP],
        ]]],
        ['type' => 'code', 'data' => ['title' => 'Vorhandene Elemente', 'intro' => 'Die Elemente von fluid plus behalten ihre Felder. Das Kit gibt sie nur anders aus, mit einer Datei je Element.', 'items' => [
            ['file' => 'views/cta.php', 'lang' => 'php', 'code' => <<<'PHP'
                <div class="container">
                  <h2 class="title is-3"<?= $b->edit('title') ?>><?= e($d['title']) ?></h2>
                  <?= bulma_buttons($b) ?>
                </div>
                PHP],
        ], 'note' => 'edit() macht die Stelle auf der Website bearbeitbar.']],
        ['type' => 'code', 'tunes' => ['background' => 'muted'], 'data' => ['title' => 'Design-Werte', 'intro' => 'Die Design-Leiste schreibt CSS-Variablen. Dieses Kit nimmt direkt die Variablen von Bulma.', 'items' => [
            ['file' => 'design.php', 'lang' => 'php', 'code' => <<<'PHP'
                ['name' => 'primary_h', 'label' => 'Farbton', 'type' => 'range',
                 'var' => '--bulma-primary-h', 'min' => 0, 'max' => 360, 'default' => 171, 'unit' => 'deg'],
                PHP],
        ]]],
        ['type' => 'code', 'data' => ['title' => 'Kit je Domain', 'intro' => 'Der Extension Point FLUID_KIT wählt das Kit. So laufen mehrere Websites mit verschiedenen Kits in einer Installation.', 'items' => [
            ['file' => 'src/ProjectAddon.php', 'lang' => 'php', 'code' => <<<'PHP'
                Extension::register('FLUID_KIT', static fn (ExtensionPoint $ep): string =>
                    'bulma.example.org' === YRewrite::getCurrentDomain()?->getName() ? 'bulma' : $ep->subject);
                PHP],
        ]]],
        ['type' => 'cta', 'data' => ['variant' => 'band', 'title' => 'Alles im Quelltext', 'text' => 'Das Kit ist klein genug, um es an einem Nachmittag zu lesen.', 'button_label' => 'Code auf GitHub', 'button_link' => $kit]],
    ]],
];
