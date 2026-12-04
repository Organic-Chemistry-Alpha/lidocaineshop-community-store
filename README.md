# Lido Community Store

[Polski](README.md) · [Deutsch](README.de.md) · [English](README.en.md)

Bezpłatny sklep katalogowy oparty na pracy wykonanej dla **lidocaineshop.com**. Zawiera wyszukiwalny katalog, poradnik kolekcji i tryb wakacyjny ze sklepu źródłowego.

Ten projekt powstał dla osób, których nie stać na zlecenie budowy własnej witryny. Możesz bezpłatnie pobrać kod, zmienić wygląd, prowadzić własny sklep i udostępniać swoje zmiany na warunkach licencji.

<a href="https://github.com/Organic-Chemistry-Alpha/store-installation-downloads/releases/download/v1.0.0/LidocaineShop-1.0.0.zip"><kbd><strong>Pobierz bezpłatnie pełne wydanie LidocaineShop 1.0.0 (ZIP)</strong></kbd></a>

Paczka zawiera instrukcję instalacji. Pobierzesz ją bez konta GitHub i składania zamówienia. Jeśli chcesz wesprzeć moją pracę, [wybierz adres do dobrowolnej wpłaty](https://github.com/Organic-Chemistry-Alpha/store-installation-downloads#dobrowolne-wsparcie).

## Uruchom własny sklep

Potrzebujesz WordPressa z możliwością instalacji własnych motywów i wtyczek. Możesz zacząć za darmo na własnym komputerze. Publiczne uruchomienie zwykle wiąże się z kosztami domeny i hostingu. Sklep przyjmujący zamówienia wymaga HTTPS i własnej konfiguracji płatności. Operator może naliczać prowizję. Sprawdziliśmy zestaw z WordPressem 7.1.5, WooCommerce 11.3.1, PHP 8.4 i MariaDB 11.8. [Wymagania WooCommerce](https://woocommerce.com/document/server-requirements/).

1. W panelu WordPress wybierz **Wtyczki → Dodaj wtyczkę**. Wyszukaj „WooCommerce”, zainstaluj i włącz. W konfiguratorze wybierz swój kraj i walutę.
2. Pobierz [motyw ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/main/dist/lido-community-theme.zip). W **Wygląd → Motywy → Dodaj motyw → Wyślij motyw** wybierz ten ZIP i włącz motyw.
3. Pobierz [wtyczkę ZIP](https://raw.githubusercontent.com/Organic-Chemistry-Alpha/lidocaineshop-community-store/main/dist/lido-community.zip). W **Wtyczki → Dodaj wtyczkę → Wyślij wtyczkę na serwer** wybierz ten plik i włącz wtyczkę.
4. Otwórz **Narzędzia → Lido Community Store**. Wybierz **Polski**, **Deutsch** lub **English** i kliknij **Importuj sklep**. Zaznacz pole strony głównej, jeśli chcesz ustawić nową stronę startową.
5. Otwórz witrynę z potwierdzenia importu. W **Produkty** zastąp przykłady własną ofertą. W **Wygląd → Edytor** ustaw kolory, nagłówek i stopkę. W **WooCommerce → Ustawienia** uzupełnij strefy wysyłki, podatki oraz płatności. Przejdź cały proces w trybie testowym przed uruchomieniem sprzedaży.

## Co otrzymujesz

Importer tworzy **pięć stron i trzy przykładowe produkty**. Strony obejmują start, katalog, poradnik, dostawę i płatności. Wyszukiwarka filtruje widoczne karty podczas wpisywania i może przeszukać całą ofertę. Karty produktów, ceny, koszyk i kasa korzystają z WooCommerce. Ponowny import uzupełnia brakujące elementy i zachowuje ręczne zmiany. Wybór języka dotyczy interfejsu pakietu i nowych treści demonstracyjnych. Język WordPressa ustawiasz oddzielnie.

Ikona „i” pokazuje informację o trybie wakacyjnym. Można nadal przeglądać ofertę i używać koszyka. Włączenie tej funkcji blokuje nowe zamówienia i płatności po stronie serwera. Opcję znajdziesz w **WooCommerce → Tryb wakacyjny**.

## Kod źródłowy

Foldery [plugin](plugin) i [theme](theme) zawierają edytowalny kod paczek instalacyjnych. Dołączamy **295 plików źródłowych** z motywu, nadpisań i **28 modułów** projektu. Obejmują m.in. kod wyszukiwania, dostępności, map dostawy, SEO oraz wizualizacji naukowych. Aby pobrać całość bez Gita, wybierz na GitHubie **Code → Download ZIP**. Rozpakuj plik i otwórz terminal w katalogu projektu. Poniższe polecenie sprawdzi sumy SHA-256 i odtworzy kompletne drzewo opublikowanych źródeł w pustym folderze.

```sh
python3 tools/unpack-source.py community-source
```

W Windows możesz użyć `py` zamiast `python3`. Polecenie `python3 tools/build.py` ponownie buduje oba instalacyjne ZIP-y. Treść demonstracyjną przed importem zmienisz w plikach `languages/*.json` wewnątrz wtyczki. Po imporcie nazwy produktów edytujesz w WordPressie.

Archiwa [source](source) służą do przenoszenia poszczególnych funkcji. Moduły produkcyjne mogą wymagać konkretnych szablonów, ustawień i innych wtyczek. Podłączaj je pojedynczo na kopii testowej. Publiczna edycja zawiera neutralne produkty demonstracyjne. Dane klientów i zamówień, adresy, identyfikatory kont, zewnętrzne multimedia, klucze i ustawienia usług pozostają poza dystrybucją. Adresy `example.invalid` w archiwalnym kodzie wskazują miejsca na własną konfigurację.

Dla `oca-sekcja-naukowa 2.5.1` oraz `oca-editorial-studio 1.6.3` brakowało kompletnych paczek PHP w tych wersjach. Archiwa zawierają dostępny kod modułu `lido-sekcja-naukowa 1.12.2` i zachowane źródła edytora.

## Koszt odtworzenia witryny przez firmę

Model z 3 grudnia 2026 r. szacuje koszt zlecenia porównywalnego sklepu od podstaw. Stawki pochodzą z cenników dostawców. Nakład **180–320 godzin** jest założeniem kalkulacji. Dolny wynik to dolna liczba godzin razy dolna stawka, analogicznie dla górnej granicy. Kwoty przed podatkami pomijają wartość marki i domeny, koszty licencjonowanych treści, utrzymania, reklam i transakcji. Instalacja gotowych paczek wymaga znacznie mniej pracy.

| Rynek | Stawka godzinowa | Koszt odtworzenia |
|---|---:|---:|
| Polska | 200–250 PLN | **36 000–80 000 PLN** |
| Niemcy | 130–160 EUR | **23 400–51 200 EUR** |
| USA | 175–250 USD | **31 500–80 000 USD** |

| Zakres prac | Godziny |
|---|---:|
| Analiza, projekt i struktura treści | 25–45 |
| Motyw, katalog i interfejs | 40–70 |
| Funkcje, integracje i dane | 65–115 |
| Lokalizacja, testy i przekazanie | 50–90 |

Cenniki — [Webinity](https://webinity.com/pl/cennik/) · [Fluri](https://fluri.pl/programista-wordpress/) · [wp-agentur.de](https://wp-agentur.de/leistungen/preise/) · [Your WP Guy](https://ishouldbeyourwpguy.com/woocommerce-developer/).

## Utrzymanie i prawa do kodu

Brakuje koszyka lub kasy? Otwórz **WooCommerce → Status → Narzędzia** i utwórz domyślne strony. Przed zmianą motywu lub większą aktualizacją wykonaj kopię zapasową. Dezaktywacja pakietu zachowa strony i produkty, a ponowne włączenie przywróci widoki skrótów. Użytek komercyjny jest dozwolony. Przy redystrybucji zachowaj informacje o autorstwie i zastosuj warunki odpowiednich licencji.

[Licencja GPL-2.0-or-later](LICENSE) · [Autorstwo i licencje zewnętrzne](NOTICES.md) · [Sumy kontrolne](SHA256SUMS) · [Spis plików źródłowych](SOURCE.md)
