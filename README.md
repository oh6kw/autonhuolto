# Autonhuolto

Koodivarasto: <https://github.com/oh6kw/autonhuolto>

Kevyt, itse ajettava **huoltokirja- ja pienkorjaamo-ohjelma** autoille. Sopii harrastajalle, perheen autoille ja pienelle korjaamolle, joka haluaa pitää huoltohistorian, varaosat, asiakkaat ja laskut yhdessä paikassa ilman raskasta järjestelmää.

**Asiakkaalle selkeä paperi:** huoltotilanne ennusteineen ja huoltosivu kuvineen syntyvät värillisenä PDF:nä, jonka voi ladata, tulostaa tai lähettää sähköpostilla suoraan ohjelmasta. Huoltotilanne näyttää, milloin mikäkin on tehty viimeksi ja mitä on seuraavaksi tulossa.

*English summary: Autonhuolto is a lightweight, self-hosted car maintenance log and small-workshop tool (PHP 8.2+, SQLite, no external dependencies). Works in any browser on phone, tablet and desktop, so a mechanic can log a service and take photos on the spot. Maintenance status reports and service sheets come out as colour PDFs, which can be downloaded or e-mailed to the customer. The user interface is in Finnish and Swedish. Licensed under AGPL v3.*

*Svensk sammanfattning: Autonhuolto är ett lättviktigt servicehäfte och verktyg för små verkstäder och bilentusiaster som du kör själv (PHP 8.2+, SQLite, inga externa bibliotek). Du för servicehistorik, reservdelar, kunder och fakturor på ett ställe, skickar serviceläget och servicebladet till kunden som PDF i färg, och programmet fungerar i vilken webbläsare som helst på mobil, surfplatta och dator. Gränssnittet finns på **svenska och finska**: språket väljs vid installationen och kan ändras i Inställningar, och varje användare kan välja eget språk. Flera profiler (t.ex. Profil A / B) kan ha egna fakturauppgifter, logotyp och e-postinställningar på samma bildatabas. Licens: AGPL v3.*

## Toimii puhelimella ja tietokoneella

Käyttöliittymä mukautuu automaattisesti näytön kokoon, joten samaa ohjelmaa voi käyttää kännykällä, tabletilla ja tietokoneella ilman erillistä sovellusta (riittää selain). Mekaanikko voi kirjata huollon heti työn ohessa puhelimella: rastittaa tehdyt työt, ottaa kuvat suoraan puhelimen kameralla tai valita ne galleriasta, käynnistää työajastimen ja tarkistaa varaston saldon. Toimisto- ja laskutustyöt (laskut, tulosteet, Excel-viennit, asetukset) sujuvat luontevimmin tietokoneella.

## Ominaisuudet

**Huoltokirja**

- Autot, mittarilukemahistoria ja ajomääräarvio
- Kohdekohtaiset huoltovälit, huoltotilanne ja erääntymisennusteet
- Pääsivun Ajankohtaiset huollot: myöhässä olevat ja pian erääntyvät huollot ja katsastukset autoittain
- Huoltohistoria kuvineen, mekaanikot ja työajastin
- Mittarilukeman pikapäivitys ja pikakirjaus paperikuiteille

**Asiakkaalle**

- Huoltotilanne ja ennuste PDF:nä, halutessa tiivis huoltohistoria mukana
- Huoltosivu PDF:nä: tehdyt työt, osat, työaika, huomautukset ja huoltokuvat (ilman hintoja)
- Molempien lataus tai lähetys sähköpostilla suoraan ohjelmasta
- Värilliset tulosteet: huoltotilanne, huoltopaperi sekä tarkka ja tiivis huoltohistoria

**Pienkorjaamolle**

- Asiakkaat ja auton omistushistoria
- Laskut: tilisiirtolomake ja pankkiviivakoodi, Vipps-maksutiedot (ent. MobilePay), PDF-lasku ja lähetys sähköpostilla
- Varaosamuistio, moniautosopivuus, varastosaldot ja varastotapahtumat
- Profiilit (esim. Profiili A / B): omat yritystiedot, logo sekä laskutus- ja sähköpostiasetukset samalle autokannalle
- Verottomat tai verolliset hinnat

**Ylläpito**

- Suomi ja ruotsi (svenska), kieli valittavissa käyttäjäkohtaisesti
- Käyttäjät ja roolit (ylläpitäjä, tallentaja, katselija), tapahtumaloki
- Yleishaku ja värikäs Excel-vienti yhteenvetoineen
- SQLite-, kevyt ZIP-, kuvat-ZIP- ja täysi ZIP-varmuuskopio, palautus selaimesta ja muistutus varmuuskopiosta
- Tietojen tarkistus
- Ei ulkoisia kirjastoja: yksi PHP-sovellus ja yksi SQLite-tiedosto

## Kuvakaappauksia

Kuvissa on keksittyä esimerkkitietoa (kuvitteellinen korjaamo, autot ja asiakkaat). Huoltokuvat ovat piirroksia.

### Asiakkaalle lähtevät PDF:t

**Huoltotilanne ja ennuste**

![Huoltotilanne ja ennuste värillisenä PDF:nä](docs/screenshots/huoltotilanne-tuloste.png)

**Huoltosivu kuvineen**

![Huoltosivu PDF:nä: tehdyt työt ja huoltokuvat](docs/screenshots/pdf-huoltosivu.png)

![Huoltotilanteen lähetys sähköpostilla, valintana mukaan tiivis huoltohistoria](docs/screenshots/sahkoposti.png)

### Ohjelma

![Etusivu: ajankohtaiset huollot ja autot](docs/screenshots/etusivu.png)

![Auton sivu: välilehdet, mittarilukema ja huoltotilanne](docs/screenshots/auto.png)

![Huoltotilanne ja ennuste ruudulla](docs/screenshots/huoltotilanne.png)

![Huoltohistoria: työt, työaika ja kuvat](docs/screenshots/huoltohistoria.png)

![Huollon kirjaaminen](docs/screenshots/huoltolomake.png)

![Varaosavarasto: saldot, hyllypaikat ja varoitusrajat](docs/screenshots/varasto.png)

![Lasku](docs/screenshots/lasku.png)

![Lasku PDF-muodossa](docs/screenshots/lasku-pdf.png)

### Mobiilinäkymä

![Puhelimella: ajankohtaiset huollot, huoltotilanne ja huoltohistoria](docs/screenshots/mobiili.png)

## Vaatimukset

PHP 8.2 tai uudempi, laajennukset `pdo_sqlite` ja `mbstring` (suositeltu myös `zip` ja `gd`; `gd` pienentää kuvat PDF-liitteisiin) sekä Apache tai Nginx. HTTPS on vahvasti suositeltu.

## Pika-aloitus

1. Kopioi tiedostot palvelimen kansioon (esim. `/var/www/html/autonhuolto/`), ja anna web-palvelimen käyttäjälle kirjoitusoikeus kansioon.
2. Estä tietokannan suora lataus (`SETUP.md`, kohta 3.4). Tämä on tärkeä.
3. Avaa kansio selaimella ja luo ensimmäinen ylläpitäjätunnus.

Täydellinen asennus-, käyttö- ja varmuuskopio-ohje vasta-alkajalle: **[SETUP.md](SETUP.md)**. Varmuuskopioinnin tekninen tiivistelmä: [BACKUP.md](BACKUP.md). Muutokset: [CHANGELOG.md](CHANGELOG.md).

## Turvallisuus

Ohjelma sisältää kirjautumisen, ja tietokanta sisältää salasanatiivisteet ja asiakastietoja. Lue `SETUP.md` kohta 3.4 ennen kuin avaat ohjelman internetiin. Tietoturvaongelmat: katso [SECURITY.md](SECURITY.md).

## Lisenssi

[GNU Affero General Public License v3.0](LICENSE). Saat käyttää, tutkia, muokata ja jakaa ohjelmaa. Jos ajat muokattua versiota palveluna muille käyttäjille, sinun on tarjottava heille muokatun version lähdekoodi samalla lisenssillä. Aseta tarvittaessa lähdekoodin osoite tiedostoon `index.php` (`APP_SOURCE_URL`), jolloin ohjelman alatunnisteessa näkyy linkki lähdekoodiin.

## Tuki ja asennuspalvelu

Ohjelma on ilmainen. Jos haluat, että joku asentaa sen puolestasi ja opastaa alkuun, tai haluat ohjelman palveluna, ota yhteyttä: **Jarno Jaskari**, [jarno.jaskari@gmail.com](mailto:jarno.jaskari@gmail.com).

Jos ohjelmasta on hyötyä, voit tarjota kahvit: [ko-fi.com/oh6kw](https://ko-fi.com/oh6kw).
