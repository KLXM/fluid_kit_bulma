# Beispiel-Kit „Bulma“ für fluid plus

Ein Kit für [fluid plus](https://github.com/KLXM/fluid_plus) (REDAXO 6) mit dem CSS-Framework [Bulma](https://bulma.io). Es zeigt, dass fluid nicht an ein Framework gebunden ist: dieselben Inhalte und Felder, derselbe Editor, anderes Markup und CSS.

**Kompatibel mit [fluid](https://github.com/KLXM/fluid).** Das ist ein Beispiel mit elf Elementen und keine vollständige Auswahl. Die bringt das Kit NativeCSS in fluid plus mit. Ansehen: https://bulma.fluid.klxm.de

![Startseite der Demo](docs/screenshots/start.jpg)

## Installation

```bash
composer require klxm/fluid_kit_bulma:1.x-dev
php bin/console migrate
```

Danach steht „Bulma“ in den Website-Einstellungen unter „Kit“. Nur für eine Domain (Demo-Website mit eigenem Bereich im Strukturbaum):

```bash
php bin/console fluid-kit-bulma:site --domain=bulma.example.org
```

## Was drin ist

| | |
|---|---|
| Elemente | Einstieg, Text, Text & Bild, Karten, Spalten, Galerie, FAQ, Zitat, Aufruf, Code, Formular |
| Eigenes Element | Meldung (`src/Module/Notice.php`) |
| Seitenrahmen | `template.view.php`: Navigation, Sprachen, Fuß |
| Design | `design.php`: Haupt- und Linkfarbe, Grautöne, hell/dunkel, Schrift, Ecken |
| CSS | `bulma.min.css` 1.0.4 unverändert, dazu `kit.css` |

## Ein eigenes Kit

1. Klasse mit `#[AsFluidKit('meinkit', 'Mein Kit')]`, die `Klxm\Fluid\Kit` erweitert (`src/BulmaKit.php`).
2. `kit.php`: Hintergründe, Textformate, Design, Varianten. Varianten, die das Kit nicht ausgibt, mit `false` weglassen.
3. Elemente. Zwei Wege:
   - **wie ein Modul:** Felder und `output()` in einer Klasse, ohne View-Datei (`src/Module/Notice.php`).
   - **View:** eine Datei `views/{typ}.php` gibt ein Element von fluid plus in deinem Markup aus. `$d` sind die Werte, `$b->edit('feld')` macht die Stelle bearbeitbar. Elemente, die das Kit nicht ausgibt, bietet der Editor nicht an.
4. `template.view.php` für den Seitenrahmen.

## Kit je Domain

```php
Extension::register('FLUID_KIT', static fn (ExtensionPoint $ep): string =>
    'bulma.example.org' === YRewrite::getCurrentDomain()?->getName() ? 'bulma' : $ep->subject);
```

## Lizenz

MIT. Bulma: MIT, Jeremy Thomas.
