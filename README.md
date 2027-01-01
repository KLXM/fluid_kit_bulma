# Beispiel-Kit „Bulma“ für fluid

Ein komplettes eigenes Kit für [fluid](https://github.com/KLXM/fluid) (REDAXO 6) mit dem CSS-Framework [Bulma](https://bulma.io). Das Beispiel für Einsteiger: klein, kommentiert, zum Nachbauen. Es braucht **nur fluid**, nicht fluid plus.

Ansehen: https://bulma.fluid.klxm.de · Anleitung in acht Schritten: https://bulma.fluid.klxm.de/eigenes-kit/

![Startseite der Demo](docs/screenshots/start.jpg)

## Wer ein Modul schreiben kann, kann das auch

Ein Element ist ein Modul: Felder und `output()` in einer Klasse. fluid macht es auf der Website bearbeitbar. Eine View-Datei ist möglich, aber nicht nötig.

## Lesen in dieser Reihenfolge

| | Datei | Was sie zeigt |
|---|---|---|
| | `src/BulmaKit.php` | das Kit anmelden, CSS laden |
| 1 | `src/Module/Notice.php` | das kleinste Element |
| 2 | `src/Module/Prose.php` | formatierter Text |
| 3 | `src/Module/Cta.php` | Link und Button |
| 4 | `src/Module/Quote.php` | leere Felder weglassen |
| 5 | `src/Module/MediaText.php` | Bild und Auswahl |
| 6 | `src/Module/Hero.php` | Darstellungen (Varianten) |
| 7 | `src/Module/Faq.php` | Liste mit Einträgen |
| 8 | `src/Module/Cards.php` | Karten im Raster |
| 9 | `src/Module/Gallery.php` | Galerie mit Großansicht |
| 10 | `src/Module/Code.php` | Text sicher ausgeben |
| 11 | `src/Module/Columns.php` | Spalten, fertig aus fluid |
| 12 | `src/Module/Form.php` | Formular mit YForm, Ausgabe als View-Datei |
| | `src/BulmaTemplate.php` | Seitenrahmen und Menü |
| | `kit.php`, `design.php` | Hintergründe, Textformate, Design-Leiste |
| | `assets/css/kit.css` | das wenige, das Bulma fehlt |

## Installation

Am schnellsten mit dem Installer von fluid – frisches REDAXO 6, nur fluid, dieses Kit und die Beispielseiten:

```bash
curl -fsSLO https://raw.githubusercontent.com/KLXM/fluid/main/install-dev.sh
bash install-dev.sh meine-seite --bulma
```

In ein bestehendes Projekt:

```bash
composer require klxm/fluid_kit_bulma:1.x-dev
php bin/console migrate
```

Danach in den Website-Einstellungen das Kit „Bulma“ und für die Seiten das Template „Bulma“ wählen.

Die Beispielseiten samt Bildern anlegen – als Haupt-Website (Startseite und Menü auf oberster Ebene):

```bash
php bin/console fluid-kit-bulma:site
```

Oder als Website auf eigener Domain neben anderen (braucht yrewrite; das Kit gilt dann nur dort):

```bash
php bin/console fluid-kit-bulma:site --domain=bulma.example.org
```

Die Seite „Formular“ entsteht nur mit YForm.

Optional: `yakamara/yrewrite` (mehrere Domains), `yakamara/yform` (Formular), `klxm/image_editor` (Bilder in passenden Größen).

## Herkunft der Bilder

Foto Wohnzimmer: Curtis Adams, [Pexels](https://www.pexels.com/photo/empty-living-room-6835103/) (Pexels-Lizenz);
Filmbild aus der Demo von [NativeCSS](https://github.com/skerbis/nativecss) (MIT); Screenshots © KLXM Crossmedia (MIT).

## Lizenz

MIT. Bulma 1.0.4 liegt unverändert bei: MIT, Jeremy Thomas.
