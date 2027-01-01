# Changelog

## 1.0.0-beta.6 – 2027-01-01

- Barrierefrei: `kit.php` nennt die Klasse für versteckten Text (`sr_only` = `is-sr-only`), Seiten ohne `h1` bekommen eine versteckte Überschrift mit dem Seitennamen, der Zoom-Link der Galerie heißt „Bild vergrößern“.
- `fluid-kit-bulma:site` ohne `--domain` legt die Beispielseiten als Haupt-Website an (Startseite und Menü auf oberster Ebene, Kit „Bulma“ für die Website) – für frische Installationen nur mit fluid (`install-dev.sh --bulma`).
- Die Bilder der Beispielseiten kommen mit (`demo/media`) und landen beim Anlegen im Medienpool, fehlende werden ergänzt.
- Seiten mit Elementen, deren AddOn fehlt (Formular ohne YForm), werden ausgelassen; ohne yrewrite keine SEO-Felder.

## 1.0.0-beta.5 – 2026-12-23

- An den REDAXO-Core angepasst (#6906, typisierte Extension Points für Start, Ausgabe und Sitzung): `Redaxo\Core\Cache\Cache` statt `Redaxo\Core\Cache`. **Verlangt** REDAXO-Core 6.x ab #6906.

## 1.0.0-beta.4 – 2026-11-30

- **Neu als Einsteiger-Beispiel:** Das Kit braucht nur noch fluid, nicht mehr fluid plus. Es bringt zwölf eigene Elemente mit, jedes eine kurze, kommentierte Klasse mit Feldern und `output()` wie ein Modul, dazu ein eigenes Template.
- **Achtung:** Die Elemente heißen jetzt `bulma.…`, das Template `bulma`. Inhalte der früheren Fassung bitte mit `fluid-kit-bulma:site --domain=… --update` neu anlegen.
- YForm, yrewrite und image_editor sind optional.

## 1.0.0-beta.3 – 2026-11-30

- `fluid-kit-bulma:site` bricht nicht mehr mit einem Datenbankfehler ab (beta.2).
- README mit Bildschirmfoto.

## 1.0.0-beta.2 – 2026-11-30

- `fluid-kit-bulma:site`: die Seiten sind in weiteren Sprachen offline und stehen nicht mehr in der Sitemap der anderen Domain.

## 1.0.0-beta.1 – 2026-11-30

- Erste Fassung: Kit „Bulma“ mit Seitenrahmen, elf Elementen und einem eigenen Element („Meldung“), Design-Leiste mit den Variablen von Bulma, hell und dunkel.
- `fluid-kit-bulma:site` legt eine Demo-Website auf einer eigenen Domain an; das Kit gilt nur dort.
- Selbsttest gibt jedes Element in jeder Variante aus.
- Verlangt fluid ≥ 1.0.0-beta.52 und fluid_plus ≥ 1.0.0-beta.34.
