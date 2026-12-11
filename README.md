# Bridge Wertungsportal -> DeWIS

Ersetzt die SOAP-Schnittstelle von DeWIS und kommuniziert mit der REST-Schnittstelle des Wertungsportals.

## Dokumentation

* [Wertungsarchiv](docs/wertungsarchiv.md) — **ab 2.0.0, im Bau:** ELOBASE, DeWIS und
  Wertungsportal in einer eigenen Datenbank; Einrichten, Import, Entscheidungen
* [Insert-Tags mit Wertungsdaten](docs/insert-tags.md) — `{{dwz::…}}`, `{{elo::…}}`,
  `{{ftitel::…}}` und `{{verein::…}}` mit der NU-Nummer (früher Helper-Bundle mit DeWIS-ID)
* [Adressen der Frontend-Seiten](docs/frontend-adressen.md) — Karteikarte, Verein, Verband,
  Turnier: Aufbau der Adressen, Suffix, alte Verweise, Unterschiede zwischen Contao 4.13 und 5
* [Zugang zur Schnittstelle: zwei Kennungen](docs/zugang.md) — Anmeldung per OAuth2 für
  Turniere und Personen und (seit 1.46.0) für die DWZ-Liste: Einstellungen, Tokendateien,
  Verhalten vor und nach der Umstellung bei nu, Zip-Downloads
* [Wertungsreferenten](docs/referenten.md) — Zuständigkeit je Verband, Funktions-E-Mail, Kontaktdaten
  aus der Adressverwaltung (contao-adressen-bundle); Frontend-Modul „Wertungsreferenten (Tabelle)"
* [Foto ändern, Logo/Infos ändern](docs/aenderungen.md) — Formulare mit Dateianhang für angemeldete
  Mitglieder, an den DSB-Admin; ersetzen „Foto senden" und „Logo senden"
* [Mitgliedergruppe für DSB-Mitglieder](docs/mitgliedergruppe.md) — Abgleich der
  Contao-Mitglieder mit dem Spielerbestand nach jedem Spieler-Import und monatlich, auch als Befehl mit `--dry-run`
* [Reklamationen zu den DWZ-Daten](docs/reklamationen.md) — Formular in einer Lightbox für angemeldete
  Mitglieder, an den Wertungsreferenten der Ansicht oder den DSB-Admin, mit Backend-Modul
* [Beispielskript für eigene Anwendungen](docs/oauth2-beispiel.md) — eine eigenständige
  PHP-Klasse samt fünf Beispielen, ohne Contao und ohne Composer; gedacht zur Weitergabe
  an Vereine, Verbände und andere Umsysteme
* [Turnierseiten: Nichtmitglieder und Erwartungswerte](docs/turnierseiten.md) — warum
  Nichtmitglieder keine neue DWZ bekommen, woher ihre Eingangswertung stammt und wie der
  Erwartungswert je Partie im Spielberichtsbogen zustande kommt
* [Alte Turniercodes aus DeWIS](docs/turniercodes.md) — alte Verweise wie
  `C619-C05-WAM.html` leiten auf die neue Turnierseite weiter; „Erste Berechnung am" aus
  DeWIS; Übernahme mit `wertungsportal:turniercodes`
* [Vereinslisten-Schnittstelle](docs/vereinslisten-api.md) — Mitgliederlisten als
  JSON für Vereinswebsites: Abruf, Zugangsschlüssel, Verwaltung und Sperren
* [Verbände: Landesverbände, Bezirke, Kreise](docs/verbaende.md) — kommen seit 1.55.0 aus dem
  eigenen Endpunkt von nu (`/dwz/dwzliste/federations`); Rangfolge der Quellen, was nicht übernommen
  wird (Kreise in Württemberg), Zwischenspeicher
* [Zwischenspeicher gezielt leeren](docs/zwischenspeicher.md) — Backend-Modul, das
  die Cache-Einträge eines einzelnen Turniers, Spielers oder Vereins löscht
* [Rohdaten der Schnittstelle herunterladen](docs/rohdaten.md) — Backend-Modul, das
  die unveränderte Antwort einer Schnittstellenfunktion als JSON-Datei liefert
* [Turnierdaten nachts vorladen](docs/vorladen.md) — Cronjob, der Turnierdaten und
  Karteikarten in den Zwischenspeicher holt, damit nicht der erste Besucher wartet
* [Massenabfragen bremsen](docs/besucherbremse.md) — Höchstabrufe je Minute, Stunde und
  Tag; gebremste Besucher stehen mit Adresse, Browserkennung und Mitglied im Protokoll
* [Unmögliche Werte protokollieren](docs/auffaellige-werte.md) — Zahlen, die es nach dem
  Regelwerk nicht geben kann, mit Spieler und Turnier festhalten und an nu melden
* [Ranglisten](docs/ranglisten.md) — fertige Deutschland-Ranglisten nach DWZ und Elo,
  für andere Bundles abrufbar: Altersklasse, Geschlecht, geteilte Plätze, Verbandskürzel
* [DWZ-Dateien herunterladen und aufbereiten](docs/dwz-dateien.md) — die beiden
  Konsolenbefehle, die die früheren Cron-Skripte ersetzen (Aufruf beim Hoster umstellen!)
* [DWZ-Archiv-Suche](docs/dwz-archiv-suche.md) — Frontend-Modul, das die datierten DWZ-Dateien
  aus den Archivordnern nach Datum, Verband und Format findet, ohne Download-Elemente
* [Hintergrunddateien für Swiss-Chess](docs/swiss-chess.md) — LST und SWX aus der
  DWZ-Liste erzeugen, für Swiss-Chess 10 und für ältere Fassungen

## Voraussetzungen

Contao 4.13 oder 5, PHP 7.4 bis 8.4.

**Frank Binding**
