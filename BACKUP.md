# Autonhuolto – varmuuskopiointi ja palautus

Yleisohje asennuksesta, käytöstä ja varmuuskopioinnista on tiedostossa `SETUP.md`. Tämä tiedosto on varmuuskopioinnin tekninen tiivistelmä.

## Varmuuskopiotyypit
- **Kevyt ZIP**: ohjelmatiedostot ja tietokanta ilman kuvia (`manifest.images = excluded`). Palautus säilyttää palvelimella jo olevat kuvat ja hyväksyy kuvalinkit, kun kuvat ovat paikallaan.
- **Vain kuvat (ZIP)**: `kuvat/`-kansion kuvat ja `images-manifest.json` tarkistussummineen. Palautus lisää/korvaa kuvat, ei poista mitään eikä koske tietokantaan.
- **SQLite-backup**: pelkkä tietokanta käyttäjineen ja oikeuksineen. Pieni ja nopea; ota säännöllisesti.
- **Täysi ZIP**: koko sovelluskansio (ohjelmatiedostot, alihakemistot, kuvat) sekä tietokanta. Sopii siirtoon uudelle palvelimelle.

Molemmat löytyvät kohdasta Asetukset → Backup & Restore.

## Palautus uuteen kansioon (käsin)
1. Pura ZIP kansioon.
2. Varmista, että `index.php`, `app/`, `assets/`, `views/`, `kuvat/` ja `autohuolto.sqlite3` ovat samassa juurikansiossa.
3. Aseta tietokannalle `chmod 600 autohuolto.sqlite3`.
4. Avaa kansio selaimella.

Erillistä käyttöönottokoodia ei tarvita. Backupin käyttäjät ja oikeudet tulevat mukana.

## Tietokannan nimi
Tietokanta on aina `autohuolto.sqlite3` sovelluskansiossa (tai ympäristömuuttujan `AUTOHUOLTO_DB_PATH` osoittama tiedosto). Aseta sille `chmod 600`.

## Vanhan asennuksen päivitys
Ota ensin kopio tietokannasta. Kopioi sitten uudet `index.php`, `app/`, `assets/`, `views/`, `lang/`, `CHANGELOG.md`, `SETUP.md`, `BACKUP.md`, `README.md`, `LICENSE` ja `SECURITY.md` vanhojen päälle; tietokantaa ja `kuvat/`-kansiota ei kosketa. Tietokanta voi olla skeemaversiota 12, 13, 14 tai 15: vanhemmat päivitetään automaattisesti ensimmäisellä avauksella (ohjelma ottaa ensin turvakopion `.pre-migration-<vanha>-to-<uusi>-*`). Zipin `.htaccess` kannattaa kopioida mukaan, jos sinulla ei ole omaa. Päivityksen jälkeen kantaa ei voi käyttää vanhalla ohjelmaversiolla.

## Palautus käyttöliittymästä
Backup & Restore → Palauta varmuuskopio.

Huomaa: palautus ei ole täysi peilikuva. ZIP:stä kirjoitetaan vain ohjelman omat tiedostot (ks. alla), ja muita kansion tiedostoja ei poisteta eikä ylikirjoiteta. SQLite-palautus korvaa koko tietokannan, joten käyttäjät, salasanatiivisteet ja oikeudet tulevat varmuuskopiosta.

- **SQLite-tiedosto** palauttaa tietokannan käyttäjineen. Sovellustiedostoihin ja kuviin ei kosketa.
- **Täysi ZIP** palauttaa tietokannan ja ohjelman omat tiedostot (`index.php`, `app/`, `assets/`, `views/`, `kuvat/`, `docs/`, `CHANGELOG.md`, `SETUP.md`, `BACKUP.md`, `README.md`, `LICENSE`, `SECURITY.md`, `.gitignore`). Muita kansion tiedostoja (esim. oma `.htaccess`) ei kirjoiteta eikä poisteta; juuren `.htaccess` ei myöskään tule mukaan varmuuskopioon, koska se on palvelinkohtainen. ZIPin `backup-manifest.json` sisältää kannan ja tiedostojen SHA-256-tiivisteet, ja palautus tarkistaa ne ennen kuin mitään korvataan (vanhat manifestittomat ZIPit kelpaavat edelleen). Varmuuskopio sisältää SMTP-salasanan selkokielisenä: säilytä tiedostot turvallisesti. Kansioon `kuvat/` palautetaan vain kuvia.
- Skeemaversion 12, 13, 14, 15 ja 16 varmuuskopio (versiot 1.0.x–1.2.13) kelpaa palautukseen: kanta päivitetään skeemaan 17 heti palautuksen jälkeen, eikä palautus tarvitse `docs/`-kansiota. Skeemaa 17 uudempaa varmuuskopiota ei palauteta. Juurikansioon jääneet `*.zip`-tiedostot eivät tule mukaan varmuuskopioon. Täysi ZIP sisältää kaikkien profiilien logot (`kuvat/`).
- Täyden ZIP-palautuksen jälkeen ohjelma tyhjentää PHP:n koodivälimuistin, jotta seuraava pyyntö käyttää palautettuja tiedostoja.
- Palautus tekee ensin turvakopion nykyisestä tilanteesta (`.pre-restore-*`) ja päättää kaikki kirjautumisistunnot. Yli 30 päivää vanhat turvakopiot siivotaan automaattisesti seuraavan onnistuneen palautuksen yhteydessä.
- Jos palautus epäonnistuu, vanha tila palautetaan ja virheilmoitus kertoo syyn. Palautus myös tarkistaa ennen muutoksia, että ZIPissä ovat kaikki tiedostot, joita sen `index.php` tarvitsee.

## Tiedostojen oikeudet
Palautuksessa jo olemassa olevien tiedostojen oikeudet säilyvät. Uudet ohjelmatiedostot saavat 0644 ja kansiot 0755. Jos jokin `assets/`-tiedosto antaa palvelimella 403-virheen aiemman palautuksen jäljiltä, aseta `chmod 644 assets/*` ja `chmod 755 assets app`.
