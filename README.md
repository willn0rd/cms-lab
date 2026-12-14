# MP1 – FastBike: firma, persony i mapa strony

## 1. Firma

| | |
|---|---|
| **Nazwa** | FastBike |
| **Branża** | Serwis i sprzedaż rzeczy do rowerów |
| **Grupa docelowa** | Osoby jeżdżące rowerem |
| **Propozycja wartości** | Szybka, przejrzysta i przewidywalna cenowo opieka nad rowerem |

### Oferta

- **Naprawa rowerów** – diagnostyka i usuwanie usterek
- **Sprzedaż części i akcesoriów** – m.in. kaski, hamulce
- **Przeglądy sezonowe** – przygotowanie roweru na wiosnę i zimę

### Cele strony

1. Umożliwić rezerwacje online
2. Umożliwić zakup akcesoriów i części
3. Zbudować zaufanie przez jawny cennik

---

## 2. Persony

### Persona 1 – Jan, 35 lat (dojeżdża do pracy)

| | |
|---|---|
| **Urządzenie** | Smartfon |
| **Cel** | Umówić serwis roweru |
| **Problem** | Nie wie, ile kosztuje naprawa |
| **Potrzeby** | Orientacyjny cennik, prosty formularz do wypełnienia w kilka minut |
| **Obawy** | Nieprzewidziany koszt, długi czas oczekiwania, brak roweru na dojazdy |
| **CTA** | **„Umów serwis”** |

**Jak strona mu pomaga:** cennik usług widoczny na stronie „Usługi”, dostępny przycisk „Umów serwis”, formularz rezerwacji.

### Persona 2 – Anna, 28 lat (rekreacyjnie, kupuje akcesoria)

| | |
|---|---|
| **Urządzenie** | Laptop |
| **Cel** | Kupić nowy kask |
| **Problem** | Nie zna dostępnych modeli |
| **Potrzeby** | Opisy, zdjęcia, opinie, jasna cena |
| **Obawy** | Zły dobór modelu do potrzeb, niewygodny model, koszty dostawy |
| **CTA** | **„Sklep”** |

**Jak strona jej pomaga:** kategoria „Akcesoria”, poradnik na blogu "Jak dobrać kask rowerowy?".

---

## 3. Mapa strony

```text
Strona główna
├── O nas
├── Usługi
│   ├── Serwis rowerów
│   └── Przegląd sezonowy
├── Sklep
│   ├── Akcesoria
│   └── Części
├── Blog
├── Kontakt
└── Polityka prywatności
```

### Rola poszczególnych podstron

| Podstrona | Cel | Główne CTA | Persona |
|---|---|---|---|
| Strona główna | Pokazać ofertę i kierować do kluczowych działań | Umów serwis / Zobacz ofertę | Wszyscy |
| O nas | Zbudować zaufanie (zespół, doświadczenie, lokalizacja) | Skontaktuj się | Jan |
| Serwis rowerów | Cennik, zakres napraw, rezerwacja terminu | Umów serwis | Jan |
| Przeglądy sezonowe | Pakiety przeglądów i ich ceny | Umów przegląd | Jan |
| Akcesoria | Katalog produktów | Kup teraz | Anna |
| Części | Katalog części | Kup teraz | Anna |
| Blog | Poradniki, SEO, pozyskiwanie ruchu | Blog | Anna |
| Kontakt | Adres, godziny, telefon, formularz | Zadzwoń / Napisz | Jan |
| Polityka prywatności | Zgodność z RODO i regulacjami o cookies | – | Wszyscy |

---

## 4. Ścieżki użytkownika

**Jan (smartfon):**
Strona główna → „Umów serwis” → wybór rodzaju usługi i sprawdzenie ceny → wybór terminu → rezerwacja

**Anna (laptop):**
Strona główna → Sklep / Akcesoria → przejrzenie dostępnych modeli → zakup

---

## 5. Dlaczego WordPress?

1. **Popularność i wsparcie** – według W3Techs WordPress jest najpopularniejszym systemem CMS na świecie, więc łatwo o dokumentację, społeczność i dostępnych specjalistów.
2. **Rozszerzalność** – darmowe motywy i wtyczki pozwalają dodać potrzebne funkcje bez pisania kodu, np. rezerwacje terminów, sklep (WooCommerce), SEO i formularze.
3. **Koszty** – dla małej firmy jest tańszy w starcie i utrzymaniu niż rozwiązania abonamentowe.
4. **Elastyczność** – większa swoboda niż w Shopify (szablony, wtyczki, hosting), a jednocześnie prostszy w obsłudze niż Drupal.
5. **Samodzielność właściciela** – edycja treści, cen i wpisów blogowych bez udziału programisty.

### Porównanie z alternatywami

| Kryterium | WordPress | Shopify | Drupal |
|---|---|---|---|
| Koszt startu | Niski | Średni (abonament) | Średni–wysoki |
| Elastyczność | Wysoka | Ograniczona do platformy | Bardzo wysoka |
| Łatwość obsługi | Wysoka | Wysoka | Niska |
| Sklep i rezerwacje | WooCommerce + wtyczki | Wbudowany sklep, rezerwacje przez aplikacje | Wymaga konfiguracji |
| Dobór do FastBike | **Najlepszy** | Dobry dla samego sklepu | Zbyt rozbudowany |

## 6. Użycie AI
- **Tekst** - generalne produkowanie tekstu w README i na stronach, tekst wymagał dostosowania
- **Technologiczne** - Poprawa pliku .yml, rozwiązanie problemu z bazą danych - każda strona oprócz głównej była przekierowana na localhost (zakładanie nowego codespace nie pomagało)
- **Szablony** - szablon do stron sprzedażowych, wymagał dopasowania, ale struktura została wykonana przez AIfi

# MP2 – Motywy

## 1. Struktura projektu

```text
wp-content/themes/
├── fastbike/                         
│   ├── parts/
│   │   ├── footer.html               
│   │   └── header.html               
│   ├── patterns/
│   │   └── hero-fastbike.php
│   ├── styles/
│   │   └── theme.json   
│   ├── templates/
│   │   ├── 404.html 
│   │   ├── archive.html  
│   │   ├── index.html  
│   │   ├── page.html  
│   │   └── single.html               
│   ├── style.css                     
│   └── theme.json                    
│
└── mf-child/                         
    ├── blocks/
    │   └── info-firmy/
    │       ├── block.json
    │       ├── index.asset.php
    │       ├── index.js
    │       └── render.php            
    ├── functions.php              
    ├── page-o-nas.php                
    └── style.css   
```

## 2. Zakres wdrożenia

### Motyw blokowy fastbike (L4):
- Konfiguracja theme.json (v3), wariant kolorystyczny styles/ciemny.json, wzorzec hero-fastbike.php, części header/footer oraz komplet szablonów (index, single, page, archive, 404).
- Zmiany wyeksportowane przez Create Block Theme, przetestowane w WordPress Playground i otagowane (v0.1.0).

### Motyw potomny mf-child (L5):
- Szablon: page-o-nas.php dla podstrony /o-nas/ (klasa mf-o-nas, dane kontaktowe).
- Hooki (functions.php): wp_enqueue_scripts (style), after_setup_theme (i18n), excerpt_length (25 słów), the_content (notka pod wpisem).
- Style bloków (register_block_style): mf-cien (core/button) oraz mf-karta (core/group).
- Blok dynamiczny mf-child/info-firmy: block.json v3 + ServerSideRender (bez npm). Renderowany po stronie serwera (render.php), dzięki czemu zmiana nazwy witryny w ustawieniach WP aktualizuje blok automatycznie na wszystkich podstronach bez ręcznej edycji treści. 

## 3. Dostępność (WCAG 2.2 AA) i bezpieczeństwo
- **Kontrast**: Styl mf-karta (#1a1a1a na #ffffff) osiąga 17,4:1, a przycisk (#ffffff na #28303d) 13,2:1 (wymagane min. 4,5:1).
- **Bezpieczeństwo**: Wszystkie dane wyjściowe escapowane (esc_html, esc_url, get_block_wrapper_attributes()).

## 4. Hierarchia
```text
WordPress dobiera szablon od najbardziej szczegółowego do ogólnego (`index.html` / `index.php` jako ostateczny fallback):

* **Motyw blokowy `fastbike` (L4):**
  * Strona główna / wpisy: `index.html`
  * Pojedynczy wpis: `single.html` → `index.html`
  * Pojedyncza strona: `page.html` → `index.html`
  * Archiwum / kategorie: `archive.html` → `index.html`
  * Błąd 404: `404.html` → `index.html`
* **Motyw potomny `mf-child` (L5):**
  * Podstrona `/o-nas/`: `mf-child/page-o-nas.php` (nadpisuje ogólny `page.php` i `index.php` z motywu rodzica `twentytwentyone` dzięki dopasowaniu po slugu strony).
```

## 5. Użycie AI
Asystent Gemini pomógł w diagnostyce środowiska Docker/Codespaces, korekcie składni PHP/JSON/JS oraz weryfikacji kontrastu WCAG; całość przetestowano samodzielnie w WordPressie.