# MP1 – FastBike: firma, persony i mapa strony

## 1. Firma

| | |
|---|---|
| **Nazwa** | FastBike |
| **Branża** | Serwis i sprzedaż rzeczy do rowerów |
| **Grupa docelowa** | Osoby jeżdżące rekreacyjnie |
| **Propozycja wartości** | Szybka, przejrzysta i przewidywalna cenowo opieka nad rowerem |

### Oferta

- **Naprawa rowerów** – diagnostyka i usuwanie usterek
- **Sprzedaż części i akcesoriów** – m.in. oświetlenie, zabezpieczenia, bagażniki
- **Przeglądy sezonowe** – przygotowanie roweru na wiosnę i zimę

### Cele strony

1. Zwiększyć liczbę rezerwacji serwisowych składanych online
2. Umożliwić zakup akcesoriów i części
3. Zbudować zaufanie przez jawny cennik i gwarancje wykonania zadania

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
│   └── Przeglądy sezonowe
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
- **Tekst** - generalne produkowanie tekstu w READMIE i na stronach (konieczność dostosowania)
- **Technologiczne** - Poprawa pliku .yml, rozwiązanie problemu z bazą danych - każda strona oprócz głównej była przekierowana na localhost (zakładanie nowego codespace nie pomagało) 
- **Szablony** - szablon do stron sprzedażowych, wymagał dopasowania, ale generalna struktura została wykonana przez AI

## 7. Hierarcha szablonów
- **Wpis blogowy** -> single.html
- **Strona** (Kontakt, O nas) -> page.html
- **Archiwum wpisów** -> archive.html
- **Error 404** -> 404.html
- **Szablon awaryjny** -> index.html