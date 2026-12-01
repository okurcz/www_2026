# Blindnet — dynamiczna wizytówka PHP

Wymagania: PHP 8.2+ (bez dodatkowych bibliotek), Apache lub Nginx.


- app/company.php: wspólne dane firmy; puste opcjonalne pola nie są wyświetlane.
- app/lang/pl.php oraz en.php: opisy i kompetencje.
- app/template.php: wspólny szablon i SEO.
- public/style.css: wygląd, responsywność, tryb jasny/ciemny, wydruk danych firmy.
- public/robots.txt i sitemap.xml: adresy indeksowania (zmień również przy zmianie domeny).

Polski jest domyślny pod /, angielski pod /en/. Ręczny wybór języka, bez przekierowań i bez wykonywalnego JS. JSON-LD to dane strukturalne, nie kod wykonywalny. Brak ciasteczek i zewnętrznych zasobów.
