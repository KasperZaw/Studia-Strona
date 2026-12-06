# MF Child: motyw potomny Twenty Twenty-One (L5, MP2)

Motyw potomny klasycznego motywu **Twenty Twenty-One** w identyfikacji palarni kawy **Ziarno** z MP1. Rodzic nie jest edytowany. Wszystkie zmiany są w katalogu `mf-child`, więc aktualizacja Twenty Twenty-One ich nie nadpisze.

## Dlaczego motyw potomny

- Twenty Twenty-One jest motywem klasycznym (szablony PHP). Na nim widać hierarchię szablonów PHP (`page-{slug}.php`) i hooki, których dotyczy L5.
- Motyw potomny nadpisuje tylko potrzebne pliki: arkusz, jeden szablon strony i jedną część nagłówka. Pozostałe pliki pochodzą z rodzica.
- Wzorce strony głównej mają te same slugi co w motywie Ziarno (`ziarno/hero` itd.), więc strona „Start” wyświetla się w obu motywach bez zmian w treści.

## Struktura

```
mf-child/
├── style.css                          nagłówek (Template: twentytwentyone), zmienne, kolory, fonty
├── functions.php                      enqueue, hooki, style bloków, rejestracja bloku
├── theme.json                         tylko paleta i rozmiary fontów, aby działały klasy has-*-color we wzorcach
├── page-o-nas.php                     szablon tylko dla strony o slugu „o-nas”
├── template-parts/header/
│   └── site-branding.php              nadpisana część rodzica: tytuł witryny jako <p> zamiast <h1>
├── blocks/info-firmy/                 blok dynamiczny: block.json, index.js, index.asset.php, render.php
├── patterns/                          wzorce strony głównej (slugi ziarno/*)
├── languages/mf-child.pot             szablon tłumaczeń
└── assets/                            fonty, zdjęcia, ikony
```

## Hierarchia szablonów

Dla strony „O nas” WordPress szuka plików w kolejności: `page-o-nas.php` → `page-6.php` → `page.php` → `singular.php` → `index.php`. Najpierw sprawdza motyw potomny, potem rodzica. `page-o-nas.php` istnieje w potomku, więc wygrywa. Pozostałe strony (np. „Oferta”) korzystają z `page.php` rodzica.

Na stronie „O nas” widać plakietkę „Szablon: page-o-nas.php (motyw potomny)” i klasę `mf-o-nas` na `<article>`. Na stronie „Oferta” ich nie ma. Twenty Twenty-One otwiera `<main>` w `header.php`, dlatego szablon wypisuje tylko `<article>`.

## Hooki

| Hook | Typ | Funkcja | Działanie |
| --- | --- | --- | --- |
| `wp_enqueue_scripts` | akcja | `mf_child_enqueue_styles` | Ładuje `style.css` potomka z zależnością od `twenty-twenty-one-style`, czyli po arkuszu rodzica |
| `after_setup_theme` | akcja | `mf_child_setup` | `load_child_theme_textdomain( 'mf-child', … )` i `add_editor_style()` |
| `excerpt_length` | filtr | `mf_excerpt_length` | Zajawki mają 25 słów zamiast 55 |
| `the_content` | filtr | `mf_add_note` | Pod treścią pojedynczego wpisu dodaje notkę z linkiem do kontaktu; zawsze zwraca `$content` |
| `init` | akcja | `mf_register_block_styles` | Rejestruje style bloków „Z cieniem” i „Karta” |
| `init` | akcja | `mf_register_blocks` | Rejestruje blok `mf-child/info-firmy` z `block.json` |
| `init` | akcja | `mf_register_pattern_category` | Kategoria wzorców „Ziarno” |

Wszystkie funkcje mają prefiks `mf_`, a teksty interfejsu przechodzą przez `__()` / `esc_html__()` / `esc_html_e()` z domeną `mf-child`.

## Style bloków

| Blok | Styl (`is-style-…`) | Wygląd |
| --- | --- | --- |
| `core/button` | `mf-cien` – „Z cieniem” | Rdzawe tło `#8A4520`, kremowy tekst, twardy cień w kolorze espresso |
| `core/group` | `mf-karta` – „Karta” | Tło latte, rdzawa ramka 2 px, zaokrąglenie 16 px, wewnętrzny odstęp |

Reguła przycisku w Twenty Twenty-One ma specyficzność 0,6,0. Selektor stylu „Z cieniem” ma dodatkową klasę `.wp-element-button` (0,7,0), więc wygrywa bez `!important`.

Kontrast obliczony wzorem WCAG 2.2:
- kremowy tekst na rdzawym przycisku: **6,66:1**,
- tekst espresso na tle karty: **13,36:1**,
- rdzawy link na tle karty: **5,77:1**.

Wszystkie pary przekraczają minimum 4,5:1.

## Blok dynamiczny „Informacja o firmie”

`mf-child/info-firmy` nie ma kroku budowania. `index.js` korzysta z globalnych `wp.*`, a `index.asset.php` podaje zależności, aby skrypt załadował się po bibliotekach edytora. W panelu bocznym jest przełącznik „Pokaż telefon” (atrybut `pokazTelefon`).

Blok jest **dynamiczny**: `save()` zwraca `null`, a HTML generuje `render.php` przy każdym wyświetleniu. Nazwa firmy pochodzi z `get_bloginfo( 'name' )`, a telefon z `get_theme_mod( 'mf_telefon' )`, z wartością domyślną. Zmiana nazwy witryny lub numeru od razu aktualizuje każde wystąpienie bloku. Blok statyczny zapisałby HTML w treści i każdą kopię trzeba by poprawiać ręcznie. Wartości wychodzą przez `esc_html()` i `esc_url()`.

Blok jest na stronie „O nas” (szablon `page-o-nas.php`, sekcja „Dane firmy”) i w stopce jako widżet w obszarze „Stopka”.

**Kiedy styl, wzorzec, a kiedy blok dynamiczny?**
- Styl bloku zmienia tylko wygląd istniejącego bloku.
- Wzorzec wstawia gotowy zestaw bloków, który potem można edytować.
- Blok dynamiczny jest potrzebny, gdy treść ma pochodzić z danych w chwili wyświetlenia.

## Dostępność

- Na stronie głównej Twenty Twenty-One wypisuje tytuł witryny jako `<h1>`, a sekcja hero ma własny `<h1>`. Nadpisany `template-parts/header/site-branding.php` zamienia tytuł witryny na `<p>`, więc strona ma jeden nagłówek H1.
- Paleta i kontrasty są takie same jak w MP1 (tekst espresso na kremie 15,44:1, rdzawy link na kremie 6,66:1).
- Link „Przejdź do treści”, obrys fokusu i menu mobilne zapewnia rodzic, a potomek ich nie wyłącza.
- Sekcja „Dane firmy” ma `aria-labelledby` wskazujący jej nagłówek.

## Licencje

| Element | Licencja |
| --- | --- |
| MF Child, Twenty Twenty-One | GNU GPL v2 lub nowsza |
| Manrope, Literata (pliki lokalne z motywu Ziarno) | SIL Open Font License 1.1 |
| Zdjęcia w `assets/images/` | Wygenerowane przez AI w MP1; status opisany w głównym README |
| Ikony w `assets/icons/` | CC0 1.0 według wykazu projektu MP1 |

## Trend 2026: umiejętności (abilities) dla agentów AI (projekt, bez kodu)

Poniżej projekt koncepcyjny. Sygnatur Abilities API nie podaję, bo przed implementacją trzeba je sprawdzić w dokumentacji developer.wordpress.org.

| Nazwa | Cel | Wejście | Wyjście | Uprawnienie | Ryzyko nadużycia |
| --- | --- | --- | --- | --- | --- |
| `mf-child/dane-kontaktowe` | Zwraca nazwę firmy, telefon i adres | brak | `{ nazwa, telefon, adres }` | publiczne (tylko odczyt) | Niskie; agent mógłby masowo pobierać dane, ale są one i tak publiczne |
| `mf-child/lista-kaw` | Lista kaw z oferty z ceną | `{ limit }` | tablica `{ nazwa, palenie, cena }` | publiczne (tylko odczyt) | Nieaktualne ceny podane klientowi jako wiążące |
| `mf-child/szkic-wpisu` | Tworzy **szkic** poradnika | `{ tytul, tresc }` | `{ id, link_podgladu }` | `edit_posts` | Agent publikuje bez akceptacji. Dlatego umiejętność tworzy tylko szkic, a treść przechodzi przez `wp_kses_post()` |
