# Blindnet — dynamiczna wizytówka PHP

Wymagania: PHP 8.2+ (bez dodatkowych bibliotek), Apache lub Nginx.

## Wdrożenie
Rozpakuj całość np. do `/var/www/blindnet.pl/`. Ustaw DocumentRoot na `/var/www/blindnet.pl/public` (NIE na katalog główny projektu). Katalog app musi być czytelny dla procesu PHP-FPM i pozostawać poza DocumentRoot. Użyj istniejącej konfiguracji PHP-FPM oraz HTTPS. Usuń stare index.html z aktywnego DocumentRoot lub skonfiguruj DirectoryIndex index.php. Nie potrzeba mod_rewrite.

Przykład fragmentu Apache (uzupełnij własny socket FPM w istniejącym vhoście):

```apache
DocumentRoot /var/www/blindnet.pl/public
<Directory /var/www/blindnet.pl/public>
    Options -Indexes
    AllowOverride None
    Require all granted
    DirectoryIndex index.php
</Directory>
```

## Edycja
- app/company.php: wspólne dane firmy; puste opcjonalne pola nie są wyświetlane.
- app/lang/pl.php oraz en.php: opisy i kompetencje.
- app/template.php: wspólny szablon i SEO.
- public/style.css: wygląd, responsywność, tryb jasny/ciemny, wydruk danych firmy.
- public/robots.txt i sitemap.xml: adresy indeksowania (zmień również przy zmianie domeny).

Polski jest domyślny pod /, angielski pod /en/. Ręczny wybór języka, bez przekierowań i bez wykonywalnego JS. JSON-LD to dane strukturalne, nie kod wykonywalny. Brak ciasteczek i zewnętrznych zasobów.

Test lokalny: `php -S 127.0.0.1:8080 -t public` (uruchom z katalogu projektu).

Przed publikacją uzupełnij opcjonalnie e-mail, telefon, REGON i zweryfikuj zakres kompetencji. Nie sprawdzano danych w rejestrach.
