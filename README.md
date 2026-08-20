# Startportal PHP + MySQL

En körbar första version med länkkategorier, administration, RSS, lokal anteckning, mörkt tema och riktig punktprognos från SMHI.

## Krav
- PHP 8.1+ med PDO MySQL, SimpleXML och `allow_url_fopen=On`
- MySQL 8 eller MariaDB 10.5+
- HTTPS rekommenderas

## Installation
1. Skapa databasen genom att köra `schema.sql`.
2. Skapa en databasanvändare och ändra DB-värdena i `config.php`.
3. Lägg mappen i webbserverns dokumentrot.
4. Öppna `index.php`. Administration finns på `admin.php`.

## Viktigt före extern drift
`admin.php` är avsiktligt enkel i prototypen. Skydda den med webbserverinloggning eller bygg riktig användarinloggning innan sidan publiceras. Tillåt bara betrodda RSS-adresser för att minska SSRF-risk. SMHI-svaret cachelagras i webbläsare/proxy i 10 minuter.

## Väderort
Ändra `weather_place`, `weather_lat` och `weather_lon` i tabellen `settings`.
