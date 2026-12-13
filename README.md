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

## 1. Hierarcha szablonów G2

| Typ widoku w WordPress | Użyty szablon z katalogu `templates/` | Ścieżka hierarchii |
| :--- | :--- | :--- |
| Strona główna (lista wpisów) | `index.html` | `front-page.html` → `home.html` → `index.html` |
| Pojedynczy wpis blogowy | `single.html` | `single-post-{slug}.html` → `single-post.html` → `single.html` → `singular.html` → `index.html` |
| Pojedyncza strona (np. O nas) | `page.html` | `page-{slug}.html` → `page-{id}.html` → `page.html` → `singular.html` → `index.html` |
| Widok kategorii / archiwum | `archive.html` | `category-{slug}.html` → `category.html` → `archive.html` → `index.html` |
| Nieistniejący adres URL | `404.html` | `404.html` → `index.html` |

## 2. WCAG B1

- **Tekst główny** (#f2f2f2) na tle (#121212): kontrast wynosi 16,74:1
- **Kolor marki / linki** (#7cc4e0) na tle (#121212): kontrast wynosi 9,72:1
- **Tekst przycisku** (#121212) na tle przycisku (#7cc4e0): kontrast wynosi 9,72:1