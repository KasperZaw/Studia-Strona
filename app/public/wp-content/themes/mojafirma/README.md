# Moja Firma: motyw blokowy (L4, MP2)

Samodzielny motyw blokowy (block theme) dla fikcyjnej palarni kawy **Ziarno**. Nie ma motywu nadrzędnego. Paletę, typografię i style globalne przeniosłem z `theme.json` motywu Ziarno z MP1.

## Struktura

```
mojafirma/
├── style.css              nagłówek motywu (wymagany)
├── theme.json             paleta, fonty, rozmiary, style elementów, CSS globalny
├── templates/
│   ├── index.html         szablon awaryjny (wymagany), ostatni w hierarchii
│   ├── front-page.html    strona główna złożona z wzorców
│   ├── single.html        pojedynczy wpis
│   ├── page.html          strona
│   ├── page-no-title.html szablon własny „Strona bez tytułu”
│   ├── archive.html       archiwa (kategorie, tagi, daty, autorzy)
│   └── 404.html           błąd 404 z wyszukiwarką
├── parts/                 header.html, footer.html
├── patterns/              hero-cta.php, uslugi.php, opinie.php
├── styles/                ciemny.json, wysoki-kontrast.json
├── languages/             mojafirma.pot
└── assets/                fonty (Manrope, Literata) i zdjęcia
```

## Hierarchia szablonów: co sprawdziłem

Każdy widok otworzyłem w działającej witrynie 6 grudnia 2026 r. Szablon rozpoznałem po treści i znacznikach, które daje tylko ten szablon.

| Widok | Adres | Użyty szablon | Ścieżka w hierarchii |
| --- | --- | --- | --- |
| Strona główna (strona statyczna „Start”) | `/` | `front-page.html` | **front-page** → page → index |
| Strona | `/o-nas/` | `page.html` | page-o-nas → page-6 → **page** → singular → index |
| Wpis | `/jak-zaparzyc-kawe-w-dripie/` | `single.html` | single-post → **single** → singular → index |
| Kategoria | `/category/poradniki/` | `archive.html` | category-poradniki → category → **archive** → index |
| Nieistniejący adres | `/nie-ma-takiej-strony/` | `404.html` | **404** → index |
| Wyniki wyszukiwania | `/?s=kawa` | `index.html` | search → **index** (brak `search.html`) |

`front-page.html` ma pierwszeństwo przed `home.html` i `index.html`. Treść strony „Start” nie jest wyświetlana, bo szablon składa stronę główną z trzech wzorców.

## Wzorce

| Slug | Plik | Zawartość |
| --- | --- | --- |
| `mojafirma/hero-cta` | `patterns/hero-cta.php` | Nagłówek H1, opis, dwa przyciski, zdjęcie |
| `mojafirma/uslugi` | `patterns/uslugi.php` | Trzy karty usług ze zdjęciami |
| `mojafirma/opinie` | `patterns/opinie.php` | Trzy cytaty klientów na zielonym tle |

Teksty wzorców przechodzą przez `esc_html_e()` / `esc_attr_e()` z domeną `mojafirma`, a adresy przez `esc_url()`.

## Warianty stylu

Oba warianty mają te same slugi kolorów co `theme.json`. Podmieniają tylko wartości, szablonów nie zmieniają. Kontrast policzyłem wzorem WCAG 2.2; minimum dla tekstu to 4,5:1.

| Para | Ciemny | Wysoki kontrast |
| --- | --- | --- |
| Tekst (`contrast`) na tle (`base`) | 15,75:1 | 21,00:1 |
| Link (`accent-1`) na tle | 8,18:1 | 11,71:1 |
| Tekst przycisku (`base`) na `accent-1` | 8,18:1 | 11,71:1 |
| Tekst (`base`) na tle opinii (`accent-3`) | 11,18:1 | 14,69:1 |
| Tekst na tle kart (`accent-2`) | 13,38:1 | 19,15:1 |
| Stopka (`base` na `contrast`) | 15,75:1 | 21,00:1 |
| Tekst dodatkowy (`accent-4`) na tle | 9,20:1 | 12,63:1 |

Wariant włącza się w **Wygląd → Edytor → Style → Przeglądaj style**.

**Wariant stylu a Dodatkowy CSS.** Wariant to plik JSON w motywie, wersjonowany w Git, który podmienia presety (tokeny). Działają z nim edytor i wszystkie bloki. Dodatkowy CSS jest zapisywany w bazie danych, nadpisuje wygląd selektorami i nie trafia do repozytorium.

## Create Block Theme, eksport i Git

- Pliki szablonów i części zapisałem bezpośrednio w motywie. Zmiany z edytora witryny trafiają najpierw do bazy (`wp_template`, `wp_template_part`, `wp_global_styles`). Dopiero „Zapisz zmiany w motywie” we wtyczce Create Block Theme zapisuje je do plików motywu.
- Wersja `0.1.0` w `style.css` odpowiada tagowi Git `v0.1.0`.
- Eksport ZIP: wtyczka Create Block Theme → „Eksportuj ZIP”. Plik `*.zip` jest w `.gitignore`.
