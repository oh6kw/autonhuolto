# Autonhuolto – muutoshistoria

Tämä tiedosto kertoo, mitä on muuttunut versiosta toiseen. Tiedostorakenne, asennus-, käyttö- ja varmuuskopio-ohje ovat tiedostossa `SETUP.md`; varmuuskopioinnin tekninen tiivistelmä on tiedostossa `BACKUP.md`.

Versiointi: `pääversio.toinen.korjaus` (esim. 1.0.1 = korjaus, 1.1.0 = uusi ominaisuus). Tietokannan skeemaversio on 17.

## 1.4.0

Huoltosivu ja huoltotilanne PDF:nä ja sähköpostin liitteenä. Ei tietokantamuutoksia (skeema 17).

- **Huoltosivu sähköpostilla:** liitteeksi tehdään PDF (logo, tehdyt työt, työaika, huomautukset, huoltokuvat kaksi rinnakkain). Viestin teksti säilyy ennallaan. Kuvat ovat vain PDF:ssä, eivät enää viestin sisällä.
- **Huoltotilanne sähköpostilla (uusi):** auton sivun huoltotilanteessa "Lähetä huoltotilanne sähköpostilla". Liitteenä PDF; valintaruudulla mukaan tiivis huoltohistoria.
- **Lataa PDF (uusi):** huoltosivulle (auton huoltohistoria ja Kaikki huollot) sekä huoltotilanteelle, historian kanssa tai ilman.
- Hintoja ja omia kustannuksia ei ole huoltosivun PDF:ssä.
- Lähetykseen tarvitaan sama oikeus kuin ennenkin (muokkaaja tai ylläpitäjä); PDF:n voi ladata jokainen kirjautunut käyttäjä.
- Uusi tiedosto `app/reportpdf.php` ja `views/status_mail.php`; `app/pdf.php` osaa nyt JPEG-kuvat ja sivunumerot. Laskun PDF on ennallaan.

## 1.3.2

Huoltotulosteiden ulkoasu uusittu ja tiivis huoltohistoria. Ei tietokantamuutoksia (skeema 17).

- **Tiivis huoltohistoria (uusi):** yksi rivi per huolto (päivä, mittari, tapahtuma, tehdyt työt). Napit "Tiivis historia" auton sivulla (yläosa ja Huoltohistoria-välilehti) sekä pääsivun "Tulosteet ja vienti" -kohdassa (kaikki autot, mukana Auto-sarake). Huomautukset, osanumerot, hinnat ja toteutuneet välit ovat vain tarkassa historiassa.
- **Värit:** huoltotilanne, huoltopaperi ja huoltohistoriat saivat vaalean otsikkopalkin, sävytetyt taulukko-otsikot ja tapahtumatyypin värin. Värit tulostuvat ilman selaimen "taustagrafiikat"-asetusta.
- **Huoltotilanne:** alkuun yhteenveto "Nyt ajankohtaiset" ja "Seuraavaksi tulossa"; tilat värimerkkeinä (teksti mukana mustavalkotulostusta varten); ennusteesta näytetään arviopäivä; "Ei lähtötietoa" -kohteet koottu yhdelle kappaleelle loppuun; selitykset siirretty alaviitteeksi.
- **Huoltopaperi:** tiiviimmät rivit ja leveämpi nimikesarake.
- **Marginaalit (huoltotulosteet):** sivun sisään lisätty varmistusreuna, joka säilyy myös, jos selaimen reunukset on asetettu "Ei mitään".
- Lasku ja varastolistat ennallaan.
- Muutetut tiedostot: `index.php`, `app/printing.php`, `views/car.php`, `views/home.php`, `lang/fi`, `lang/sv`, `SETUP.md`, `CHANGELOG.md`.

## 1.3.1

Käyttöliittymän selkeytys ja puhelinnäkymien korjaukset. Ei tietokantamuutoksia (skeema 17).

- **Ajankohtaiset huollot:** yksi rivi autoa kohden ("3 myöhässä", "2 tulossa"), painamalla näkee kohteet ja pääsee autoon. Aiempi taulukko valui puhelimella ruudun yli.
- **Korjaus – "Myöhässä" ja tuleva päivämäärä:** myöhässä olevalta kohteelta näytetään vain oikeasti ylittynyt raja (kilometrit ja/tai päivät).
- **Mittarilukema pääsivulla:** auton kortissa on "Päivitä km" -nappi, joka avaa kentän.
- **Pääsivun yläosa:** tulostus- ja Excel-napit ovat "Tulosteet ja vienti" -napin takana.
- **Puhelimen valikko:** kapealla näytöllä valikko ja haku avautuvat "Valikko"-napista.
- **Kirjaa huolto:** päivä, kilometrit ja rastit ensin. Tyyppi, otsikko, työn alkuperä, huoltopaikka ja mekaanikko ovat "Lisätiedot"-kohdassa, jonka otsikossa näkyvät valitut arvot.
- **Auton yleiskatsaus:** järjestys on mittarilukema, huoltotilanne, kilometrit ja kulut.
- **Kulut:** poistettu "keskimäärin vuodessa" ja "kulut per ajettu km" auton sivulta (päällekkäinen vuositaulukon kanssa; €/km harhaanjohtava, kun kaikissa huolloissa ei ole summaa). Excelin Yhteenvedossa luvut ovat ennallaan.
- **Poistettu katsastuksen määräpäivä -kenttä** (1.3.0): katsastus on jo huolto-ohjelman kohde. Excelin "Seuraava katsastus viimeistään" lasketaan nyt siitä. Tietokantaan jää käyttämätön sarake `cars.inspection_due`; skeemaa ei muuteta, jotta 1.3.0-kanta avautuu edelleen.
- **Puhelin – sivuttain valuvat taulukot korttinäkymäksi:** huoltotilanne, kilometrihistoria, omistushistoria (auto- ja asiakassivu), laskun rivit ja laskuluonnoksen muokkaus.
- **Puhelin – muut:** Laskut-sivun kuukausikortin nuolet ja leveys, kulutaulukon otsikot, lomakekenttien fonttikoko (estää iPhonen automaattisen zoomauksen).
- Muutetut tiedostot: `index.php`, `app/due.php`, `app/actions.php`, `app/exports.php`, `views/home.php`, `views/car.php`, `views/layout_top.php`, `views/invoices.php`, `views/invoice.php`, `views/invoice_edit.php`, `views/customers.php`, `assets/app.css`, `assets/app.js`, `lang/fi`, `lang/sv`, `SETUP.md`, `README.md`, `CHANGELOG.md`.

## 1.3.0

Pääsivun muistutuskortti, katsastuksen määräpäivä, kuluyhteenveto, mittarilukeman pikapäivitys, pikakirjaus, kevyt varmuuskopio ja kokonaan uusittu Excel-vienti. **Tietokannan skeema päivittyy 16 → 17** ensimmäisellä avauksella (ohjelma ottaa ensin turvakopion `.pre-migration-16-to-17-<aika>.sqlite3`; muutos on yksi uusi sarake ja yksi asetus). Ota silti oma varmuuskopio ennen päivitystä.

- **Ajankohtaiset huollot -kortti pääsivulle:** kortti autolistan yläpuolella kokoaa kaikkien autojen myöhässä olevat sekä seuraavan 30 päivän aikana erääntyvät huollot ja katsastukset. Laskenta on sama kuin auton huolto-ohjelmassa (km-pohjaiset kohteet otetaan mukaan, kun ajomääräarvion mukainen ennustepäivä osuu rajan sisään). Myöhässä olevat ovat ensin, kahdeksan ensimmäistä riviä näkyy heti ja loput avautuvat napista. Kun mitään ei ole ajankohtaista, kortti supistuu yhteen riviin "Ei ajankohtaisia huoltoja".
- **Raja asetettavissa:** Asetukset → Yleiset → "Ajankohtaisten huoltojen raja (pv)", oletus 30 päivää (1–365). Uusi yhteinen asetus `due_days`.
- **Katsastuksen määräpäivä (uusi kenttä):** Auton tiedot -välilehdellä. Näkyy auton kortissa pääsivulla (punainen kun myöhässä, keltainen kun rajan sisällä), Ajankohtaiset huollot -kortissa ja Excelissä. Tietokanta: `cars.inspection_due` (skeema 17).
- **Mittarilukeman pikapäivitys pääsivulla:** jokaisen auton omassa kortissa on pieni lomake, jonka otsikossa lukee auton rekisterinumero ja jossa on piilotettu `car_id`, joten lukema ei voi mennä väärälle autolle. Käyttää samaa `update_km`-toimintoa kuin auton sivu: **nykyistä pienempää lukemaa ei hyväksytä** (virheilmoitus), ja pikalomakkeessa yli 10 000 km:n hyppy hylätään kirjoitusvirheen varalta (silloin lukema päivitetään auton omalta sivulta). Onnistumisilmoituksessa näkyy rekisterinumero; virheessä palataan pääsivulle.
- **Pikakirjaus (uusi):** pääsivun osio "Pikakirjaus – kirjaa ulkopuolisen korjaamon kuitti" kirjaa yhden huollon paperikuitista: auto, päivä, mittarilukema, tyyppi, korjaamo, otsikko, summa ja muistiinpano. Tallentuu huoltohistoriaan ulkopuolisen tekemänä (mekaanikko "Muu"), nostaa tarvittaessa auton nykyistä kilometrilukemaa ja jättää työrivit ja osat lisättäviksi jälkikäteen huoltoa muokkaamalla. Osion yläreunassa on selitys, mitä pikakirjaus tarkoittaa. Uusi toiminto `quick_service` (tallentaja ja ylläpitäjä).
- **Kulut-yhteenveto auton sivulla:** kulut yhteensä, viimeiset 12 kk, keskimäärin vuodessa (kun kirjattua jaksoa on vähintään vuosi), kulut per ajettu km (kun mittarilukemista saadaan vähintään 1 000 km:n jakso) sekä kulut tapahtumatyypeittäin. Mukana ovat vain huollot, joille on kirjattu summa.
- **Kevyt varmuuskopio:** Asetukset → Tietoturva → "⬇ Kevyt ZIP (ei kuvia)" sisältää ohjelmatiedostot ja tietokannan mutta ei kuvia; "⬇ Vain kuvat (ZIP)" tekee kuvista oman paketin (`images-manifest.json` tarkistussummineen). Kevyen ZIP:n palautus säilyttää palvelimella jo olevat kuvat (ei poista mitään) ja hyväksyy kuvalinkit, kun kuvat ovat paikallaan. Jos kuvaa ei ole varmuuskopiossa eikä palvelimella, palautus keskeytyy ja kertoo, että kuvat-ZIP pitää palauttaa ensin. Kuvat-ZIP lisää vain puuttuvat/korvaa samannimiset kuvat eikä koske tietokantaan tai ohjelmaan. Myös käsin ilman `kuvat/`-kansiota tehty täysi ZIP palautuu samalla tavalla.
- **Varmuuskopio:** juurikansioon jääneet `*.zip`-tiedostot (vanhat julkaisupaketit) eivät enää tule mukaan varmuuskopioon eikä niiden puuttuminen vanhan varmuuskopion manifestista estä palautusta.
- **Excel-vienti uusittu kokonaan:** vaaleat toimistovärit (sininen otsikkopalkki ja otsikkorivit, vihreä/oranssi/keltainen/sininen tapahtumatyypeille, punainen/keltainen/vihreä huolto-ohjelman tiloille), aidot päivämäärä- ja lukusolut (kilometrit tuhaterottimella, euromuoto), sarakeleveydet, rivinvaihto pitkille teksteille, jäädytetty otsikkorivi, suodatin, joka toinen rivi vaaleampi, **summarivit SUM-kaavoilla** (kulut, hinnat, laskut), tulostusasetukset (vaaka, sovitus sivun leveyteen, otsikkorivi toistuu, sivunumero) ja aktiivisen profiilin nimi (sekä JPEG/PNG-logo) otsikkona. Uusi **Yhteenveto-välilehti**: auton tiedot, tunnusluvut (huollot, kulut, €/km, ajomääräarvio), huolto-ohjelman tilat väreillä, katsastus ja ajankohtaiset huollot. "Vie kaikki Exceliin" sisältää Yhteenveto-välilehden autokohtaisine kuluineen, katsastuksineen ja myöhässä olevien kohteiden määrineen. Laskut- ja Varasto-vienneillä sama ulkoasu. Ei kaavioita eikä ulkoisia kirjastoja (oma xlsx-kirjoitin `app/xlsx.php`).
- **Tekstit:** uudet avaimet suomeksi ja ruotsiksi (2063 avainta molemmissa, 0 puutetta). SETUP.md, BACKUP.md ja README.md päivitetty.

## 1.2.13

Asetukset → Yleiset selkeämmäksi profiilien kanssa ja pieniä korjauksia. Ei tietokantamuutoksia (skeema 16).

- **Yleiset-sivu jaettu kahteen osaan:** "Yhteiset asetukset" (kieli, aikavyöhyke, teema, hintojen syöttötapa, ALV, pääsivun tekstit, ominaisuudet) ja "Profiilin [nimi] tiedot" (laskuttajan nimi ja logo, tuntihinta, maksuehto, laskuttajan ja maksutapojen tiedot, varaosakate). Lomake on edelleen yksi, ja yksi Tallenna-palkki tallentaa kaiken. Aiemmin yhteiset ja profiilikohtaiset kentät olivat sekaisin.
- **Sanasto yhtenäistetty:** "firma", "yritys" ja "korjaamo" korvattu sanalla "laskuttaja" kohdissa, joissa tarkoitetaan laskun lähettäjää (kenttien nimet, profiilien tekstit, sähköpostin vastausosoitteen ohje, virheilmoitus, asennuksen kenttä). Ruotsissa vastaavasti "fakturautställare".
- **Ruotsinkielinen yhteenveto README:hen** englanninkielisen viereen.
- **Korjaus (julkaisuzip):** GitHubin julkaisun asennuspaketti ei sisältänyt `.htaccess`-tiedostoa, vaikka se on repossa. Workflow ottaa sen nyt mukaan.
- **Tekstit:** uudet avaimet suomeksi ja ruotsiksi (1983 avainta molemmissa, 0 puutetta). SETUP.md:n Asetukset-taulukko päivitetty.

## 1.2.12

Pieni käytettävyyskorjaus profiileihin. Ei tietokantamuutoksia (skeema 16).

- **Profiilin valitsin pois ylätunnisteesta:** aktiivinen profiili vaihdetaan vain kohdassa Asetukset → Profiilit (ylin ruutu). Ylätunniste näyttää edelleen aktiivisen profiilin nimen ja logon. Poistettu käyttämätön valitsimen teksti ja tyyli (`layout.profile_aria`, `.profile-switch`).
- **Tekstit:** profiilien ohjetekstit ja SETUP.md/README.md päivitetty vastaamaan tätä (suomi ja ruotsi).

## 1.2.11

Profiilit ja yhtenäinen kelluva Tallenna-palkki. **Tietokannan skeema päivittyy 15 → 16** ensimmäisellä avauksella (ohjelma ottaa ensin turvakopion `.pre-migration-15-to-16-<aika>.sqlite3`). Ota oma varmuuskopio ennen päivitystä; päivityksen jälkeen kantaa ei voi käyttää vanhalla ohjelmaversiolla.

- **Profiilit (uusi):** samalle autokannalle voi luoda useita laskuttajaprofiileja (oletusnimet "Profiili A", "Profiili B", nimen voi vaihtaa). Autot, asiakkaat ja huollot ovat yhteisiä. Jokaisella profiililla on oma yrityksen nimi, Y-tunnus, osoite, sähköposti, puhelin, logo, tilitiedot (IBAN, BIC, Vipps), tuntihinta, maksuaika, varaosien katelisä, laskun asetukset ja pankkiviivakoodi sekä omat sähköpostiasetukset (SMTP, lähettäjä, vastausosoite, kopio itselle).
- **Aktiivisen profiilin valinta:** Asetukset → Profiilit -välilehden ylimmässä ruudussa näkyy käytössä oleva profiili ja valitsin sen vaihtamiseen (sen alla profiilien nimet, poisto ja lisäys), lisäksi ylätunnisteen valitsin (näkyy, kun profiileja on useita). Valinta muistetaan selaimessa/laitteessa evästeellä (`ah_profile`). Ylätunnisteen nimi ja logo seuraavat profiilia.
- **Laskut:** numerosarja on yhteinen. Uusi lasku muistaa profiilin, jolla se luotiin, ja näyttää, tulostuu, PDF:nä ja sähköpostina aina oman profiilinsa tiedoilla (myös oman profiilin SMTP-tunnuksilla), vaikka toinen profiili olisi valittuna. Kaikki profiilit näkevät kaikki laskut; Laskut-listassa näkyy laskuttaja, kun profiileja on useita. Profiilin poisto ei poista laskuja (viimeistä profiilia ei voi poistaa).
- **Y-tunnus ei ole pakollinen:** puuttuva Y-tunnus on vain neutraali huomautus eikä näy laskulla. ALV-rivit näkyvät kuten ennenkin.
- **Yhteiset asetukset:** ALV-prosentti ja hintojen syöttötapa (verollinen/verraton) ovat edelleen kaikille profiileille yhteisiä, koska varaston hankintahinnat riippuvat niistä. Samoin kieli, aikavyöhyke, teema, ominaisuusvalinnat ja varmuuskopioasetukset.
- **Migraatio 15 → 16:** nykyiset yritys-, logo-, lasku- ja sähköpostiasetukset siirtyvät ensimmäiseen profiiliin ("Profiili A") ja kaikki vanhat laskut liitetään siihen; ulkoasu ja laskut näyttävät ennallaan.
- **Varmuuskopio ja palautus:** skeemojen 12–15 varmuuskopiot (SQLite ja täysi ZIP, myös 1.2.10:n manifestillinen ZIP) kelpaavat edelleen ja päivittyvät heti skeemaan 16. Täysi ZIP sisältää kaikkien profiilien logot, ja palautuksen kuvatarkistus kattaa ne.
- **Kelluva Tallenna-palkki kaikkialla:** sama palkki (tallennusnappi ja teksti "Tallentamattomia muutoksia") on nyt Kirjaa huolto -lomakkeessa, huolto-ohjelman ja auton lomakkeissa, laskun muokkauksessa, asiakkaan muokkauksessa ja Asetuksissa. Teksti ilmestyy vasta, kun lomakkeella on tallentamattomia muutoksia; selain varoittaa sivulta poistumisesta, jos muutoksia on tallentamatta. Ohjelman omat (ei-käyttäjän) kenttäpäivitykset eivät merkitse lomaketta muuttuneeksi.
- **Tekstit:** uudet avaimet suomeksi ja ruotsiksi (1978 avainta molemmissa, 0 puutetta).
- **Dokumentit:** SETUP.md (skeema 16, profiilit-osio, asetusten välilehdet), BACKUP.md ja README.md päivitetty.
- **Tarkistukset:** oikean tietokannan kopion migraatio 15 → 16, ketjupäivitys 12 → 16 (turvakopiot kaikista vaiheista), 1.2.10:n SQLite- ja ZIP-varmuuskopion palautus uuteen versioon, Playwright-kierros (profiilin lisäys, kaksi eri logoa, B-profiilin lasku, lasku näyttää ja lähtee B:n tiedoilla A:n ollessa aktiivinen, varmuuskopio + palautus, profiilin poisto), suomi- ja ruotsikierros ilman PHP-virheitä.

## 1.2.10

- **Täyden varmuuskopion manifesti otettu käyttöön:** täysi ZIP sisältää nyt `backup-manifest.json`-tiedoston (ohjelma- ja skeemaversio, tietokannan ja jokaisen tiedoston SHA-256). Palautus tarkistaa sen ennen kuin mitään korvataan ja hylkää rikkoutuneen tai muokatun paketin selkeällä virheellä. Aiemmin tiivisteet laskettiin, mutta manifestia ei koskaan kirjoitettu ZIPiin, joten tarkistus ei ollut käytössä. Vanhat manifestittomat ZIPit palautuvat edelleen. Testattu: ehjä ZIP, muokattu tiedosto, rikottu tietokanta, tuntematon manifest-versio, manifestiton ZIP ja vanha ZIP, jossa on `.htaccess`.
- **Juuren `.htaccess` ei kuulu varmuuskopioon:** se on palvelinkohtainen (Apache), joten täysi ZIP ei enää ota sitä mukaan eikä palautus koske siihen. Aiemmin koodi otti sen mukaan, vaikka ohje kertoi toisin. Kansioiden omat `.htaccess`-tiedostot säilyvät.
- **SETUP.md:** `app/db.php`:n kuvaus korjattu (hyväksyy skeemat 12–14 ja `migrate.php` päivittää ne versioon 15, ei "vain 12"). Backup-ohjeisiin lisätty manifest, `.htaccess`-käytäntö ja huomautus, että varmuuskopio sisältää SMTP-salasanan selkokielisenä (BACKUP.md:ssä sama).

## 1.2.9

- **Dokumentaatio:** README:n laskukuvat (lasku ja PDF-lasku) kuvattu uudelleen, koska niissä näkyi vielä MobilePay (nyt Vipps). SETUP.md:n suojaustestin kuvaus päivitetty vastaamaan uutta kahden tason testiä.
- **Korjaus: Asetukset-sivu jäi tyhjäksi (kehitysversio):** suojaustestin selainkoodissa oli kirjaimellinen `<?php`-merkkijono, jonka PHP tulkitsi uuden PHP-lohkon alkuksi ja sivu katkesi jäsennysvirheeseen (`unexpected single-quoted string`) heti otsakkeen jälkeen. Merkkijono muodostetaan nyt koodista (`String.fromCharCode(60)`), eikä yhdessäkään näkymässä ole enää `<?`-merkintää skriptin merkkijonoissa.
- **Suojaustesti kevyemmäksi:** sivun avaus tarkistaa automaattisesti vain 2–3 kriittistä tiedostoa (tietokanta ja `app/db.php`), pyynnöt kulkevat yksi kerrallaan sekunnin välein ja testi pysähtyy heti, jos palvelin vastaa 429/503/509. Laaja tarkistus (turvakopiot, `app/`, `views/`, `lang/`, `.md`) ajetaan vasta painikkeesta, jotta palvelimen tunkeutumisesto ei estä käyttäjän IP-osoitetta.
- **MobilePay → Vipps:** MobilePayn uusi nimi Vipps näkyy nyt asetuksissa, laskun näytöllä, tulosteessa ja PDF-laskussa sekä README:ssa. Vain näkyvät tekstit vaihtuivat; tietokannan kentät ja vanhojen laskujen tiedot ovat ennallaan, eikä tietokantamuutosta tarvita.
- **Laajempi suojaustesti:** Asetusten automaattinen testi tarkistaa nyt tietokannan lisäksi turvakopiot (`.pre-…`), edustavat tiedostot `app/`-, `views/`- ja `lang/`-kansioista, `.md`- ja `.htaccess`-tiedostot sekä yhden kuvan `kuvat/`-kansiosta, ja luettelee nimeltä ne tiedostot, jotka latautuvat selaimella. PHP-tiedosto katsotaan paljastuneeksi, jos vastauksessa on `<?php` tai vastaus ei ole HTML-sivu. Onnistuneessa testissä näytetään tarkistettujen tiedostojen määrä.
- **Sisäiset tiedostot eivät aukea suoraan selaimella:** jokainen `app/`-, `views/`- ja `lang/`-tiedosto vastaa nyt HTTP 403, jos sen avaa suoraan osoitteella (esim. `/app/db.php`), ja vain `index.php`:n kautta ladattuna se toimii. Suoja toimii millä tahansa palvelimella ilman Nginx- tai `.htaccess`-sääntöjä. Tietokannan, turvakopioiden ja `.md`-tiedostojen suoraan latautuminen pitää edelleen estää palvelimen säännöillä tai siirtämällä tietokanta web-juuren ulkopuolelle.
- **Suojaustesti on nyt hidas ja vähäpyyntöinen:** testi tekee noin kymmenen pyyntöä yksi kerrallaan sekunnin välein (aiemmin kymmeniä kerralla), tarkistaa kustakin kansiosta yhden edustavan tiedoston (`app/db.php`, `views/car.php`, `lang/fi/mail.php`), tietokannan, turvakopiot ja `CHANGELOG.md`:n, eikä sen virhe voi estää Asetusten näkymistä. Jos palvelin vastaa 429/503 (kuormitus- tai bottisuoja), testi lopettaa heti. Syy: moni pyyntö kerralla voi laukaista palvelimen kuormitussuojan ja lukita sivun käyttäjältä.
- **Suojaustesti:** lukitustiedosto ei enää aiheuta varoitusta (se on tyhjä). Ohje- ja asetustiedostot (`.md`, `.htaccess`) eivät enää tee varoitusta, vaan testi mainitsee ne huomautuksena: ne eivät sisällä salaista tietoa, mutta paljastavat ohjelmaversion, ja `.md`-tiedostot voi poistaa palvelimelta.
- **Ohje:** SETUP.md:n Nginx-säännöt saivat rivin `location ~ /\.ht { deny all; }`, ja suojaustestin kuvaus päivitettiin.

## 1.2.8

Huoltosivun sähköpostiin voi liittää huoltokuvat. Ei tietokantamuutoksia (skeema 15).

- **Huoltokuvat huoltosivun sähköpostissa:** huoltosivun lähetyslomakkeessa on valinta **Liitä huoltokuvat viestiin**, kun huollolla on kuvia (oletuksena päällä). Kuvat upotetaan viestiin kuvateksteineen (HTML-viesti, `multipart/related`). Kuvista käytetään web-kokoista versiota; jos kuvien yhteiskoko ylittää noin 6 Mt, loput lähetetään pienempinä pikkukuvina, jotta viesti ei kasva liian suureksi.
- **Sähköpostin rakenne:** sähköpostin rakentaja (`mailBuild`) tukee nyt upotettuja kuvia (`cid:`).
- **Dokumentaatio:** SETUP.md päivitetty.

## 1.2.7

Vanhojen omistajatietojen poisto ja tietokannan siivous. **Tietokannan skeema päivittyy 14 → 15** ensimmäisellä avauksella (ohjelma ottaa ensin turvakopion `.pre-migration-14-to-15-<aika>.sqlite3` tietokannan viereen). Ota silti oma varmuuskopio ennen päivitystä.

- **Auton vanhat omistajakentät poistettu:** auton lomakkeilta (uusi auto, auton tiedot), "Vanhan auton sisäiset asiakastiedot" -osio ja "Luo asiakkaaksi" -toiminto, hausta, vienneistä (Excel: "Vanha omistaja" -sarakkeet), tietojen tarkistuksesta ("asiakkaaseen kytkemätön auto") ja laskun luonnista. Asiakastiedot hoituvat jatkossa vain asiakasrekisterin, omistushistorian ja huoltojen asiakaskopioiden kautta.
- **Tietokannan siirto 14 → 15:** jos autolla oli vanha omistajateksti mutta ei asiakaslinkkiä, siitä luodaan asiakas asiakasrekisteriin (huomautus "Luotu auton vanhoista asiakastiedoista"; yritykseksi, jos Y-tunnus tai Oy/Oyj/Ab/Ky/Tmi-pääte), asiakas kytketään autoon ja omistushistoriaan tulee rivi. Saman nimen ja yhteystietojen autot saavat saman asiakkaan. Sen jälkeen sarakkeet `cars.owner`, `customer_address`, `customer_email`, `customer_phone` ja `customer_business_id` poistetaan. Jos SQLite on vanhempi kuin 3.35 eikä sarakkeita voi poistaa, ne jäävät käyttämättömiksi eikä siitä ole haittaa.
- **Muu vanha kökkö siivottu:** tarpeettomat vanhat asetusavaimet (`auth_legacy_setup`, `migration_060_service_types`, `migration_070_item_profiles`, `migration_077_feature_flags`, `migration_0822_part_compatibility`, `feature_0824_belt_inspections`, `use_mode`) ja tietojen tarkistuksen vanhat ohituskuittaukset poistetaan kannasta.
- **Uutta: huoltosivun lähetys sähköpostilla:** jokaisen huollon kohdalla autosivun huoltohistoriassa on painike **✉ Lähetä huoltosivu sähköpostilla**. Viestin perään liitetään huoltosivu (tehdyt työt, osat, vaihtovälit, työaika, mekaanikko ja huomautukset) sekä HTML- että tekstimuodossa, jotta asiakas näkee tarkasti, mitä huollossa tehtiin. Vastaanottajaksi ehdotetaan huollon asiakaskopion sähköpostia (tai auton nykyisen asiakkaan), otsikko ja viesti ovat muokattavissa. Hintoja ja omia kustannuksia ei lähetetä. Käyttää samoja sähköpostiasetuksia kuin laskun lähetys.
- **Auton lista:** autot järjestetään nykyisen asiakkaan nimen mukaan.
- **Varmuuskopio:** skeemojen 12, 13 ja 14 varmuuskopiot kelpaavat edelleen palautukseen ja päivittyvät heti skeemaan 15.
- **Korjaus:** skeemasiirto 13 → 14 kirjoittaa nyt oman skeemaversionsa (14) eikä uusinta, jotta ketjutettu päivitys 12 → 15 etenee oikein.
- **Dokumentaatio:** README:n kuvakaappaukset päivitetty uuteen ulkoasuun (autosivun välilehdet, uusi laskun ulkoasu).

## 1.2.6

Autosivun avautumisasetusten ja mobiilinäkymän hienosäätö. Ei tietokantamuutoksia (skeema 14).

- **Huoltohistoria:** viimeisin huolto ei enää avaudu oletuksena isoksi; kaikki huollot ovat aluksi suljettuina ja avautuvat napauttamalla.
- **Huolto-ohjelma ja vaihtovälit:** osio avautuu nyt heti kokonaan auki (aiemmin se oli suljettuna).
- **Asiakas-välilehti:** Auton omistushistoria avautuu suoraan auki.
- **Auton tiedot -välilehti:** auton tiedot ja "Vanhan auton sisäiset asiakastiedot" -osio avautuvat suoraan auki. Auton poisto jätettiin tarkoituksella suljetuksi, ettei sitä paineta vahingossa.
- **Korjaus (mobiili):** Huolto-ohjelman "Käytössä"-valintaruutu oli puhelimen korttinäkymässä valtavan kokoinen. Taulukoiden valintaruudut (myös laskun muokkauksen "Poista rivi") pysyvät nyt normaalikokoisina.

## 1.2.5

Laskujen korjaaminen ja autosivun välilehdet. Ei tietokantamuutoksia (skeema 14).

- **Lasku takaisin luonnostilaan:** lähetetyn, maksetun tai hyvitetyn laskun voi palauttaa luonnokseksi laskun sivun painikkeella **↩ Palauta luonnokseksi (korjausta varten)** tai Tila-valinnasta. Luonnosta voi muokata (rivit, päivämäärät, asiakas, lisätieto) ja sen voi lähettää uudelleen. Laskunumero ja viitenumero säilyvät. Aiemmin tilaa ei voinut palauttaa taaksepäin.
- **Tilan vaihto vapaasti myös taaksepäin:** esim. virheellinen "maksettu" voidaan palauttaa tilaan "lähetetty". Taaksepäin mentäessä ohjelma kysyy varmistuksen ja nollaa myöhempien tilojen aikaleimat (luonnos nollaa lähetys-, maksu- ja hyvitysajan); eteenpäin mentäessä puuttuvat aikaleimat täytetään.
- **Korjattu lasku sähköpostilla:** jos aiemmin sähköpostilla lähetetty lasku on palautettu luonnokseksi, lähetyslomakkeen otsikoksi ja viestiksi ehdotetaan "Korjattu lasku …" -tekstiä, jossa kerrotaan, että lasku korvaa aiemmin lähetetyn. Otsikkoa ja viestiä voi muokata ennen lähetystä.
- **Autosivun välilehdet:** autosivu on jaettu välilehtiin samaan tapaan kuin Asetukset: **Yleiskatsaus** (kilometrit ja huoltotilanne), **Kirjaa huolto**, **Huoltohistoria**, **Huolto-ohjelma**, **Varaosat**, **Asiakas** (jos asiakasosio on käytössä) ja **Auton tiedot** (myös auton poisto). Vain valittu välilehti näytetään, joten sivu ei ole enää kymmeniä näyttöjä pitkä. Välilehtipalkki pysyy näkyvissä vieritettäessä. Huollon muokkaus avaa suoraan **Kirjaa huolto** -välilehden, ja osoitteet muotoa `?car=N#historia` avaavat oikean välilehden. Aiempi pikanapit-palkki korvautui välilehtipalkilla.
- **Laskuluonnoksen ilmoitus:** luonnoksen vihjeteksti kertoo nyt myös, että luonnosta voi muokata suoraan.
- **Ohje:** SETUP.md päivitetty (laskun korjaus, autosivun välilehdet).

## 1.2.4

Laaja versio: laskun muokkaus ja sähköpostitus, PDF-lasku, haku, favicon, varmuuskopiomuistutus sekä joukko korjauksia ja käytettävyysparannuksia. **Tietokannan skeema päivittyy 13 → 14** ensimmäisellä avauksella (ohjelma ottaa ensin turvakopion `.pre-migration-13-to-14-<aika>.sqlite3`). Ota oma varmuuskopio ennen päivitystä. Kirjautumisen lukitus on ennallaan.

### Uutta
- **Laskuluonnoksen muokkaus:** luonnoslaskun rivejä (kuvaus, määrä, yksikkö, hinta, ALV), päivämääriä, asiakkaan tietoja (nimi, osoite, sähköposti, Y-tunnus) ja lisätietoa voi muokata, kunnes lasku on merkitty lähetetyksi. Rivejä voi lisätä ja poistaa; alennuksen voi lisätä negatiivisena rivinä. Laskunumero ja viitenumero eivät muutu. Tallennus on yksi tietokantatapahtuma ja siinä on muokkausristiriidan tarkistus.
- **Laskun lisätietokenttä:** vapaa teksti tulostuu laskulle ja PDF:ään taulukon alle.
- **Lasku sähköpostilla:** laskun sivulta voi lähettää laskun asiakkaalle (enintään 5 vastaanottajaa, muokattava otsikko ja viesti, PDF-liite valinnaisena). Viestiin tulee valmiiksi summa, eräpäivä, tilinumero ja viitenumero. Lähetyksen voi samalla merkitä laskun lähetetyksi; laskulle tallentuu lähetysaika ja vastaanottajat.
- **Sähköpostiasetukset (Asetukset → Sähköposti):** lähetystavaksi voi valita **oman SMTP-palvelimen** (palvelin, portti, salaus SSL/STARTTLS/ei, käyttäjätunnus ja salasana, palvelimen varmenteen tarkistus; pikavalinnat Gmail, Outlook ja SSL-portti 465) tai **palvelimen oman lähetyksen** (PHP `mail()`). Lisäksi lähettäjän osoite ja nimi, vastausosoite ja piilokopio itselle. **Testiviesti**-painike näyttää palvelimen virheilmoituksen selkokielisenä. Ohjelmassa on oma SMTP-asiakas (ei ulkoisia kirjastoja); AUTH PLAIN ja LOGIN tuettu.
- **Lasku PDF-tiedostona:** **Lataa PDF** -painike luo laskun PDF:n suoraan palvelimella (oma PDF-kirjoitin, ei kirjastoja) logon, rivien, tilisiirtolomakkeen ja viivakoodin kanssa.
- **Laskujen Excel-vienti:** Laskut-sivulle **📊 Excel** (kaikki laskut rivitietoineen).
- **Yleishaku:** valikon hakukenttä ja sivu `?view=search` hakevat autoista (rekisterinumero, merkki, malli, VIN), asiakkaista, laskuista (numero, viite, asiakas), huolloista ja varaosista.
- **Favicon yrityksen logosta:** selaimen välilehden kuvake tehdään automaattisesti ladatusta logosta (`?favicon=1`); ilman logoa käytetään ohjelman oletuskuvaketta.
- **Muistutus varmuuskopiosta (vain ylläpitäjälle):** jos varmuuskopiosta on yli 30 päivää (tai sitä ei ole koskaan otettu), yläreunassa näkyy ilmoitus. Sen voi sulkea kuukaudeksi ruksilla **Älä muistuta kuukauteen** tai ottamalla varmuuskopion. Asetuksissa näkyy viimeisimmän varmuuskopion aika.
- **Aikavyöhyke:** Asetukset → Yleiset → Aikavyöhyke (oletus Europe/Helsinki); päivämäärät ja aikaleimat noudattavat sitä.
- **`.htaccess` mukana:** zip sisältää valmiin `.htaccess`-tiedoston, joka estää tietokannan, lukitus- ja turvakopiotiedostojen sekä ohjelman sisäisten kansioiden suoran latauksen Apachella. Asetuksissa on selaimessa ajettava testi, joka yrittää ladata tietokannan ja varoittaa, jos suoja ei toimi.

### Korjaukset
- **Tilisiirtolomakkeen viesti-kenttä:** kun laskulla on viitenumero, viesti-kenttä jätetään tyhjäksi (pankit eivät salli viestiä ja viitettä yhtä aikaa).
- **Viitenumero tallennetaan laskulle** laskua luotaessa (skeema 14), joten viite ei muutu, vaikka laskunumerointi myöhemmin muuttuisi. Vanhoille laskuille viite lasketaan migraatiossa.
- **Maksulomake vain avoimille laskuille:** tilisiirtolomake ja viivakoodi näytetään ja tulostetaan vain luonnos- ja lähetetty-tilan laskuille, ei maksetuille eikä hyvitetyille.
- **Kuvien suunta (EXIF):** puhelimella otetut kuvat näkyivät esikatselussa ja pienennetyissä versioissa väärin päin; pienennetyt kuvat kääntyvät nyt EXIF-tiedon mukaan. Vanhat väärin päin olevat pienennökset poistetaan migraatiossa ja luodaan tarvittaessa uudelleen.
- **IBAN-, BIC- ja sähköpostitarkistus asetuksissa:** IBAN tarkistetaan mod-97-tarkisteella (Suomen IBAN 18 merkkiä), BIC ja sähköpostiosoitteet muodon mukaan, ja virheelliset arvot hylätään selkeällä ilmoituksella.
- **Vastausosoite:** laskun sähköpostissa asetuksiin tallennettu vastausosoite ohittaa korjaamon osoitteen (vain jos vastausosoite on tyhjä, käytetään yrityksen sähköpostia).
- **Ohjelmatiedoston kommentti:** `index.php`:n alun vanhentunut kommentti korjattu.

### Käytettävyys
- **Kenttien nimet:** nimeämättömille lomakekentille lisätään ruudunlukijaa varten nimi automaattisesti (aria-label).
- **Siirry sisältöön** -linkki näppäimistökäyttäjille ja sisältöalue `<main>`.
- **Auton sivun pikavalikko** pysyy näkyvissä vieritettäessä (sticky) puhelimella.
- **Isommat kosketuskohteet** puhelimella (painikkeet, valikot, valintaruudut).

### Ei tässä versiossa
Hyvityslasku, huoltomuistutukset ja erääntyneiden laskujen muistutukset eivät kuulu tähän versioon. Kirjautumisen lukitus on ennallaan.

## 1.2.3

Pieni korjaus laskutulosteeseen. Ei tietokantamuutoksia (skeema 13).

- **Laskun tila pois tulosteesta:** laskun tila (Luonnos, Lähetetty, Maksettu …) ei enää tulostu laskulle eikä PDF:ään, koska se on ohjelman sisäinen tieto eikä kuulu asiakkaalle. Tila näkyy ja vaihtuu edelleen laskun omalla sivulla ja laskulistassa. Laskun tietolohko on yhden rivin lyhyempi.
- **README:** laskun PDF-esimerkkikuva päivitetty (ei tila-riviä).

## 1.2.2

Pieni ulkoasukorjaus laskutulosteeseen. Ei tietokantamuutoksia (skeema 13).

- **Työ / ajoneuvo -rivin harmaa pohja:** pohja on tummennettu (vaaleanharmaa #dcdcdc), jotta se erottuu paperilla selvemmin, ja sille on asetettu tulostusväri "exact". Näin pohja tulostuu myös silloin, kun selaimen tulostusasetuksissa "Taustagrafiikka" ei ole valittuna.

## 1.2.1

Korjausversio. Ei tietokantamuutoksia (skeema 13).

- **Korjaus:** työtunnin yksikkö näkyi laskulla (näyttö ja tuloste) tekstinä `vocab.unit.h` (esim. "1,50 vocab.unit.h") versioissa 1.1.0 ja 1.2.0. Yksikön "h" nimi puuttui kielitiedostoista; lisätty suomeksi ja ruotsiksi (`vocab.unit.h`). Löytyi esimerkkilaskua tehdessä.
- **Tarkistus:** kaikkien tietokannan koodien (toimenpiteet, huoltotyypit, yksiköt, laskun tilat, ryhmät) näyttönimet on tarkistettu molemmista kielitiedostoista; muita puuttuvia ei löytynyt.
- **README:** laskun esimerkkikuvat (näyttö ja PDF-tuloste) on tehty uudella laskupohjalla.

## 1.2.0

Laskun tulostus uudistettu: kompakti laskupohja, suomalainen tilisiirtolomake ja pankkiviivakoodi. Ei tietokantamuutoksia (skeema 13); päivitys vain kopioimalla tiedostot vanhojen päälle.

- **Uusi laskupohja:** logo ja laskutettavan tiedot vasemmalla, laskun tiedot (laskunumero, päiväys, maksuaika, eräpäivä, viitenumero, tila) oikealla, työ ja ajoneuvo vaaleanharmaalla rivillä, laskurivit, yhteissummat ja MobilePay rinnakkain sekä korjaamon tiedot pienellä alareunassa.
- **Tilisiirtolomake:** kaksikielinen (suomi / ruotsi) lomake laskun alareunassa. Lomake asettuu aina viimeisen sivun alareunaan; pitkä lasku jakautuu kahdelle sivulle, taulukon otsikkorivi toistuu.
- **Pankkiviivakoodi (versio 4):** Code 128 -viivakoodi lomakkeen alla ja laskun näytöllä, kun laskuttajan IBAN on suomalainen. Piirretään ilman ulkoisia kirjastoja. Asetus: Asetukset → Yleiset → Pankkiviivakoodi laskulla (oletuksena päällä).
- **Alatunniste:** SQLite-koon viereen tietokannan versio ja kuvahakemiston koko.
- **Kielet:** uudet tekstit suomeksi ja ruotsiksi.
- Yksityiskohtaiset muutokset ovat esiversioiden 1.2.0-alpha.1 ja alpha.2 kohdissa.

## 1.2.0-alpha.2

Esiversio, joka ei ole erillisenä julkaisuna GitHubissa; muutokset sisältyvät versioon 1.2.0. Laskun tulostus uudistettu esimerkkimallin pohjalta. Ei tietokantamuutoksia (skeema 13).

- **Uusi laskupohja (tuloste):** yläosassa logo (tai korjaamon nimi, jos logoa ei ole) ja laskutettavan tiedot vasemmalla, otsikko "Lasku" ja laskun tiedot oikealla (laskunumero, päiväys, maksuaika päivinä, eräpäivä, viitenumero, tila). Sen alla yksi rivi työstä ja ajoneuvosta, laskurivit ja alareunassa korjaamon tiedot pienellä (yritys, osoite, Y-tunnus, puhelin, sähköposti; tyhjät kentät jätetään pois). Isot kehykset ja erillinen "Laskutettava / Työ" -ruudut poistuivat, jolloin lasku vie vähemmän tilaa.
- **Yhteissummat ja MobilePay rinnakkain:** Veroton yhteensä / ALV / Maksettavaa on oikealla ja MobilePay-ruutu vasemmalla samalla rivillä (aiemmin allekkain).
- **Lomake sivun alareunaan:** tilisiirtolomake ja viivakoodi asettuvat aina viimeisen sivun alareunaan. Pieni apuskripti mittaa sivun pituuden ja lisää tyhjää tilaa lomakkeen yläpuolelle; pitkällä laskulla lomake on siis toisen sivun alareunassa eikä sivun ylälaidassa. Jos selaimen skripti ei ole käytössä, lomake tulee sisällön perään.
- **Lomakkeen pieni korjaus:** vasemman reunan otsikko "Saajan tilinumero / Mottagarens kontonummer" ei enää leikkaudu.
- **Kielet:** uudet tekstit suomeksi ja ruotsiksi (1 747 tekstiä per kieli); ruotsiksi mm. "Betalningstid", "Referensnummer", "Företag", "FO-nummer".
- **Tarkistukset:** laskutuloste testattu kolmella laskulla (2 riviä, 5 riviä ja 35 riviä): lyhyet laskut mahtuvat yhdelle sivulle ja pitkä lasku jakautuu kahdelle sivulle lomake viimeisen sivun alareunassa, taulukon otsikkorivi toistuu. Kaikki muut sivut, tulosteet ja Excel-viennit ovat samat kuin versiossa 1.2.0-alpha.1 (suomi ja ruotsi). Viivakoodi luettiin PDF:stä lukijakirjastolla.

## 1.2.0-alpha.1

Esiversio, joka ei ole erillisenä julkaisuna GitHubissa; muutokset sisältyvät versioon 1.2.0. Laskun tulostus saa suomalaisen tilisiirtolomakkeen ja pankkiviivakoodin. Ei tietokantamuutoksia (skeema 13), joten varmuuskopiot ja päivitys toimivat kuten ennen.

- **Pankkiviivakoodi (versio 4):** laskun näytölle ja tulosteeseen piirtyy Code 128 -viivakoodi (54 numeroa: versio, IBAN, summa, viite, eräpäivä). Se piirretään itse SVG:nä (`code128cSvg()`, `invoiceBarcodeDigits()` tiedostossa `app/invoices.php`), joten ulkoisia kirjastoja ei tarvita. Koodi näkyy myös vanhoilla laskuilla, koska se lasketaan laskun omista tiedoista. Koodia ei piirretä, jos laskuttajan IBAN ei ole suomalainen, viitettä ei voi muodostaa tai summa on alle 0,01 € tai vähintään 1 000 000 €.
- **Asetus:** Asetukset → Yleiset → laskuttajan tiedot → **Pankkiviivakoodi laskulla** (oletuksena päällä, myös vanhoissa asennuksissa, joissa asetusta ei vielä ole).
- **Tilisiirtolomake laskutulosteessa:** tulosteen alareunassa on tilisiirtolomake (saajan tilinumero IBAN ja BIC, saaja, maksaja, allekirjoitus, viite, eräpäivä, summa, viesti ja pankkiviivakoodi). Lomakkeen kiinteät tekstit ovat kaksikielisiä (suomi / ruotsi) kummallakin kielellä. Lomake näytetään, kun laskulla on IBAN. Pankkisiirron tiedot (IBAN, viite, eräpäivä) eivät enää toistu erillisessä ruudussa; MobilePay-ruutu säilyy ja on tiivistetty yhdelle riville.
- **Tulosteen asettelu:** lomake asettuu sivun alareunaan. Tulosteen rivi- ja ruutuvälejä on tiivistetty, jotta tavallinen lasku (noin 5–6 riviä) mahtuu lomakkeineen yhdelle A4-sivulle; pidempi lasku siirtää lomakkeen viimeisen sivun alareunaan.
- **Alatunniste:** SQLite-tiedoston koon viereen on lisätty tietokannan versio (esim. `tietokanta v13`) ja kuvahakemiston koko (`kuvat 12,3 Mt`). Kuvahakemiston koko lasketaan korkeintaan kerran minuutissa istunnossa.
- **Kielet:** uudet tekstit suomeksi ja ruotsiksi (1 739 tekstiä per kieli).
- **Tarkistukset:** viivakoodi luettiin lukijakirjastolla sekä kuvasta että PDF-tulosteesta (300 dpi) ja sisältö täsmäsi laskettuun 54 numeroon (kaksi testilaskua ja kaksi esimerkkiä). Vertailussa muut 35 sivua, tulostetta ja Excel-vientiä (suomi ja ruotsi) ovat samat kuin versiossa 1.1.0; erot ovat vain laskun näyttö ja tuloste, asetukset ja alatunniste. Asetuksen päälle/pois, ei-suomalainen IBAN ja puuttuva IBAN tarkistettu.
- **Muistettavaa:** viivakoodin luku on testattu lukijakirjastolla; testaa se vielä oikealla pankkisovelluksella tulostetusta laskusta.

## 1.1.0

Monikielisyys: ohjelma toimii suomeksi ja ruotsiksi (svenska). Kieli valitaan asennuksessa, järjestelmän oletuskieli vaihdetaan Asetuksissa ja jokainen käyttäjä voi valita oman kielensä Oma tili -sivulla. Tietokannan skeema päivittyy versiosta 12 versioon 13 automaattisesti (turvakopio otetaan ensin). Alla yhteenveto; tarkemmat tiedot ovat esiversioiden (1.1.0-alpha.1 … alpha.3) kohdissa.

- **Ruotsi ja kielivalinnat:** `lang/sv/` (1 721 tekstiä), järjestelmän oletuskieli, käyttäjäkohtainen kieli, kielen vaihto kirjautumis- ja käyttöönottosivulla. Uuden kielen voi lisätä kopioimalla `lang/fi/`.
- **Kielitiedostot:** kaikki käyttäjälle näkyvät tekstit ovat kielitiedostoissa (`lang/<kieli>/*.php`, `app/i18n.php`); suomenkielinen ulkoasu on ennallaan.
- **Kielineutraali tietokanta:** toimenpiteet, huoltotyypit, yksiköt, laskun tilat ja ohjelman omat merkinnät tallentuvat englanninkielisinä koodeina ja näytetään lukijan kielellä. Itse kirjoitetut tekstit eivät käänny.
- **Uudet valmiit huoltokohteet:** Ilmastointihuolto ja Vararenkaan / renkaanpaikkaussarjan tarkastus. Päällekkäisten nimien esto estää omaa kohdetta saamasta valmiin kohteen nimeä missä tahansa kielessä.
- **Korjauksia:** täyden ZIP-palautuksen jälkeinen PHP-välimuistiongelma, huollon tallennus tyhjällä otsikolla ja koodien vuotaminen käyttäjälle (laskun tulostus, alkusaldo, yksikkövalinnat).
- **Asennuspaketti:** julkaisun lataus-zip sisältää nyt `lang/`-kansion, mutta ei enää `docs/`-kuvia eikä `.github/`-kansiota. Varmuuskopion palautus ei vaadi `docs/`-kansiota.
- **Päivitys versiosta 1.0.x:** ota ensin SQLite-varmuuskopio, kopioi uudet tiedostot vanhojen päälle (muista `lang/`) ja avaa ohjelma; tietokanta päivittyy itsestään.

## 1.1.0-alpha.3

Esiversio, joka ei ole erillisenä julkaisuna GitHubissa; muutokset sisältyvät versioon 1.1.0. Vaihe 3/3 monikielisyyteen: ruotsin kieli ja kielen valinta asennuksessa, asetuksissa ja käyttäjäkohtaisesti. Suomenkielinen toiminta, tulosteet ja Excel-viennit ovat ennallaan. Tietokannan skeema on edelleen 13 (ei tietokantamuutoksia).

- **Ruotsi (svenska):** uusi `lang/sv/`-kansio (22 tiedostoa, 1 721 tekstiä, samat avaimet kuin suomessa). Ruotsinkielinen käyttöliittymä, valmiiden huoltokohteiden ja ryhmien nimet, laskut, tulosteet, Excel-viennit (välilehtien nimet enintään 31 merkkiä), selaimen tekstit ja virheilmoitukset. Ruotsalaisia viitenumeroita tai markkinakohtaisia erityispiirteitä ei ole: kohderyhmä on Suomen ruotsinkieliset. Päivämäärät, lukumuodot ja lajittelu pysyvät suomalaisina.
- **Järjestelmän oletuskieli:** valitaan asennuksessa (ehdotus tulee selaimen `Accept-Language`-otsikosta) ja vaihdetaan Asetukset → Yleiset → Kieli. Tallentuu asetukseen `language`. Virheellinen kielikoodi hylätään ja vanha kieli säilyy.
- **Oma kieli käyttäjälle:** sivulla Oma tili voi valita oman kielen tai "järjestelmän oletus". Tallentuu asetukseen `user_lang_<käyttäjän id>` (ei skeemamuutosta); tyhjä valinta poistaa rivin, ja käyttäjän poisto poistaa myös hänen kielirivinsä. Toiminto on kaikkien roolien (katselija, tallentaja, ylläpitäjä) käytössä ja kirjautuu käyttäjähallinnan tapahtumalokiin ("Oman kielen muutos"); tapahtuman nimi näytetään lukijan kielellä.
- **Kirjautumis- ja käyttöönottosivu:** kielen voi vaihtaa sivun linkeistä (`?lang=sv`); valinta pysyy istunnossa. Käyttöönotossa kieli on lomakkeen ensimmäinen kenttä ja vaihtaa sivun kielen heti. Linkkejä näytetään vain, kun kieliä on useampi kuin yksi.
- **Uudet kielifunktiot:** `i18nLanguageName()`, `i18nLanguageOptions()`, `i18nValidLanguage()`, `i18nFromBrowser()` (`app/i18n.php`). Uuden kielen voi lisätä pelkästään kopioimalla `lang/fi/` kansioksi `lang/<kieli>/` ja kääntämällä; kieli ilmestyy valintoihin itsestään.
- **Varmuuskopiointi ja palautus ruotsiksi:** vahvistussana on kielikohtainen (suomeksi PALAUTA, ruotsiksi ÅTERSTÄLL); isot ja pienet kirjaimet eivät ratkaise. Käyttäjän ja järjestelmän kielivalinnat ovat kannassa mukana, joten ne siirtyvät varmuuskopion mukana.
- **Kielitiedostojen tarkistus:** ruotsin kielitiedostoista tarkistettiin avainten, muuttujien (`{nimi}`), HTML-tagien ja merkkikoodausten vastaavuus suomeen nähden (ei yhtään eroa); Y-tunnus on ruotsiksi FO-nummer ("företags- och organisationsnummer").
- **Muistettavaa:** huollon otsikko, jos jätät sen tyhjäksi, ja laskurivin "Työ:"-etuliite tallentuvat sillä kielellä, joka on käytössä tallennushetkellä (suunnitteluratkaisu: ne ovat tallennettua tekstiä, ei koodeja). Itse kirjoitetut tekstit eivät käänny. Valmiiden huoltokohteiden nimet, toimenpiteet, yksiköt, laskun tilat ja ohjelman omat merkinnät (esim. varaston alkusaldo) näytetään aina lukijan kielellä.
- **Tarkistukset:** suomenkielinen ulkoasu (40 sivua, tulostetta ja Excel-vientiä oikean kannan kopiolla) samanlainen kuin 1.1.0-alpha.2; ainoat erot ovat uudet kielivalinnat Asetuksissa ja Oma tili -sivulla. Ruotsinkielinen sivukierros (35 sivua ja 5 Excel-vientiä) ilman PHP-virheitä eikä suomenkielisiä ohjelmatekstejä (jäljellä vain omaa dataasi). Kirjoitusvirrat ruotsiksi (huolto tyhjällä otsikolla, laskun tilat, oma huoltokohde, kaksoiskappaleiden esto suomen- ja ruotsinkielisillä vakionimillä, yksiköt, mekaanikko, hyväksytyt poikkeamat, uusi auto) ja kielivalintojen testit (asennus, kirjautumissivu, oletuskieli, oma kieli, käyttäjän poisto, virheelliset arvot, palautus ruotsiksi) onnistuivat.
- **Dokumentaatio:** `SETUP.md` (tiedostorakenne `lang/sv/`, kielen valinta käyttöönotossa ja asetuksissa, uuden kielen lisääminen) ja `README.md` päivitetty. Versio 1.1.0-alpha.3.

## 1.1.0-alpha.2

Esiversio, joka ei ole erillisenä julkaisuna GitHubissa; muutokset sisältyvät versioon 1.1.0. Vaihe 2/3 monikielisyyteen: tietokantaan tallennetut vakioarvot ovat kielineutraaleja englanninkielisiä koodeja, ja ne näytetään kielitiedoston kautta. Ohjelma näyttää suomeksi saman kuin ennen (poikkeus: alla "Oma" → "Valmis"). Tietokannan skeemaversio on nyt 13; vanha kanta (skeema 12) päivittyy automaattisesti.

- **Koodit tietokannassa:** toimenpiteet (`replaced`, `done`, `inspected`, `repaired`, `cleaned`, `added`), huoltotyypit (`scheduled`, `repair`, `inspection`, `tyres`, `other`), yksiköt (`pcs`, `l`, `set`, `pack`, `h`), laskun tilat (`draft`, `sent`, `paid`, `credited`) ja huoltokohteiden ryhmät (`engine`, `interior`, `other`, `chassis`, `driveline`, `electrical`, `climate`). Näyttönimet ovat tiedostossa `lang/fi/vocab.php`, ja koodista nimeen muuntavat funktiot ovat uudessa tiedostossa `app/vocab.php`. Käyttäjän itse kirjoittama ryhmä tai yksikkö säilyy sellaisenaan; jos kirjoitettu nimi vastaa jonkin kielen valmista nimeä, se muuttuu koodiksi.
- **Valmiit huoltokohteet:** valmiin kohteen nimi tulee kielitiedostosta (`item.<tunniste>`) ja tietokannan `label` on tyhjä, kun käytössä on oletusnimi. Käsin muutettu nimi tallentuu sellaisenaan. Oma kohde näyttää aina kirjoitetun nimen.
- **Ohjelman omat merkinnät:** varaston alkusaldo, saldokorjaus, alkukilometrit, hyväksytty poikkeama ja varaston automaattinen lisäys tallentuvat koodeina (`@initial_balance`, `@stock_correction`, `@initial_km`, `@accepted_deviation`, `@auto_added`) ja näytetään kielellä. Mekaanikon "Muu" on `@other`; etusivun oletusotsikko ja -alaotsikko ovat `@default`. Laskurivin "Työ: …"-etuliite, varaston palautusmerkintä ja huollon tyhjästä otsikosta syntyvä oletusotsikko tallentuvat tekstinä sillä kielellä, joka oli käytössä tallennushetkellä.
- **Uudet valmiit huoltokohteet:** "Ilmastointihuolto" (`ac_service`, ryhmä Ilmastointi) ja "Vararenkaan / renkaanpaikkaussarjan tarkastus" (`spare_tyre_kit`, ryhmä Alusta). Aiemmin itse lisätyt, samannimiset kohteet muutetaan valmiiksi kohteiksi niin, että historia, huoltovälit ja kohteen omat asetukset säilyvät ("Oma"-merkki muuttuu merkiksi "Valmis"). Uudet valmiit kohteet, joita kannassa ei ollut, lisätään käyttämättöminä.
- **Päällekkäisten nimien esto:** uutta omaa huoltokohdetta ei voi lisätä nimellä, joka on jonkin valmiin kohteen nimi missä tahansa kielessä. Virheilmoitus neuvoo ottamaan valmiin kohteen käyttöön kohdeluettelosta.
- **Tietojen tarkistus:** tarkistuksen löydösten tunnisteet ovat kielineutraaleja (esim. `service-no-km-<id>`), joten hyväksytyt poikkeamat säilyvät kielen vaihtuessa. Asetuksissa hyväksyttyjen poikkeamien otsikko ja kuvaus päivitetään nykyisellä kielellä.
- **Tietokannan päivitys (skeema 12 → 13):** `app/migrate.php`. Ohjelma ottaa ensin turvakopion `.pre-migration-12-to-13-<aika>.sqlite3` tietokannan viereen (jos kopiointi epäonnistuu, mitään ei muuteta), ajaa päivityksen yhdessä tapahtumassa ja tarkistaa vierasavaimet ennen vahvistusta; virheessä kaikki perutaan. Päivitys muuntaa vanhat tekstiarvot koodeiksi, tunnistaa valmiit kohteet ja siirtää hyväksytyt poikkeamat uusiin tunnisteisiin. Taulujen rakenne ei muutu (vain oletusarvot).
- **Varmuuskopio ja palautus:** skeemaversion 12 varmuuskopio (SQLite tai täysi ZIP) kelpaa palautukseen ja päivittyy heti. Palautuksen tarkistus ei muuta tarkistettavaa kantaa. `.pre-migration-*` -tiedostot jäävät pois täydestä ZIP:stä ja siivotaan 30 päivän jälkeen samalla tavalla kuin `.pre-restore-*`.
- **Korjaus (löytyi testissä):** täyden ZIP-palautuksen jälkeen PHP:n koodivälimuisti saattoi ajaa muutaman sekunnin vanhaa koodia uutta kantaa vasten; esimerkiksi vanhempaan versioon palattaessa kanta ehti päivittyä skeemaan 13. Palautus tyhjentää nyt koodivälimuistin (`opcache_reset()`).
- **Korjaus (löytyi testissä):** huollon tallennus tyhjällä otsikolla tallensi otsikoksi huoltotyypin koodin (esim. `repair`); nyt otsikoksi tulee huoltotyypin nimi.
- **Korjaus (löytyi testissä):** yksikön ja toimenpiteen koodit eivät saa näkyä käyttäjälle (laskun tulostuksen tila, auton sivun alkusaldomerkintä ja yksikkövalinnat korjattu).
- **Dokumentaatio:** `SETUP.md` (tiedostorakenne, päivitysohje, `.pre-migration-*` palvelinsääntöihin) ja `BACKUP.md` päivitetty.
- **Tarkistukset:** 116 sivua, tulostetta ja Excel-vientiä (3 käyttäjäroolia) samat kuin versiossa 1.1.0-alpha.1 (ainoat erot: asetusten "Oma" → "Valmis" ja tietojen tarkistuksen tunnisteet); 182 lomaketoimintoa antavat samat ilmoitukset; oikean tietokannan kopiolla päivitys, kirjoitusvirrat, vieraskielinen (keksitty testikieli) kierros, uusi asennus ja palautukset (SQLite ja täysi ZIP, skeema 12 ja 13, myös paluu vanhaan versioon) testattu.
- **Muistettavaa:** huollon otsikko ja hinta- ja kuittitekstit, jotka olet kirjoittanut itse, pysyvät sellaisinaan, eikä niitä käännetä. Kielivalinta ja ruotsi tulivat versiossa 1.1.0-alpha.3.

## 1.1.0-alpha.1

Esiversio, joka ei ole erillisenä julkaisuna GitHubissa; muutokset sisältyvät versioon 1.1.0. Vaihe 1/3 monikielisyyteen: kaikki käyttäjälle näkyvät tekstit on siirretty kielitiedostoihin. Ohjelman toiminta ja tulostus suomeksi ovat ennallaan.

- **Kielitiedostot:** uusi `lang/fi/`-kansio (21 tiedostoa, 1 641 tekstiä) ja `app/i18n.php` (`t('avain')`; selaimessa `tt('js.avain')`). Tekstit ovat avain => teksti -taulukoita, ja tekstien muuttujat ovat muotoa `{nimi}`. Puuttuva käännös haetaan suomesta. Kieli on asetus `language` (oletus `fi`); valinta käyttöliittymästä tulee vaiheessa 3.
- **Mikä ei vielä ole kielitiedostoissa (vaihe 2):** tietokantaan tallennetut vakioarvot (laskun tilat, huoltotoimenpiteet, yksiköt, huoltotyypit, huoltokohteiden oletusnimet ja osiot, tallennetut muistiinpanot). Päivämäärä- ja lukumuodot sekä kuukausien nimien käyttö kuuluvat vaiheeseen 3.
- **Asennuspaketti ja GitHub erilleen:** asennuspaketti ei enää sisällä `docs/`-kuvia eikä `.github/`-kansiota (ne ovat vain GitHub-koodivarastossa). Varmuuskopion palautus ei vaadi `docs/`-kansiota; testattu palauttamalla täysi varmuuskopio kevyeen asennukseen. Release-työnkulku (`.github/workflows/release.yml`) rakentaa saman kevyen paketin.
- **Varmuuskopio:** `lang/` on ohjelman hallitsemien kansioiden joukossa. Palautus vaatii `lang/fi/layout.php`-tiedoston vain, jos varmuuskopion ohjelmaversio käyttää kielitiedostoja (vanhat varmuuskopiot palautuvat ennallaan).
- **Koodin pienet muutokset:** `<html lang>` tulee aktiivisesta kielestä; huoltohinnan "veroton"-osan tunnistus ei enää perustu tekstiin (`servicePriceParts()`); `index.php`:n ympäristötarkistuksen viesti lataa kielitiedoston itse, koska se ajetaan ennen muuta latausta.
- **Tarkistukset:** 116 sivua, tulostetta ja Excel-vientiä (3 käyttäjäroolia) tavu tavulta samat kuin versiossa 1.0.6; 182 lomaketoimintoa (virheet, onnistumiset, oikeudet) antavat samat ilmoitukset. Ei tietokantamuutoksia (skeema 12).

## 1.0.6

- **Automaattinen GitHub-julkaisu:** uusi `.github/workflows/release.yml`. Kun `main`-haaraan viedään uusi versio (`APP_VERSION` tiedostossa `index.php`), GitHub luo itse julkaisun `vX.Y.Z`, rakentaa lataus-zipin (ilman tietokantaa) ja liittää siihen kyseisen version muutoslokin. Jo olemassa olevaa julkaisua ei luoda uudelleen. Työnkulun voi ajaa myös käsin Actions-välilehdeltä.
- Ohjelman toiminta ei muutu. Versio 1.0.6, ei tietokantamuutoksia (skeema 12).

## 1.0.5

Siivous: kaikki viittaukset ennen julkaisua käytettyihin 0.x-kehitysversioihin poistettu.

- **SETUP.md:** poistettu maininta "versiossa 0.8.46-dev" (lataus-järjestyksen selitys).
- **Käyttöliittymän tekstit:** laskujen yhteenvedon ohjeteksti ja tietokannan liian vanhan skeeman virheilmoitus eivät enää nimeä vanhoja versioita.
- **Lähdekoodin kommentit** (`index.php`, `app/`, `assets/`): poistettu versiotunnisteet kuten "0.8.55:".
- Ohjelman toiminta ei muutu. Versio 1.0.5, ei tietokantamuutoksia (skeema 12).

## 1.0.4

Dokumentaatiopäivitys; ohjelman toiminta ei muutu.

- **README.md:** uusi osio "Toimii puhelimella ja tietokoneella" (mekaanikko voi kirjata huollon ja ottaa kuvat työn ohessa puhelimella), maininta ominaisuuslistassa ja englanninkielisessä yhteenvedossa sekä mobiilikuvakaappaus (`docs/screenshots/mobiili.png`: huoltotilanne, huoltolomake, kuvien lisäys ja työajastin).
- Versio 1.0.4. Ei tietokantamuutoksia (skeema 12).

## 1.0.3

- **Korjaus:** varastosivun "⚠️ N varoitusrajalla" -merkin teksti oli tummalla tummaa taustaa vasten (selaimen oletusväri painikkeelle). Merkki käyttää nyt teeman tekstiväriä (`assets/`-tyylitiedosto, `.badge-btn`).
- **README.md:** kuvakaappauksiin lisätty huoltotilanteen tuloste, huoltolomake varastoehdotuksineen, varaosavarasto sekä lasku näytöllä ja PDF-tulosteena (`docs/screenshots/`). Kuvat on otettu kuvitteellisesta esimerkkikorjaamosta.
- Versio 1.0.3. Ei tietokantamuutoksia (skeema 12).

## 1.0.2

Dokumentaatiopäivitys; ohjelman toiminta ei muutu.

- **README.md:** kuvakaappauksiin lisätty "Huoltotilanne ja ennuste" -näkymä (`docs/screenshots/huoltotilanne.png`), jossa näkyvät ennakkovaroitus, jäljellä olevat kilometrit ja päivät sekä arvioitu huoltopäivä. Kuva on otettu kuvitteellisesta esimerkkikorjaamosta.
- Versio 1.0.2. Ei tietokantamuutoksia (skeema 12).

## 1.0.1

Dokumentaatiopäivitys; ohjelman toiminta ei muutu.

- **README.md:** lisätty osio "Kuvakaappauksia" kolmella kuvalla (`docs/screenshots/`: etusivu, auton sivu, huoltohistoria). Kuvat on otettu kuvitteellisesta esimerkkikorjaamosta (keksityt autot, nimet ja rekisterinumerot); niissä ei ole oikeita henkilö- tai ajoneuvotietoja.
- **Palautus:** `docs/` lisätty palautuksen hallinnoimiin kansioihin (`BACKUP_MANAGED_DIRS`), jotta täyden ZIP:n palautus ei ilmoita kuvia ohitetuiksi. Sinne palautetaan vain kuvia (`.png`, `.jpg`, `.jpeg`, `.webp`) ja `.md`-ohjeita, ei koskaan ajettavaa koodia (sama periaate kuin `kuvat/`-kansiossa).
- `SETUP.md` ja `BACKUP.md`: tiedostopuu ja päivitysohje mainitsevat `docs/`-kansion.
- Versio 1.0.1. Ei tietokantamuutoksia (skeema 12).

## 1.0.0 – ensimmäinen julkinen julkaisu

Ohjelma julkaistu avoimena lähdekoodina (GNU AGPL v3): https://github.com/oh6kw/autonhuolto

Ennen julkaisua ohjelmaa kehitettiin versioina 0.x. Sen historia on arkistoitu eikä kuulu tähän julkiseen muutoshistoriaan. Versio 1.0.0 sisältää seuraavat ominaisuudet.

- **Autot ja kilometrit:** autojen tiedot, mittarilukemahistoria, vanhojen mittarilukemien lisäys päivämäärällä ja ristiriitojen tarkistus sekä ajomääräarvio.
- **Huolto:** kohdekohtaiset huoltovälit, huoltotilanne ja erääntymisennusteet, huoltohistoria kuvineen, mekaanikot ja työajastin.
- **Varaosat ja varasto:** varaosamuistio ja moniautosopivuus, varastosaldot ja -tapahtumat, inventointilista ja varaston tiedot -tuloste, hankintahinnat verottomana tai verollisena (ALV-muunnos vaihdettaessa).
- **Asiakkaat ja laskut:** asiakkaat, auton omistushistoria, laskut MobilePay-tiedoin sekä jakso- ja kuukausiyhteenvedot.
- **Tulosteet ja viennit:** tulosteet / PDF-näkymät ja Excel-viennit (auto, kaikki autot, varasto; hinnat ALV 0 % ja sis. ALV).
- **Käyttäjät ja turvallisuus:** roolit (Ylläpitäjä, Tallentaja, Katselija), kirjautumisen rajoitukset, CSRF-suojaus, tapahtumaloki. Ei hätäpalautuskoodia: suositus on vähintään kaksi ylläpitäjää, ja salasanan voi nollata myös palvelimelta (`SETUP.md` kohta 7.1).
- **Varmuuskopiot:** SQLite- ja täysi ZIP-varmuuskopio (versio tiedoston nimessä), palautus selaimesta turvakopioineen, kuvat/-suojaus ja versiotarkistus.
- **Ohjeet ja lisenssi:** `README.md`, `SETUP.md` (asennus Apache/Nginx, käyttöohje, varmuuskopiointi, päivitys, vianhaku), `BACKUP.md`, `SECURITY.md` ja `LICENSE`.
- Ei ulkoisia kirjastoja. Vaatii PHP 8.2+, `pdo_sqlite` ja `mbstring` (suositus: `zip`, `gd`).
