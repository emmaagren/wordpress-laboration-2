# Dreams & Sparkles

## Om projektet

Dreams & Sparkles är en dynamisk webbplats som skapats som en uppgift i kursen Webbutveckling för WordPress vid Mittuniversitetet.

Webbplatsen fungerar som en personlig bucketlist där man kan samla framtida mål och drömmar.

## Funktionalitet

- Visa sparade drömmar från en databas.
- Lägga till drömmar med namn, beskrivning och prioritet.
- Radera sparade drömmar.
- Sortera drömmar efter prioritet och datum.
- Validering av formulär på serversidan.
- Responsiv webbdesign.
- CSRF-skydd för formulär.

## Teknologier

- HTML5
- CSS3
- PHP
- MariaDB
- MySQLi
- Git och GitHub

## Installation

1. Klona projektets respitory.
2. Skapa en databas med namnet `bucketlist`.
3. Kopiera `includes/config.example.php` till `includes/config.php`.
4. Anpassa databasuppgifterna i konfigurationsfilen.
5. Starta en lokal PHP-server.
6. Öppna ìnstall.php`i webbläsaren för att skapa databastabellen.
7. Öppna ìndex.php`för att använda webbplatsen.

Av säkerhetsskäl bör installationsskriptet tas bort från den publöika servern efter installationen.

## Databas och objekorientering

Projektet använder objektorienterad PHP. Klassen `Bucketlist` ansvarar för en databasanslutning samt hämtning, tillägg och radering av drömmar.

ER-diagram och UML-diagram finns i mappen `diagrams`.

Prepared statements används vid tillägg och radering för att skydda mot SQL-injektionen.

## Design

Webbplatsen är designad med en färgpalett i puderrosa, champagne och guld och är framtagen för att föra tankarna till drömmar, hopp och magi. Typsnitten som användts är Playfair Display och Montserrat.

Designen är responsiv och anpassad för mobil, surfplatta och dator.

## AI-användning

ChatGPT har använts som stöd vid planering, programmering, felsökning, design och bildgenerering. En mer utförlig beskrivning och reflektion kring AI finns publicerad på webbplatsen.

## Testning

Webbplatsens funktionalitet och responsivitet har testats. Samtliga sidor har även kontrollerats med W3C:s HTML-validator.

## Publicerad webbplats

[Dreams & Sparkles](https://studenter.miun.se/~emag2500/wordpress_lab2/)

## Utvecklare

Emma Ågren
Student
Mittuniversitetet
Webbutveckling för WordPress
2026