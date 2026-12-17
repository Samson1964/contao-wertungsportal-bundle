# contao-wertungsportal-bundle — Projektkontext für Claude

Contao-Bundle fuer **4.13 UND 5** (`schachbulle/contao-wertungsportal-bundle`, PHP 7.4-8.4),
das das DWZ-Wertungsportal
des Deutschen Schachbunds (nu/liga.nu-API) in Contao integriert: Frontend-Suchen (Spieler,
Verein, Verband, Turnier) und lokale Spiegel-Tabellen mit Backend-Verwaltung.
Nachfolger des alten contao-dewis-bundles; Migrationsstatus siehe TODO.md, Historie siehe CHANGELOG.md.

## REST-Schnittstelle

Dokumentation unter https://schachde-apps.liga.nu/dsbwertungsportal/apidocs/resources.html
(DSBPersonREST, DSBTournamentREST und DWZListeREST sind für das Wertungsportal relevant)

**Zwei Kennungen (ab 1.46.0), Doku `docs/zugang.md`:** Turniere und Personen (`/dwz/tournaments`,
`/dwz/persons`, Einstellungen `wertungsportal_clientID/_clientSecret/_scopeListe`, Scope
`dsb_tournament`) und die DWZ-Liste (`/dwz/dwzliste`, `wertungsportal_dwzliste_clientID/
_clientSecret/_scope`). Die DWZ-Liste war bis September 2026 frei; nu hat angekündigt, sie zu
schützen (am 22.09.2026 noch frei). Die Weiche ist `OAuth2Client::zugangFuer()`; Tokendatei,
Prozessspeicher (`$tokenSpeicher` & Co. sind nach Tokendatei geschlüsselt), Wartezeit und
Tokenprotokoll sind je Zugang getrennt. Gleiche Client-ID → Turnierzugang (ein Token).
**Übergangsregel:** Ist für die DWZ-Liste kein Token zu bekommen, wird ohne versucht; erst ein
401 wird zum `tokenfehler` (→ Notbetrieb). Eine so ohne Token gekommene Antwort trägt
`ohne_anmeldung` — daran erkennt `wertungsportal:token --pruefen` falsche Zugangsdaten, die sonst
erst beim Umstellen auffielen. Das Rohdaten-Modul kann das NICHT zeigen (es liefert bei 200 nur
die Datei). Zip-Downloads über `OAuth2Client::herunterladen()` (ersetzt `Helper::DownloadDatei`),
Adresse über `downloadAdresse()`. **Die echten Zugangsdaten nie in Code, Doku, Tests oder
Commit** — Tests laufen gegen `tests/Helper/NuSchnittstelleAttrappe.php` (php -S, Prozess-
isolation, eigenes TL_ROOT). **Scope der DWZ-Liste: `dwz_liste`** (nu-Support, am 23.09.2026
nachgereicht; `SCOPE_DWZLISTE` gilt als Vorgabe, wenn das Feld leer ist — ein Eintrag geht vor).
Turniere: `dsb_tournament`, dort keine Vorgabe. Ein LEERER Scope geht nicht mehr mit hinaus
(bis 1.45.1 ging `scope=` leer hinaus). Token-Endpunkt für beide:
`https://schachde-portal.liga.nu/rs/auth/token`. Der Scope geht seit 1.46.2 auch in die
**Erneuerung** mit (so die Anleitung von nu). Gleiche Client-ID für beide Zugänge: Dann muß der
Scope des Turnierzugangs BEIDE nennen (`dsb_tournament dwz_liste`) — `wertungsportal:token` warnt.

**Vorgaben von nu** (Anleitung „OAuth2-Zugriff auf das DSB-Wertungsportal", Stand 09/2026,
Zahlen in `docs/zugang.md`): Access Token 5 Minuten gültig (`TOKEN_LEBENSDAUER`, Rückfall wenn
`expires_in` fehlt); **höchstens 5 neue Token je Kennung in 30 Minuten**; nur der jüngste
Refresh-Token gilt; bei 401 erneuern und einmal wiederholen. Ein abgewiesener Tokenabruf kommt
als HTTP 403 mit einer Sammelmeldung für drei Ursachen (keine Freischaltung / Kontingent /
falscher Scope) — deshalb danach 30 Minuten Wartezeit (`TOKENSPERRE_KONTINGENT`), sonst 5
(`TOKENSPERRE`). Jede Erneuerung läuft unter der Dateisperre, auch die nach einem 401
(`erneuereNach401()`): Sonst erneuern parallele Aufrufe gleichzeitig, entwerten sich die
Refresh-Token und weichen auf `client_credentials` aus.

## Neue Funktionen 20.07.2026 (Upload + Livetest offen)

- **Blacklist**: tl_wertungsportal_persons hat blocked/grund/melder (analog tl_dwz_spi).
  Zentrale Prüfung `Helper::getBlacklist($nuIds)` (Bulk, Request-Cache) / `Helper::istGeblockt($id)`.
  Listen (Spielersuche, Vereinsliste, Verbandsrangliste) lassen gesperrte Zeilen weg;
  Karteikarte/eigenes Scoresheet zeigen neutrale Meldung („nicht verfügbar");
  Turniertabellen behalten die Zeile ohne Personenbezug (Name „gesperrt", keine Links).
- **Turnierergebnisse**: Rundenzahl = max(round) aus den Matches (nu-Metadaten falsch);
  Ergebnisse je Runde werden angehängt statt überschrieben (mehrere Partien je Runde),
  Template rendert alle Einträge einer Rundenzelle.
- **Altdaten-Übernahmen** (`Classes/AltdatenImport.php`, Ergebnis-Template be_wp_altdaten):
  WP | Vereine → „Altdaten übernehmen" (key=importDwzVer): altname/Logo/Homepage/Info aus
  tl_dwz_ver per VKZ; WP | Personen → „Bilder übernehmen" (key=importPhotos): Bild aus
  tl_dwz_spi per externeNr=dewisID. Beide füllen nur LEERE Zielfelder (idempotent).
  Frontend: Verein.php liest die neuen Club-Felder mit Fallback tl_dwz_ver; die
  Karteikarte nutzt das Personenbild mit Fallback tl_dwz_spi über die externeNr.
- **Karteikarte**: Verbandszugehörigkeiten je Mitgliedschaft (`Helper::getVerbandskette()`,
  Kette über clubs.federation aufwärts, DSB hart als Wurzel wie in der Verbandsnavigation);
  DWZ/Leistungs-Diagramm als serverseitiges SVG (`Karteikarte::erstelleDiagramm()`,
  kein Chart.js — der tote contaodewis-Verweis wurde aus dem Template entfernt).
  Die Kartei führt Turniere (`entries`) und Umstufungen (`upgrades`) in EINER Nummerierung;
  `AKT` bekommt der oberste Eintrag nur, wenn er eine DWZ ausweist (`Helper::DWZ()` gibt sonst
  eine LEERE Zeichenkette zurück — nicht `&nbsp;`). **Umstufungen ohne jede Wertungsangabe**
  (nu liefert dann nur referenceDate und name) fallen raus, sonst entsteht eine leere Zeile und
  die Nummerierung verschiebt sich: `Karteikarte::umstufungOhneWerte()`, ab 1.46.3. Aus der
  Spiegelung kommen dieselben Einträge mit `0` statt fehlender Felder.
- **CSV-Import**: tstamp der importierten Datensätze = Datum aus dem Dateinamen
  (JJJJMMTTHHIISS, Fallback Jetzt-Zeit); Importdaten überschreiben Bestand IMMER
  (kein tstamp-Vergleich). Regeln in TODO.md dokumentiert.
- Deployment: neue DB-Felder in persons (addImage, singleSRC, blocked, grund, melder)
  und clubs (altname, addImage, singleSRC, info, homepage) → contao:migrate/Install-Tool!
  Die beiden Übernahme-Operationen müssen einmalig manuell ausgeführt werden.

## Neue Funktionen 20.07.2026, Runde 2 (Upload + Livetest offen)

- **Diagramm-Ausbau** (`Karteikarte::erstelleDiagramm($punkte, $breite = 700)`):
  Leistungslücken (unter 5 Partien keine Leistung von nu) werden geschätzt —
  primär aus Turnierdaten (Gegnerschnitt + 800 × Score-Anteil − 400), Rest linear
  interpoliert; geschätzte Punkte hohl + Tooltip „(geschätzt)". Jahreslabels 45°
  gedreht. Bei >50 Turnieren: Karteikarte zeigt die letzten 50, Komplettdiagramm
  (Breite = 14px/Turnier, Legende links) im eigenen Overlay (Link darunter;
  CSS-Klassen dwz-diagramm-overlay* in public/css/default.css → assets:install).
- **WP | FIDE-Elo** (tl_wertungsportal_elo, BE_MOD wp-elo, WertungsportalEloModel):
  Feldbestand wie tl_dwz_elo (surname/prename/intent aus FIDE-„name" per Komma
  gesplittet), Indizes nur fideid/surname/published. Globale Operation
  „XML-Import" (key=importElo, `Classes/EloImport.php`, Template
  be_wp_eloimport): Chunk-Upload, Zip wird per Magic-Bytes erkannt und streamend
  entpackt, dann schrittweiser Import per Byte-Offset (Puffer-Parser auf
  '<player>'-Blöcke — exakt '<player>' matchen, sonst greift '<playerslist>'!),
  2000 Spieler/Schritt, Upsert per fideid (nur Änderungen schreiben, keine
  Löschung), elodate/tstamp = vom Client einmalig erzeugter Lauf-Timestamp.
  elodate ist vom Änderungsvergleich AUSGENOMMEN (wandert nur bei echten
  Änderungen mit), sonst würde jeder Folgelauf alle Zeilen updaten.
  Mit der echten players_list_xml.zip lokal verifiziert (20.07.2026): Eintrag
  players_list_xml_foa.xml, 835 MB XML, 1.887.095 Spieler in 945 Schritten
  fehlerfrei geparst (0 Skips/Duplikate/Kürzungen, Ø 0,03 s/Schritt Parsing).
  Zip-Upload empfohlen (~50 MB statt 835 MB); system/tmp braucht temporär ~900 MB.
- **FIDE-Anreicherung** liest jetzt tl_wertungsportal_elo (Helper::
  getFIDEDatenLokal/getFIDEDatenListe, API::getFIDE, Wertungsportal_Converter.php).
  WICHTIG: Ohne einmaligen XML-Import ist die neue Tabelle leer → Elo/Titel
  verschwinden aus den Frontend-Ausgaben, bis der Import gelaufen ist.
- **tl_dwz-DCAs entfernt** (9 dca- + 8 de-Sprachdateien) + BE_MOD dwz-*-Einträge:
  Das contao-dewis-bundle läuft übergangsweise PARALLEL und verwaltet die
  tl_dwz_*-Tabellen selbst. DwzSpiModel/DwzVerModel bleiben registriert
  (Altdaten-Übernahmen, Foto-/Logo-Fallbacks lesen die Tabellen weiter).
  Tote Helper::Blacklist() entfernt. ACHTUNG Deployment: die gelöschten Dateien
  müssen auf dem Server separat entfernt werden (Liste in TODO.md)!
- Deployment Runde 2: contao:migrate (tl_wertungsportal_elo) + assets:install.

## Struktur und Konventionen

- Namespace: `Schachbulle\ContaoWertungsportalBundle`, PSR-4 auf `src/` (composer.json).
  Models liegen in `src/Models` (Plural!), Frontend-Module in `src/Classes`, API/Logik in `src/Helper`.
- Die Module in `src/Classes` sind dünn (Parameter, API-Aufrufe, Fehler-Guards, Bilder,
  Template-Zuweisung); die Datenaufbereitung liegt in Formatter-Klassen in `src/Helper`
  (Konstruktor nimmt API-Result(s), `compile()` befüllt `$daten`, Zugriff per magischem
  `__get`): Spielersuche, Karteikarte, Vereinssuche, Vereinsliste, Verbandsnavigation,
  Verbandsrangliste, Turnierformular, Turniersuche, Scoresheet, Turnierergebnisse,
  Turnierauswertung.
- Die toten Archiv-Kopien `OAuth2Client_v1.php`/`_v2.php` wurden am 17.07.2026 lokal UND
  auf dem Server gelöscht. Aktiv ist nur `src/Helper/OAuth2Client.php`. Merkregel fürs
  Deployment: Das manuelle Ordner-Kopieren entfernt keine Dateien — gelöschte Dateien
  müssen auf dem Server separat entfernt werden.
- Contao-Ressourcen unter `src/Resources/contao/` (dca, languages/de + languages/en, templates, config).
- Sprachdateien: Deutsch ist Hauptsprache, Englisch als Fallback immer mitpflegen.
- Codestil Bestandscode: Tabs, Klammern auf eigener Zeile, FQCN statt use-Imports, `array()`-Syntax.
  Neuere Dateien (Models, neue DCAs) nutzen kurze Array-Syntax und 4 Leerzeichen — jeweils an die Datei anpassen.
- DCA-Konventionen für die `tl_wertungsportal_*`-Tabellen:
  - Immer Felder `id`, `tstamp`, `published` (toggle) und Buttons edit, copy, delete, toggle, show.
  - Parent-Tabellen mit Kindtabelle: Operationen `edit` (href `table=<kindtabelle>`) + `editheader`
    (`act=edit`, Werkzeug-Icon, steht an ERSTER Stelle) — NICHT die neuere `children`-Operation
    (kein children.svg in dieser 4.13-Installation).
  - Elternansichten (MODE_PARENT): `headerFields`, `disableGrouping => true` (keine Zwischenüberschriften),
    `child_record_callback` mit grauem Zusatztext in `<span class="wp-meta">`.
  - Operations-Icons (16x16) in `src/Resources/public/images/`: icon_vereine.png (Mitgliedschaften),
    history.png (Turnierhistorie), chart.png (Hochstufungen), rating2.png (DWZ-Auswertung), games.png (Partien).
  - Unveröffentlichte Datensätze werden per CSS `:has()` in `public/css/backend.css` rot dargestellt
    (reagiert live auf den Ajax-Toggler; Selektoren pro Backend-Modul do=wp-clubs/wp-persons/wp-tournaments).

## Tabellen und Models

| Tabelle | Model | Inhalt / Schlüssel |
|---|---|---|
| tl_wertungsportal_clubs | WertungsportalClubsModel | Vereine, Upsert per clubVkz |
| tl_wertungsportal_persons | WertungsportalPersonsModel | Personen, Upsert per uuid, Fallback nuLigaPersonId |
| tl_wertungsportal_persons_memberships | WertungsportalPersonsMembershipsModel | Kind von persons, Sync per pid+vkz, legt Vereine mit an |
| tl_wertungsportal_persons_tournaments | WertungsportalPersonsTournamentsModel | Turnierhistorie, Sync per pid+tournamentUuid, upsertEntry() |
| tl_wertungsportal_persons_upgrades | WertungsportalPersonsUpgradesModel | DWZ-Hochstufungen, Sync per pid+referenceDate+name |
| tl_wertungsportal_tournaments | WertungsportalTournamentsModel | Turniere zentral, Upsert per uuid |
| tl_wertungsportal_tournaments_evaluation | WertungsportalTournamentsEvaluationModel | DWZ-Auswertung (Spieler-DTOs), upsertPlayer() ist zentrale Drehscheibe |
| tl_wertungsportal_tournaments_matches | WertungsportalTournamentsMatchesModel | Partien, redundanzfrei nur white/blackPlayerUuid |

Registrierung (TL_MODELS, BE_MOD wp-clubs/wp-persons/wp-tournaments) in `src/Resources/contao/config/config.php`.

## Sync-Architektur (API.php)

Jeder API-Case in `Helper/API.php::getAPI()` ruft nach `callApiWithRefresh()` einen Abgleich auf:

- Spielerliste, Karteikarte, Vereinsliste, Verbandsliste → `syncPersons()` (Personen + Mitgliedschaften; Mitgliedschaften legen Vereine per VKZ mit an)
- Vereinsname, Verbaende → `syncClubs()`
- Karteikarte_Turniere (`/dwz/persons/{id}/history`) → `syncPersonHistory()` (Person, Mitgliedschaften, Turnierhistorie, Turniere, Hochstufungen)
- Turnierinfo, Turnierliste → `syncTournaments()`
- Turnierauswertung → `syncTournamentEvaluation()` (mit Löschung nicht mehr gemeldeter Spieler)
- Turnierergebnisse → `syncTournamentMatches()` (KEINE Löschung — paginiert)
- Spielberichtsbogen → `syncScoresheet()` (Upsert-only; keine eigene Tabelle)

`EvaluationModel::upsertPlayer()` aktualisiert dabei automatisch auch tl_wertungsportal_persons
(per nuLigaPersonId, nur Identitätsfelder) und die Turnierhistorie der Person.

WICHTIG: `autoQuery()` cached (24 h, `wertungsportal_cache`). Bei Cache-Treffer läuft KEIN Sync.
Fehlgeschlagene Abfragen (HTTP != 200) werden nicht gecached.

**Adressen (ab 1.42.0):** Pfad und Abfragezeichenkette aller dreizehn Funktionen (seit 1.55.0 mit
`Verbandsstruktur`) baut
`API::adresse($params)` — die einzige Stelle. `getAPI()` ruft sie und erledigt danach nur
noch den Abgleich. Die Adressen sind in `tests/Helper/ApiAdresseTest.php` festgehalten, bis
zum abschließenden `&` und zur Wahrheitsprüfung (Alter 0 = nicht angegeben); Pfadteile werden
kodiert. Wer eine Funktion ergänzt, trägt sie in `adresse()`, `endpunkte()` und
`Rohabfrage::FUNKTIONEN` ein — sonst schlägt ein Test fehl. Der Rohdaten-Download
(`Helper\Rohabfrage`, BE_MOD `wp-rohdaten`, `docs/rohdaten.md`) ruft `callApiWithRefresh()`
direkt auf: kein Cache, kein Abgleich, kein `BugfixVerbaende()`, keine Statistik.

## Örtlicher Datenbestand und Zugriffs-Log (ab 1.8.0)

`Helper/Lokal.php` beantwortet zwölf der dreizehn API-Funktionen aus den Spiegeltabellen
(nicht `Verbandsstruktur` — dafür hat `API::ergaenzeVerbaende()` eine eigene Rückfallebene)
— dritte Stufe nach dem Zwischenspeicher (Aufruf in `API::notdaten()`).
Reihenfolge: gültiger Cache → abgelaufener Cache → `Lokal::abfrage()` → Meldung.

- Jede Methode baut die Antwort **in der Feldform der Schnittstelle** (die
  Spaltennamen der Spiegeltabellen entsprechen ihr 1:1). Die Formatter im
  Frontend bleiben dadurch unberührt.
- Partien liegen redundanzfrei (nur Spieler-UUIDs); `partien()` führt sie mit
  der Auswertungstabelle zusammen. Fehlt ein Spieler dort, greift der in der
  Partie gespeicherte Name; eine Partie ohne Gegner bleibt `null`.
- **Laufzeitfalle Rangliste:** Mitgliedschaft per `EXISTS` (kein JOIN mit
  DISTINCT) und `ORDER BY p.rating DESC` OHNE zweiten Sortierschlüssel, sonst
  ist der Index (published, rating) für die Ordnung nutzlos und MySQL sortiert
  95.000 Zeilen nach (972 ms statt 72 ms). Gleichstand wird in PHP
  nachsortiert. Die Spalte `index` darf NICHT in einen DCA-Index — reserviertes
  MySQL-Wort.
- Reihenfolge der Platzhalter beachten: Personen-Bedingungen stehen vor dem
  EXISTS-Teil, das Vergleichsdatum der Mitgliedschaftsprüfung wird deshalb
  ANGEHÄNGT, nicht vorangestellt.
- Kein eigener Zwischenspeicher für örtliche Antworten (gemessen 0,2–72 ms;
  Begründung in TODO.md).

`Helper/Zugriffslog.php` schreibt bei eingeschalteter Einstellung
`wertungsportal_zugriffslog` je Abfrage eine CSV-Zeile nach `var/logs`
(eine Datei je Tag). Die Zeitnahme sitzt in `API::autoQuery` (Gesamtdauer) und
`OAuth2Client::callApiWithRefresh` (reiner Aufruf, statischer Zähler
`aufrufe()` unterscheidet „war bei der Schnittstelle" von „kam aus dem
Cache"). Enthält die IP — datenschutzrelevant.

## Notbetrieb ohne Schnittstelle (ab 1.7.0)

Zwei Einstellungen steuern das Verhalten bei nicht verfügbarer Schnittstelle:
`wertungsportal_api_aus` (Schalter) und `wertungsportal_api_timeout` (Sekunden,
Standard `API::TIMEOUT_STANDARD` = 30, gelesen über `API::timeout()`).

`autoQuery()` greift in beiden Fällen über `notdaten()` auf den Zwischenspeicher
zurück — **ohne Ablaufprüfung** (`Cache::isCached($key, true)` /
`retrieve($key, false, true)`, Helper-Bundle ab 1.8.10). Regeln:

- **Nur HTTP-Code 0** (keine Antwort) löst den Notbetrieb aus. Inhaltliche
  Fehler der Schnittstelle (404, 500 …) bleiben Fehler. Ausnahmen: Tokenfehler,
  502/503/504 (`STOERUNGSCODES`) und seit 1.64.1 die **Sperrseite von Akamai**
  (HTTP 403 ohne JSON, `API::istSperrseite()`; am 15.12.2026 kam so jede
  Abfrage zurück, Vereine/Spieler/Verbände blieben leer). Gesperrt war nur die
  Serveradresse von schachbund.de; seit 1.64.2 tragen alle Abrufe bei nu den
  User-Agent `OAuth2Client::USER_AGENT` (vorher keinen; Zusammenhang unbelegt).
- Nach einem gescheiterten Abruf bekommt der Eintrag eine **Notfrist**
  (`API::NOTFRIST` = 300 s), sonst wartet jeder Seitenaufruf erneut die volle
  Zeit. Der ursprüngliche Speicherzeitpunkt wandert als `notstand` im Payload
  mit, damit der Hinweis das echte Alter nennt — auch wenn der Eintrag durch
  die Notfrist wieder „gültig" aussieht und über den normalen Weg (`ausCache`)
  gelesen wird.
- Bei abgeschalteter Schnittstelle wird **nicht** umdatiert (es gibt keine
  Wartezeit abzufedern).
- Ohne Notreserve kommt eine Fehlerantwort mit `keine_livedaten => true`;
  dann wird bewusst NICHTS in `$notdaten` vermerkt, sonst stünde die Meldung
  doppelt auf der Seite (Hinweis + Fehler-Slot).
- `eraseExpired()` darf in `autoQuery()` nicht wieder eingebaut werden — es
  löscht genau die Notreserve.
- Ausgabe: `Helper::cacheHinweis()` (Notbetrieb hat Vorrang vor dem
  Cache-Hinweis) und `Helper::apiFehler()` für den Fehler-Slot der Module.

## Suchaliase (ab 1.6.0)

Vier Aliasfelder tragen die umlautunabhängige Suche: `persons.firstnameAlias`/
`lastnameAlias`, `clubs.clubNameAlias`, `tournaments.labelAlias`. Erzeugt werden
sie von `Helper::alias()` über den Slug-Generator mit deutschem Sprachraum
(`contao.slug.generator`, NICHT `contao.slug` — der stellt rein numerischen
Werten ein „id-" voran und zöge ohne Optionen die Einstellungen einer Seite
heran). Regeln:

- **Symmetrie ist Pflicht:** Suchbegriff UND gespeicherter Wert laufen durch
  dieselbe Funktion. Wer nur eine Seite umwandelt, bekommt keine Treffer.
- Ein Text ohne verwertbare Zeichen (der nu-Turniername „-") ergibt den
  Platzhalter `'-'`, ein leerer Text `''`. Suchen brechen bei beiden ab, statt
  den ganzen Bestand auszugeben.
- **Pflege:** Zuordnung Quellfeld → Aliasfeld steht als Konstante
  `ALIAS_FELDER` im jeweiligen Model; `ApiSyncTrait::aliasFelder()` (Bulk-Wege,
  IMMER nach `diffApiFields`, nie davor) und `applyApiFields()` (Einzel-Upserts)
  führen sie mit. `fehlendeAliase()` zieht fehlende Aliase des Altbestands beim
  nächsten Abgleich nach. Neu erzeugt wird ein Alias nur bei geändertem Namen —
  sonst liefe die Erzeugung (~0,08 ms) bei jedem Abgleich für jeden Datensatz.
- **Bestand:** `Migration/AliasMigration.php` füllt beim `contao:migrate`
  blockweise nach (20 s Zeitbudget, resümierbar; 95.000 Personen ≈ 15 s).
  Wer INSERT-Spaltenlisten in den Models anfasst, muss die Aliasspalten
  mitführen — sie stehen dort als zusätzliche Positionen im Werte-Tupel.

## Insert-Tags (ab 1.43.0)

`{{dwz::NU…}}`, `{{elo::NU…}}`, `{{ftitel::NU…[::lang]}}`, `{{verein::NU…[::Länge]}}`, je auch
mit `cache_` — `Classes/InsertTags.php`, Doku `docs/insert-tags.md`. Lagen bis Helper-Bundle 2.x
dort (mit DeWIS-ID). Wichtig beim Weiterbauen:

- **Datenquelle sind die Spiegeltabellen** (`Lokal::karteikarte()` + `Helper::getFIDEDatenLokal()`),
  NICHT `API::autoQuery()`: sonst ein nu-Abruf je Person nach Cache-Ablauf, Statistik und
  Besucherbremse würden mitzählen. Merker je NU-Nummer für den Seitenaufruf.
- Fremde Tags → `false`, eigene ohne gültige NU-Nummer → `''`. Nur `^NU\d+$`; reine Ziffern
  (alte DeWIS-IDs) werden absichtlich nicht umgedeutet.
- Hook **vorne** in `TL_HOOKS['replaceInsertTags']` (array_merge), weil Helper-Bundle 2.x die Tags
  mit `''` beantwortet und vor diesem Bundle lädt.
- Einstellung `insert_verein_replaces` (MCW, Schlüssel aus dem Helper-Bundle übernommen),
  Voreinstellung `InsertTags::VEREIN_ERSETZUNGEN`, ein Test hält die Gleichheit mit 2.0.0 fest.
- Ersetzt wird **nur an Wortgrenzen** (`InsertTags::wortgrenzen()`: Unicode-Lookarounds nur an
  den Rändern, die Wortzeichen sind — nicht `\b`; Ersatz über einen Rückruf, damit `$1`/`\1`
  wörtlich bleiben). Franks Entscheidung vom 14.09.2026, nachdem `str_ireplace()` in 1.43.0
  „SVigung" und „Rochadeing" erzeugt hatte. Nicht auf `str_ireplace()` zurückbauen.
- Contao 4.13 merkt sich Tag-Ergebnisse statisch je Aufruf — im Prüfstand vor wiederholten
  Abfragen desselben Tags `contao.insert_tag.parser->reset()`.

## Swiss-Chess-Hintergrunddateien (ab 1.38.0, Index und Zeichensatz korrigiert in 1.43.3)

`wertungsportal:swisschess` → `Classes/SwissChess.php`, Doku `docs/swiss-chess.md`. Das Format ist
nirgends beschrieben. Maßstab ist die Datei, die der Swiss-Chess-Programmierer am 09.09.2026 selbst
erzeugt hat (`SwissChess-Dateien/fdsb260909/`), mit dem LV-0-csv vom selben Tag daneben
(`dsb260909/`); beides nicht versioniert, die Meßskripte liegen in `SwissChess-Dateien/pruefstand/`.
Wer an Index, Eimern, Sortierung oder Zeichensatz etwas ändert, mißt dagegen nach.

- **SWX-Satz 701 ist keine Anzahl**, sondern LST-Größe + Kennung der Fassung (`KENNUNG_NEU` =
  0x01000000, `KENNUNG_ALT` = 0). Bis 1.43.2 stand dort ein Zähler, und ein Anwender bekam mit beiden
  Fassungen leere Felder für Elo, DWZ und Geburtsjahr.
- Satz 1..700: Offset + Satzzahl des **vorigen belegten** Eimers − 1, leere Eimer (0, 0). Eimer 701
  („Zz") hat keinen eigenen Satz, gehört aber in die LST.
- Eimer und Reihenfolge entstehen aus Feld 0 **in CP437**: `suchschluessel()` (`UMSCHRIFT`,
  `SCHNITT`) und `sortierschluessel()` (zusätzlich SZ=SS und `TIEF` mit der Marke 0x1F, die über dem
  Tabulator der Eimerdateien liegen muß). Die Regeln sind Zeichen für Zeichen ausgemessen und wirken
  willkürlich — Ç, à, ç, í, ñ trennen, é, á, ó, ú werden Buchstaben. Nicht glätten: Mit ihnen
  weichen 13 von 1.976.362 Nachbarpaaren ab, keines mit einem Mitglied.
- Text nur über `text()` → `nachCp437()` (feste Tabelle; `iconv`-TRANSLIT hängt an der Bibliothek
  des Servers). Die Zahlenfelder der alten Fassung sind Bytes und dürfen durch keine Wandlung.
- Alte Fassung: DWZ ohne Wert = kodierte „0000" (`nn`), Feld 7 leer, Feld 13 im Klartext.
- **Fassung ab 10.03 (1.60.0, `FASSUNG_ANSI`, Archiv `swiss1003`, Dateizusatz „w"):** wie 10.0, Textfelder
  über `nachAnsi()` in windows-1252; Eimer/Sortierung aus `schluesselname()` (Feld 0 zurück nach CP437)
  → SWX byte-gleich mit der 10.0-Fassung. Die Originaldateien von swiss-chess.de sind ab 10.03
  **verschlüsselt** (`SwissChess-Dateien/fdsb261118/`, SWX-Kennung `FFFFFD66`/`01FA000D`) — nicht nachbauen,
  Swiss-Chess nicht zerlegen; Weber gibt kein Format heraus. In Swiss-Chess 10.04 geprüft (23.11.2026): Umlaute richtig, CP437-Fassung dort falsch;
  Zeichen außerhalb CP437 (Š …) als Grundbuchstabe, sonst findet die Suche sie nicht (1.60.1). Prüfstand `SwissChess-Dateien/pruefstand/ansi_vergleich.php`.

## Turnierseiten: Nichtmitglieder und Erwartungswerte (ab 1.45.0)

Doku `docs/turnierseiten.md`. Turnierauswertung, Turnierergebnisse und Scoresheet lesen die Wertung
eines Spielers NICHT mehr selbst aus dem DTO, sondern über `Helper\Spielerwertung::aufbereiten()`
(ohne Contao, Prüfungen in `tests/Helper/SpielerwertungTest.php`). Wer dort etwas ändert, ändert
alle drei Ansichten.

- **Nichtmitglied = `member: false`** (Auskunft DSB-Wertungsreferat: reicht aus, auch für künftig
  Ausgetretene, die ihre NU-Nummer behalten). Fehlt `member` (ältere Spiegelzeilen), entscheidet die
  leere `nuLigaPersonId`.
- **Für Nichtmitglieder nie `ratingNew`/`indexNew`/Differenz zeigen** — nu liefert sie trotzdem
  (WO 3.4.3). Ihre Eingangswertung (`eingangswertung()`): `ratingOldDisplayString` („1905", bei
  Ausgetretenen „(1537)"), sonst `ratingNewDisplayString` NUR in der Klammerform ohne Index („(1318)",
  Teilnehmer ganz ohne Wertung — nachgerechnet die Zahl hinter ihrem `expected`), zuletzt `ratingOld`.
  Ohne Klammern wäre der neue Text eine echte DWZ → nie übernehmen. Bei Nichtmitgliedern gehen die
  Texte VOR den Zahlenfeldern (die Spiegeltabelle trägt sonst noch Zahlen aus der Mitgliedszeit), bei
  Mitgliedern umgekehrt. Nichtmitglieder nie mit Index.
- **Keine Klammern in der Ausgabe** (Frank, 17.09.2026: „ohne Klammern") — weder um Wertungen noch um
  K. `zerlege()` meldet die Klammer nur noch, damit `eingangswertung()` die errechnete Zahl erkennt;
  `textzahl()` liest Anzeigetexte als Zahl, damit Text und Zahlenfeld gleich aussehen.
- **`matches[].expected` gilt aus Sicht von WEISS**, egal wessen Bogen. Schwarz = `1 − expected`,
  außer bei Sonderwertung (siehe „Korrekturen 1.56.0").
  Steht nirgends, ist aber gemessen (Summe = `winsExpected`, 94 % von 10.927 Bögen; die umgekehrte
  Lesart erklärt einen einzigen weiteren). Kampflose Partien (`PLUS`/`MINUS` im Code) bekommen
  keinen We, obwohl nu einen liefert.
- `expected` fehlt bei manchen Turnieren ganz und in der Ergebnisliste immer → Ersatzrechnung nach
  der Wertungsordnung: Φ(D / (200·√2)), trifft nu auf vier Stellen. Die alte Elo-Formel
  (1/(1+10^(−D/400))) nicht wieder einbauen. In der Spiegeltabelle heißt `expected = 0` „nie
  geliefert" — `Lokal::partien()` lässt die 0 weg, ebenso `winsExpected = 0` in `spielerDto()`.
- Spiegeltabelle `…_tournaments_evaluation`: `member` ist **dreiwertig** (`'1'`/`'0'`/leer =
  unbekannt), kein Kontrollkästchen. Die Zusatzspalten `member`, `ratingOldDisplayString` (1.45.0) und
  `ratingNewDisplayString` (1.45.1) prüft `zusatzspalten()` JE SPALTE — der Abgleich läuft bei jedem
  API-Abruf, ein „Unknown column" vor `contao:migrate` risse jede Seite mit. Eine weitere Spalte gehört
  in `DTO_ZUSATZ_FIELDS` und in `buildDtoSet()`, dazu in `Lokal::spielerDto()`.
- Contao 5.7 cacht die DCA unter `var/cache/prod/contao/dca/<tabelle>.php`: Nach einer DCA-Änderung
  zeigt `contao:migrate --dry-run` dort nichts, bis genau diese Datei gelöscht ist (wird beim nächsten
  Laden neu erzeugt) — kein ganzes `cache:clear` nötig.
- **Erst-DWZ des Gegners im Spielberichtsbogen (ab 1.49.0):** Bekommt ein Spieler im Turnier seine
  erste DWZ, rechnet nu ein zweites Mal und setzt sie für seine Gegner ein — die bekommen einen We,
  obwohl er keine alte DWZ hat. `Spielerwertung::gezaehlteErstDwz()` liefert sie, wenn ALLE drei
  Bedingungen gelten (Franks Regel): keine alte DWZ, `expected` von nu (nicht geschätzt, nicht
  kampflos), neue DWZ mit Index 1. Das Scoresheet setzt sie in `Gegner_DWZ` und den Hinweistext in
  `Gegner_ErstDWZ`; das Template gibt der Zelle die Klasse `erst-dwz` + `title` (CSS in
  `public/css/default.css` → nach dem Einspielen `assets:install`). Beleg: NU4481210 im
  Turnier b6739640…, We 0,294276 = Φ((1195 − 1348)/(200·√2)). Der Gegnerschnitt des Erst-DWZ-
  Spielers SELBST ist aus den sichtbaren Zeilen nicht nachrechenbar (interne Werte der
  Erstbewertung, Restpartien) — das ist kein Fehler des Bundles.
- Offen (TODO.md): Restpartien werden nirgends angezeigt; die Spiegeltabellen setzen nicht mehr
  gelieferte Felder nie zurück.

## Reklamationen (ab 1.51.0)

Doku `docs/reklamationen.md`. Link „Reklamation" für angemeldete Mitglieder neben dem Referenten der
Ansicht, Formular in einem nativen `<dialog>` (`public/js/reklamation.js`), Versand per `fetch` an
`POST /wertungsportal-api/reklamation` (`Controller/ReklamationController`, `_scope: frontend`,
`_token_check: true`), Ablage in `tl_wertungsportal_reklamationen` (BE_MOD `wp-reklamationen`).
Logik komplett in `Helper/Reklamation.php` — die reinen Teile (Kontexte, Empfänger, Texte,
Signatur, Bereinigung) ohne Contao, geprüft in `tests/Helper/ReklamationTest.php`.

- **Der Empfänger kommt NIE aus dem Formular.** `link()` bestimmt ihn beim Rendern und signiert den
  Kontext (HMAC mit `kernel.secret`); `einreichen()` prüft nur die Signatur. Wer hier einen
  Formularwert als Empfänger zuläßt, macht die Absenderadresse des DSB zum offenen Relais.
- Empfänger: Turnierseiten → Auswerter aus dem nu-Turnierkopf (nur mit Nachname UND gültiger Adresse),
  Verbandsrangliste → `Referentenbaum::zustaendig()` (Klartext in `adresse`), sonst DSB-Admin
  (`wertungsportal_reklamation_email`/`_name`). Ohne Admin-Adresse erscheint kein Link. Absender ist
  `TokenRegistrierung::absenderadresse()`. Auf schachbund.de sind die Referenten seit 30.09.2026
  per Übernahme aus der Adressverwaltung angelegt (Frank: erledigt); Empfänger ist seit 1.52.0 die
  Funktions-E-Mail des Referenten, sonst die erste E-Mail seiner Adresse.
- **Fremde Antworten auf den POST:** Weist Contao das Anfragetoken ab (abgelaufene Sitzung), antwortet
  es selbst mit 400 — in 4.13 als HTML-Seite, in **5.7 als JSON** (Symfony-Fehlerbeschreibung
  `{type,title,status,detail}`, weil das Skript `Accept: application/json` schickt). Das Skript deutet
  deshalb nur Antworten MIT `ok`-Feld als Controller-Antwort, alles andere nach dem Status. Geprüft
  in beiden Fassungen über `$kernel->handle()` mit falschem Token und Sitzungscookie.
- Reply-To und Fußzeile stammen aus dem Mitgliedskonto, nie aus dem Formular. Bremse:
  `HOECHSTZAHL` je `ZEITFENSTER` (5/Stunde) über `countBy` in der Tabelle.
- Empfänger an `Contao\Email` immer als ARRAY übergeben (`sendTo(array('Name <a@b>'))`) — eine
  Zeichenkette zerlegt `compileRecipients()` an Kommas. Namen laufen durch `name()` (ohne `<>",;`).
- Prüfstand: `$container->set('mailer', <Aufzeichner>)` — `Contao\Email` holt genau diesen Dienst
  (4.13 und 5.7). Nie gegen echte Adressen prüfen.
- Neue Ansicht anbinden: im Modul `$this->Template->reklamation = Reklamation::link(Reklamation::
  fuer…(…))`, im Template `<?= $this->reklamation ?>` an die Stelle des Referenten oder die Zeile
  `p.wp-reklamation-zeile` in `<?php if($this->reklamation): ?>`.

## Referenten und Adressverwaltung (ab 1.51.0, Kontaktdaten nur aus der Adresse ab 1.52.0)

Doku `docs/referenten.md`. `tl_wertungsportal_referenten.adresse` verweist auf `tl_adressen.id`
(Paket `schachbulle/contao-adressen-bundle`, nur `suggest`, KEINE Abhängigkeit). Logik in
`Helper/Adressverknuepfung.php`, reine Teile geprüft in `tests/Helper/AdressverknuepfungTest.php`.

- **Frank am 30.09.2026:** Das Referenten-Modul und das Feld `tl_adressen.wertungsreferent` des
  Adressen-Bundles sind veraltet und werden dort entfernt — die Zuständigkeit wird NUR hier
  gepflegt. Seit 1.52.0 liest das Wertungsportal `wertungsreferent` nirgends mehr (der
  Übernahme-Knopf aus 1.51.0 ist entfernt, er lief auf schachbund.de einmal).
- **Anschrift und Telefon kommen NUR aus der Adresse** (1.52.0, Franks Auftrag): Anschrift und ALLE
  Telefonnummern (1–4), jeweils nach `*_view` der Adresse; verborgen = leer. Eigene Angaben: Name,
  nu-ID, **Funktions-E-Mail** (Spalte `email`) — seit 1.54.0 die EINZIGE E-Mail in `emails` (die
  E-Mails der Adresse erscheinen nie, siehe „Referenten-E-Mail" unten). Sie ist Empfänger der
  Reklamationen (`versandadresse`); ohne sie die erste E-Mail der Adresse. Inaktiv/gelöscht → nur
  Name + Funktions-E-Mail.
- **Die Spalten `telefon`, `strasse`, `plz`, `ort` bleiben in der DCA als reine `sql`-Einträge mit
  `doNotShow`** — NICHT ganz entfernen: `contao:migrate` interaktiv führt DROP-Anweisungen nach der
  Bestätigung mit aus (nur `--no-interaction` ohne `--with-deletes` lässt sie weg), und Frank will
  die Spalten samt Daten behalten. `zusammenfuehren()` überschreibt sie, `Referentenbaum::person()`
  führt auch eine rohe Zeile erst zusammen — so kommt kein Altwert in eine Ausgabe.
- `person()` liefert `emails`/`telefone` als Listen und `email`/`telefon` zusammengefasst (Komma) für
  angepasste Templates auf dem Server.
- Frontend: `wertungsportal_referenten` (Referentenliste, Gliederung mit Linkleiste, fester
  Überschrift — bewusst unverändert) und seit 1.52.0 `wertungsportal_referententabelle`
  (Classes/Referententabelle): Tabelle Verband/Referent/Kontakt, nur Verbände mit veröffentlichten
  Referenten, rowspan je Verband, Überschrift aus dem Modul — Ersatz für `adressen_wertungen.html`.
- **Zuständigkeit in den Ausgaben (1.53.0, `Helper/Zustaendigkeit.php`):** Quelle „API" gibt es NUR
  bei Turnieren (`referentFirstname/Lastname/Email` im Turnierkopf); Karteikarte, Vereinsliste,
  Verbandsliste und Verbände liefern keinen Referenten (an ~20 Antworten im Zwischenspeicher
  geprüft). Regeln: ohne API → Lokal; API ≠ jeder lokale (E-Mail oder Vor-+Nachname) → API + Lokal;
  Reklamation an API, sonst Lokal, sonst Admin. `Referentenbaum::person()` liefert dafür `klartext`
  (Klartext-Mails, nie ins Template).
- **Turnierkopf zwei Formen:** Turnierinfo (Ergebnisliste, Spielberichtsbogen) flach in `body`,
  Turnierauswertung unter `body.tournament`. `Zustaendigkeit::ausTurnier()` und
  `Reklamation::fuerTurnier()` nehmen beides — bis 1.52.0 bekam die Reklamation auf der
  Turnierauswertung einen leeren Kopf.
- `00000` ist IMMER „Deutscher Schachbund": Auf schachbund.de stand ein Verein (SC Lörzweiler) mit
  `clubVkz = '00000'` im Vereinsbestand und überschrieb die Beschriftung. Beide Abfragen
  (`Referenten::getVerbaende`, `Referentenbaum::verbandsname`) schließen `00000` aus.
- `Helper::vkzKette()` hat seit 1.53.0 die Stufe „erste zwei Stellen + 000" (Bayern/Sachsen:
  27100 → 27000 → 20000). Seit 1.64.3 folgt auf L0000/M0000 der Eintrag L0001/M0001
  (`Helper::SONDERVERBAENDE`, `verbandseintrag()`): DBSB und Schwalbe heißen in der Navigation L00/M00,
  stehen bei nu und im Bestand aber unter L0001/M0001 — dort ist auch der Referent eingetragen.
  `vkzVoll()` NICHT auf L0001 umbiegen: `Verbandsvereine` (/verein/L00) zeigte L0001 sonst nicht mehr
  als Untergliederung mit den Mitgliedern. `Referentenbaum::verschachtelt()` (Baum-Modul) nutzt dieselben Stufen,
  aber selbst gebildet — `Helper` erbt von `Contao\Frontend` und ist in Unit-Tests nicht ladbar.
- In Templates **immer `\Contao\FrontendTemplate`**, nie `\FrontendTemplate` — die globalen
  Klassennamen gibt es in Contao 5 nicht (brach bis 1.52.0 die Verbandsrangliste unter 5 ab).
- Veröffentlichen-Knopf: `'toggle' => true` gehört ans FELD `published`, nicht an die Operation
  (sonst blendet Contao den Knopf in 4.13 und 5 aus).
- Verfügbarkeit über `kernel.bundles['ContaoAdressenBundle']`, nicht `class_exists()`. Die DCA
  nimmt das Feld nur dann auf; die SPALTE gibt es immer (Schema unabhängig vom Paketbestand).
  Contao 5 cacht die gemischte DCA — nach Installation des Adressen-Bundles `cache:clear`.
- `Referenten::getVerbaende()` stellt `00000` (DSB) voran — vorher ließ sich kein Bundesreferent
  zuordnen. PHP macht aus „10000" einen Ganzzahlschlüssel; `isset($liste['10000'])` findet ihn.
- Nachname ist Pflicht, außer eine Adresse ist gewählt (`Referenten::pflichtfelder`, onload, nur
  `act=edit`); `nameUebernehmen` (onsubmit) schreibt den Namen der Adresse für Sortierung/Suche.
- Suchbare Auswahl: `chosen => true` wird in 5.7 zu `div.tl_select_wrapper[data-controller=
  contao--choices]`, nicht zur Klasse `tl_chosen` — beim Prüfen der Ausgabe nicht verwechseln.
- Prüfstand `referenten_probe.php` (Scratchpad-Muster): Testadresse und drei Testreferenten auf
  freien IDs 990001–990003, Altspalten ABSICHTLICH gefüllt und in jeder Ausgabe gesucht, Modul über
  `new Referententabelle($modell)->generate()` mit `ModuleModel::setRow()`. In contao_test (5.7)
  ist `tl_wertungsportal_clubs` LEER — Prüfungen mit Verbandsnamen nur unter 4.13 aussagekräftig.

## Änderungsmeldungen und Mitgliedergruppe (ab 1.54.0)

Doku `docs/aenderungen.md`, `docs/mitgliedergruppe.md`.

- **„Foto ändern" / „Logo/Infos ändern":** `Helper/Aenderung.php` (erbt von `Reklamation` — Signatur,
  Mitglied, Admin, Absender, Bremse, Ablage), `Controller/AenderungController`
  (`POST /wertungsportal-api/aenderung`, multipart), `public/js/aenderung.js`. Empfänger IMMER der
  DSB-Admin; Cc nur an die Kontoadresse des Mitglieds. Das Bundle ändert an Spielern/Vereinen nichts.
- **Datei:** Typ und Maße am INHALT (`finfo`, `getimagesize`), nie Endung oder Browserangabe; nur
  `DATEITYPEN` (kein SVG); wird nirgends abgelegt, sondern per `attachFileFromString()` unter
  gebildetem Namen angehängt. Scheitert der Versand, ist die Datei weg — die Antwort sagt das.
- **Vereinsdialog ist NICHT modal** (`data-nichtmodal`, `dialog.show()` + eigenes Abdunkel-Element):
  TinyMCE hängt Menüs/Fenster ans Seitenende; unter `showModal()` (oberste Ebene) wären sie
  unsichtbar. TinyMCE wird beim Öffnen aus `assets/tinymce4/js` nachgeladen (4.13: Fassung 5.10,
  5.7: Fassung 8 — `license_key: 'gpl'` nötig, von 5 ignoriert).
- **„Nichts geändert → nichts senden":** Reklamation: `Reklamation::unveraendert()` bildet die
  Vorbelegung aus dem signierten Kontext neu. Vereinsdaten: `vereinsaenderungen()`; ob die
  Beschreibung angefasst wurde, weiß nur das Skript (`info_angefasst`) — der Editor schreibt HTML
  beim Laden um, ein Server-Vergleich allein meldete immer „geändert".
- HTML aus dem Editor: `bereinigeHtml()` (DOMDocument, feste Liste) und NUR als Quelltext in einer
  Textmail. Nie eine HTML-Mail daraus bauen (`Contao\Email` bettet sonst lokale Bilder ein).
- **Referenten-E-Mail (Frank, 06.10.2026):** In ALLEN Ausgaben nur die Funktions-E-Mail; Adressen
  aus `tl_adressen` nie anzeigen. Sie stehen nur in `versandadresse` (Notanker) und `abgleich`
  (Wiedererkennen des Auswerters von nu). Wer eine neue Ausgabe baut: `emails` nehmen, nie `abgleich`.
- **Unbesetzte Verbände** stehen in `Referentenbaum::baum()` (alle veröffentlichten, nicht
  gelöschten Verbände + DSB); rechnerische Kettenstufen ohne Verband (`L0000`) nicht.
- **Mitgliedergruppe:** `Helper/Mitgliedergruppe.php`, ab 1.63.0 auch am Ende des Mitglieder-CSV-Imports
  (`PersonenImport::mitgliedergruppeAbgleichen()`, nur Typ `mitglieder`, Meldung als `gruppe` in der
  JSON-Antwort des letzten Schritts; Prüfstand-Muster `probe_importgruppe.php`), Cron `monthly` (ohne @), Befehl
  `wertungsportal:mitgliedergruppe [--dry-run] [--ids]`. Regel wörtlich nach Frank: E-Mail in
  `persons.email1/2` → Gruppe, sonst weg — unabhängig vom Lizenzstatus. Sicherung „leer": ohne eine
  einzige Adresse im Spielerbestand wird nichts geändert. Prüfstand: Der echte Lauf trifft auch
  echte Mitglieder der Testdatenbank → Gruppenlisten vorher sichern und zurückschreiben.

## Verbände aus /dwz/dwzliste/federations (ab 1.55.0; Zwischenlösung 1.54.1)

Doku `docs/verbaende.md`. Seit dem Release von nu am 07.10.2026 liefert `/dwz/dwzliste/clubs` MIT
ABSICHT nur noch Vereine (nu, 12.10.2026, Vorgang SPS-34590 — Folge von Franks Meldung SPS-34411,
Verbände nicht als Vereine auszugeben). Die Verbände aller Ebenen stehen unter
`/dwz/dwzliste/federations`: `federationNumber` (3 Stellen), `federation`, `parentFederation`,
`federationName`. Gemessen 13.10.2026: 218 Einträge → 196 Verbände (195 des alten Bestands + 61600);
Rohantwort in `tests/fixtures/federations_20261013.json`.

- Abfrage `Verbandsstruktur` (13. Funktion): `adresse()`, `endpunkte()`, `cacheGruppen()` (Cachezeit
  „Verbände"), `cacheSpeicher()`, `Rohabfrage::FUNKTIONEN`; im Verteiler `getAPI()` OHNE Abgleich.
  `API::verbandsstruktur()` holt sie über `autoQuery()` (Schlüssel `00000`), höchstens einmal je
  Seitenaufruf (`$strukturMerker`).
- `BugfixVerbaende($antwort, $nurVkz)` lädt nur die Quellen; gerechnet wird in
  `ergaenzeVerbaende($antwort, $nurVkz, $struktur, $bestand)` (ohne Datenbank, geprüft in
  `tests/Helper/ApiVerbaendeTest.php`). Rangfolge: Struktur von nu, WENN vollständig (alle 17
  Landesverbände) → gilt allein; sonst Vereinsbestand, darunter `landesverbaende()`. Eine lückenhafte
  Struktur wird verworfen, weil die ergänzte Liste bis zu einer Woche im Zwischenspeicher liegt.
- **Namen von nu** (Franks Entscheidung, 13.10.2026): „Baden" statt „Badischer Schachverband e.V.".
  Der Abgleich (`syncClubs`) benennt den Vereinsbestand mit um; ein im Backend geänderter Name hält
  nur, solange die Struktur fehlt.
- `verbaendeAusStruktur()`: clubVkz = Nummer + `00`, `parentFederation` = die EIGENE Nummer (alte
  Feldform von /clubs — Navigation und Verbandskette rechnen den Elternverband aus der Kennziffer).
  Nicht übernommen: alles außerhalb der 17 Landesverbände (000, 001, K00, L00, M00 — L0000/M0000
  stünden neben L0001/M0001 doppelt in den Referentenlisten) und Einträge mit `parentFederation` =
  eigene Nummer. Das sind die 17 Kreise in Württemberg: keine eigene Kennziffer, sie tragen die des
  Bezirks (C01–C06 mehrfach). Bis 06.10.2026 standen 14 davon mit VIERSTELLIGER Nummer (4156–4171)
  in der Vereinsliste — keine Kürzung, nu führte sie so; es gibt sie dort nicht mehr.
- Einzelabfrage eines Vereins oder von 00000: `BugfixVerbaende()` faßt keine Quelle an (sonst zöge
  jede Vereinsseite die Struktur nach).
- Aufgelöste Verbände verschwinden aus der ergänzten Liste, bleiben aber im Vereinsbestand (und in
  den Referentenlisten), bis sie im Backend abgeschaltet werden — das Bundle löscht dort nichts.
- Prüfstand: Struktur echt über `autoQuery()` (schreibt nur Zwischenspeicher und Statistik);
  ganzer Weg `API::getAPI(['funktion' => 'Verbaende'])` in einer Transaktion mit `rollBack()`.
  contao-test (5.7) hat KEINEN Zugang eingerichtet → dort die Prüfdatei in `$strukturMerker` setzen.

Stand 1.54.1 (gilt weiter als Rückfall): Gemessen 08.10.2026 hatte `/clubs` 2.190 Einträge, 195
fehlten gegenüber dem Bestand; `clubs?vkz=10100` → leere Liste, HTTP 200.

- Rückfall ohne Struktur: zuerst der örtliche Bestand (`Lokal::verbandseintraege()` — veröffentlicht,
  nicht `DELETE_STATE_TRUE`, Name nicht leer, VKZ auf `00`, nie `00000`), dann die feste Liste der 17
  Landesverbände. Keine feste Liste für Bezirke und Kreise anlegen, sie veraltet.
- Der Bestand geht der festen Liste vor — sonst überschriebe der Abgleich (`syncClubs` läuft direkt
  danach) einen im Backend berichtigten Namen bei jedem frischen Abruf. Für ergänzte Einträge
  schreibt der Abgleich nichts (geprüft: Prüfsumme der Tabelle vor/nach `syncList`).
- `00000` nie aus dem Bestand: `Verbandsnavigation` legt Einträge unter den ersten drei Zeichen ab,
  ein Verein mit `00000` (auf schachbund.de: SC Lörzweiler) ersetzte dort den DSB.
- Das Lesen des Bestands steht in try/catch — ohne Tabelle bleibt die feste Liste.
- Die Liste aller Vereine und Verbände (Funktion `Verbaende`) und die Struktur (`Verbandsstruktur`)
  liegen unter dem Cache-Schlüssel `00000`, bis zu einer Woche. `Cachesuche::regeln('verein')`
  erfaßt beide — immer ZUSAMMEN verwerfen, sonst entsteht die Liste aus der alten Struktur neu.
- `Verbandsnavigation`: Baden hat keine Zwischenebene, 10100 … 10B00 erscheinen als `level_3`;
  `level_2` sind Kennziffern mit `0` an dritter Stelle (21000). Beim Prüfen nicht verwechseln.
- Prüfen ohne nu: „Antwort" = Bestand ohne Verbandszeilen, dann `BugfixVerbaende()`; Schreibprobe
  des Abgleichs in einer Transaktion mit `rollBack()` (`database_connection`).

## Korrekturen 1.55.1 (Fehlerbericht und TODO vom 14.–19.10.2026)

- **Mehrzeilige Werte in HTML-Attributen** (`data-text`, `data-info`) überleben Contaos
  Markup-Minimierung nicht: `Template::minifyHtml()` streicht außerhalb von pre/textarea/script/style
  Einrückungen und zieht `\n\n+` zu `\n` zusammen — auch in Attributen. `Reklamation::attribut()`
  schreibt deshalb `\n` → `&#10;`, `\t` → `&#9;`. Wer neue Attribute mit Text baut: über `attribut()`.
  Im Debug-Modus ist die Minimierung aus — dort sieht man den Fehler NICHT. Prüfstand: Knopf erzeugen,
  `minifyHtml()` per Reflection, mit DOMDocument zurücklesen (Gegenprobe mit alter Fassung zeigt den Fehler).
- `Reklamation::unveraendert()` vergleicht über `vergleichstext()` (ohne Leerzeilen/Einrückung), das
  Skript `gleich()` genauso; die Schreibmarke setzt das Skript über die Zeile „Was stimmt nicht?".
- **`Helper::istVerband()`: jede dreistellige Kennziffer ist ein Verband.** Die Verbandsnavigation
  verlinkt „Vereine" mit der dreistelligen Nummer (`/verein/284`); bis 1.55.0 zählten nur Endungen auf
  `00`, und 284 wurde als Verein per Präfixsuche ausgegeben.
- **Kopf von Karteikarte und Vereinsseite:** gemeinsame Klassen `wp-kopf` / `wp-kopf-bild` /
  `wp-kopf-daten` (die alten `karteikarte-*` bleiben daneben). Unter 620 px: Bild darüber, max. 140 px;
  Kopftabelle als Paare (Zellen `display:block`, Bezeichnung 40 %, `.value` 60 %; Füllzellen `wp-leer`
  ausgeblendet). `wp-kopf-bild--platzhalter` steht bei Platzhalter-SVG UND beim Standardbild aus den
  Einstellungen (Template-Variable `ohneBild`); dort bleibt in schmalen Fenstern nur der Änderungslink.

## Korrekturen 1.56.0 (Portalfehler vom 02.11.2026)

- **nu vergleicht bei `/dwz/dwzliste/persons` Nach- UND Vorname nur vollständig** (gemessen
  02.11.2026: `lastname=li` → 82 Treffer, alle „Li"/„LI"; `lastname=li&firstname=nat` → 0; Vorgang
  SPS-33996). Die örtliche Suche gleicht das erst ab `Helper::KURZER_NACHNAME` (3) Zeichen aus.
  Kürzere Nachnamen mit Vorname fragt `Spieler.php` deshalb nur mit dem Nachnamen an und filtert mit
  `Helper::filterVornamenAnfang()` (Vergleich über `alias()`, also umlaut- und großschreibungsfest).
  Cacheschlüssel ist dann der des reinen Nachnamens.
- Spielersuche ohne Treffer: `keineTreffer` in der Untervorlage, Hinweis im Stil `lokalhinweis`. Nicht
  bei einer Fehlermeldung (die erklärt die leere Liste selbst).
- **Sonderwertung im Spielberichtsbogen:** `expected` = Erwartung von Weiß gegen den Wert, mit dem
  Schwarz für ihn zählt (DWZ oder, bei Sonderwertung, Turnierleistung). Schwarz rechnet nu mit eigener
  DWZ gegen den Wert von Weiß — `1 − expected` stimmt nur ohne Sonderwertung. `Spielerwertung::partiewerte()`
  rechnet Schwarzpartien neu und probiert für Weiß-Gegner mit abweichender Leistung beide Lesarten; nur
  wenn genau eine Verteilung `winsExpected` ergibt, gilt sie (sonst bisheriger Weg). Ergebnis-Schlüssel
  `leistung` (0 = keine Sonderwertung) → DWZ-Spalte zeigt die Leistung, Klasse `erst-dwz`, Tooltip aus
  `Scoresheet::leistungHinweis()`. Tests mit den echten Zahlen in `SpielerwertungTest`.
  `/dwz/tournaments/3ced63d5-…` (4. SGL-Open) liefert bei nu 404, der Bogen dazu aber 200 —
  Gegenprobe deshalb direkt auf der Rohantwort.
- Fußzeile der Formularmails: ohne Namen im Konto die Adresse statt „geht direkt an .".
- **Karteikarte zeigte „Kreis Esslingen/Göppingen" statt „Bezirk Neckar-Fils".** `Helper::getVerband()`
  las `clubVkz = 'C03' OR 'C0300'` mit `LIMIT 1` ohne `ORDER BY`; jetzt gewinnt die fünfstellige
  Zeile (Franks Entscheidung 02.11.2026). Ursache: Die Vereins-CSV der Mitgliederverwaltung führt „Kreis Esslingen/Göppingen" mit
  der VereinNr `C03` (alle anderen Württemberger Kreise haben interne Nummern 4156–4171), der
  Vereinsimport legt daraus `clubVkz = 'C03'` an — und die dreistellige Nummer trifft vor `C0300`.
  Gegenbeweis: eine Zeile `C03` in zurückgerollter Transaktion → Karteikarte zeigt den Kreis.

## Änderungen 1.57.0 (TODO vom 12.11.2026)

- **„Erste Berechnung am"** stand in Auswertung, Ergebnissen und Spielberichtsbogen IMMER auf
  „unbekannt" — fest so gesetzt. nu liefert kein Datum der ersten Berechnung (Turnierinfo und
  `/evaluation` kennen nur `lastCalculated`), der Bestand auch nicht. `Berechnet` ist jetzt '', die
  Vorlagen zeigen die Zeile nur mit Wert (Franks Vorgabe „ausblenden, wenn kein Datum vorhanden").
  Ein Datum gäbe es höchstens aus der alten DeWIS-Sicherung — nicht umgesetzt.
- **`lastCalculated` kommt mit Millisekunden** („2026-11-12T08:44:09.363"); `Helper::ApiDatum()`
  übergeht Sekundenbruchteile jetzt. Vorher stand auch „Letzte Berechnung am" auf „unbekannt".
- **Reklamation: Kopie an den DSB-Admin als Cc statt Bcc.** `Reklamation::blindkopie()` heißt jetzt
  `kopie()`; die Spalte `tl_wertungsportal_reklamationen.bcc` behält ihren Namen (kein migrate), nur
  die Beschriftung sagt „Kopie". Die Adresse bleibt die aus den Einstellungen
  (`wertungsportal_reklamation_email`), nichts ist fest verdrahtet. Prüfweg: `Contao\Email` holt in
  4.13 den Dienst `mailer` (der ist austauschbar, `contao.mailer` nicht) → aufzeichnender Mailer
  im Prüfstand, Kopfzeilen To/Cc/Bcc lesen.

## Wertungsarchiv (2.0.0, Zweig `2.x`, im Bau)

- Auftrag: `Umbau auf DWZ-Archiv/UEBERGABE.md` (Ordner unversioniert, Personendaten; steht in
  `.git/info/exclude`). Die Aufbereitung gehört einer anderen Sitzung: Das Bundle liest NUR
  `Aufbereitung/ausgabe/<archiv>/`, Datenwünsche kommen dort unter „Rückfragen“, nie im Bundle umrechnen.
- `master` bleibt 1.x (Fehlerkorrekturen als 1.59.x); `2.x` regelmäßig mit `master` zusammenführen.
- Eigene Datenbank über `Wertungsarchiv\Verbindung` (DBAL `DriverManager` + `DsnParser`; DBAL 4 kennt
  `url` nicht mehr), NICHT als Doctrine-Bundle-Verbindung (würde Contaos Konfiguration umbauen).
  Lokal: Datenbank `wertungsarchiv_test`, Zugang in `contao-test-413/.env.local`, Pfad = die Ausgabe
  im Umbau-Ordner.
- Schema in `Wertungsarchiv\Schema` (utf8mb4 ausdrücklich, sonst nimmt MariaDB utf8mb3); Vergleich filtert
  DROP TABLE/COLUMN heraus. Befehle `wertungsportal:archiv-schema`, `wertungsportal:archiv-import` (alle
  Befehle müssen mit `wertungsportal:` beginnen, KonsolenbefehleTest).
- Import: Feldzuordnung in `Importeur::FELDER`, alles Übrige nach `extra` (JSON). Kanten jünger → älter
  (PKZ-Kante steht in elobase UND dewis → eindeutiger Schlüssel verhindert Doppel). Kantenstatus bleibt
  beim erneuten Import (nur neu gesetzt). Kartei je Archiv ersetzt (DELETE in Paketen zu 50.000).
- Entscheidungen Frank 18.11.2026: alle Kanten bestätigt, Ausgabe = jüngste Quelle, monatlich neuer
  Abzug. Details `docs/wertungsarchiv.md`.
- **Freigaben (Frank, 07.12.2026):** `Zugriff::erlaubt()` nur noch für Archivturniere (und die
  signierten Reklamationen); Personendaten (Karteikarte, `G…`, Archivtreffer) IMMER über
  `Zugriff::darfPerson($gesamtId)` — eigene oder, mit `wertungsarchiv_fremde`, freigegebene
  (`wertungsarchiv_freigabe`). Eigene = Feld `wertungsarchiv_kennung` (NU- oder G-Nummer, `Zugriff::MUSTER`), sonst E-Mail nur bei genau EINEM
  Spieler (meine Festlegung). Neue Ausgabe mit Personendaten → `darfPerson()`, nie nur `erlaubt()`.
  Prüfstand-Muster `probe_freigabe.php`: Mitglieder 990046 + 990047/990048 in zurückgerollter
  Transaktion, Anmeldung per `FrontendUser::loadUserByIdentifier()` + `UsernamePasswordToken` in
  `security.token_storage` (`contao.security.frontend_user_provider` ist unter 4.13 privat),
  zwischen Mitgliedern `Zugriff::vergiss()`.

## Akademische Titel an den Spielernamen (ab 1.59.0)

- Quelle: `tl_wertungsportal_persons.titel` (Spieler-Import, Spalte „Titel"; Export 02.11.2026: 2.694 Personen, Werte
  nur Dr., Prof. Dr., Prof., Dr. Dr.). `Helper::titel(nuId)` lädt beim ersten Aufruf ALLE Titel in eine Liste.
- Schreibweise (Frank 18.11.2026: „Richtig ist Müller,Hans,Dr.", veröffentlichen ja, „alles"): hinten an,
  Trennzeichen der Stelle (`Helper::mitTitel()`); Überschriften in Vorname-Nachname-Form mit Titel vorn
  („DWZ-Karteikarte Dr. Hans Müller") — meine Lesart, gemeldet.
- Vereinslisten-Schnittstelle: Feld `akademischerTitel` — `titel` ist dort der FIDE-Titel. Ranglisten
  liefern `titel` (national) schon seit jeher. DWZ-/Swiss-Chess-Dateien und Insert-Tags unverändert (Namen
  kommen dort aus den nu-Downloads bzw. es gibt keine).

## Alte Turniercodes aus DeWIS (ab 1.58.0)

- Quelle: `mapping/tcode_uui.csv` (portal64 `tournamentmaster`, latin-1, `""` als Maskierung, 66.685 Zeilen;
  Ordner `mapping/` steht in `.git/info/exclude`, enthält eine Mail mit echten Namen). Tabelle
  `tl_wertungsportal_altcodes`, Import `wertungsportal:turniercodes` (Bestand einmal laden, INSERT in
  Blöcken zu 500, UPDATE nur bei Unterschied; 66.685 Zeilen in 3 s).
- Gemessen 14.11.2026 an 5.163 übernommenen Turnieren in contao-test-413: enddate = finishedOn bei allen,
  lastCalculated = recomputedOn (bzw. computedOn ohne Nachberechnung), 286 um einen Tag versetzt. Neu
  sind nur `tcode` und `computedOn` → Seiten zeigen weiter die nu-Werte.
- `Altcodes::nachCode()` vergleicht nach der SQL-Abfrage noch einmal genau (unicode_ci setzt Ö = O).
- Weiterleitung in `Turnier::alterCode()` (301). Unter 4.13 ist `getTurnierseiteUrl()` relativ und
  `Environment::get('base')` auf der Konsole `https:///` → Basis aus der laufenden Anfrage.
- In beiden Testinstallationen nur die Tabelle angelegt (NICHT `contao:migrate`: will dort fremde
  Tabellen wie tl_digiviewer löschen). contao-test-413: voller Import; contao-test (5.7): 100 Zeilen.

## DWZ-Archiv-Suche (ab 1.61.0)

Doku `docs/dwz-archiv-suche.md`. Frontend-Modul `wertungsportal_dwzarchiv` ersetzt die Akkordeon-Seiten mit
Download-Elementen auf schachbund.de. Auftrag: `F:\Nextcloud\cloud.frankhoppeberlin.de\Scans\CLAUDE.md` (25.11.2026).

- **Erstes Modul als Fragment-Controller** (`Controller/FrontendModule/DwzArchivSucheController`), nicht in
  `FE_MOD`. Registriert über das Tag `contao.frontend_module` + `container.service_subscriber` in services.yml —
  `#[AsFrontendModule]` wirkt ohne Autoconfigure nicht. `getResponse($template, …)` OHNE Parametertyp (4.13
  `Template`, 5 `FragmentTemplate`), Rückgabe `Response`. Unter 4.13 ist `contao.fragment.registry` privat; der
  Controller heißt dort `contao.fragment._contao.frontend_module.wertungsportal_dwzarchiv`.
- **Erste Twig-Vorlage des Bundles:** `src/Resources/views/` = `@ContaoWertungsportal/…`. Im prod-Modus wirkt
  eine Änderung erst nach `cache:clear` bzw. Löschen von `var/cache/prod/twig`.
- `DwzArchiv\Archivindex` ist ohne Contao prüfbar; deshalb `scandir()` statt Symfony Finder (Tests ohne
  Composer-Autoloader). Cache je Verband in `cache.app`, Schlüssel mit Fingerabdruck der Ordnerzeiten —
  Converter/Swiss-Chess löschen nichts (Frank, 25.11.2026). Swiss-Chess in VIER Gruppen (Frank, 25.11.2026).
- Verbandscodes 0–9, A–H, L (DBSB), M (Schwalbe) wie im Downloader; Namen aus `API::landesverbaende()`.
  In PHP sind 0–9 Ganzzahlschlüssel → in der DCA `isAssociative`, im Controller immer als Zeichenkette vergleichen.
- **Eigenes CSS, kein Bootstrap** (1.61.1, Frank: „Nimm eigenes CSS“): Das Theme auf schachbund.de lädt kein
  Bootstrap und setzt `table { display: block }` sowie graue 60-px-`select`. Alle Regeln unter `.wp-dwzarchiv`.
  Eine Tabelle, je Format ein `tbody`; unter 576 px `.wp-dwzarchiv-schmal` statt `.wp-dwzarchiv-breit`.
  „Nachbardateien“ = Tage je Seite, ohne Treffer zählt der nächste Tag mit (1 = einer davor, einer danach).
- Download nur über `Archivindex::aufloesen()` (genau `<quelle>/<JJJJ>/<ordner>/<name>`, realpath im Basisordner).
- Prüfstand: künstlicher Bestand (133.364 Dateien, Erzeuger `dwzarchiv_bestand.php` im Scratchpad-Muster), per
  Junction als `files/wertungsportal` und `files/dewis` in beide Testinstallationen; Modul über den Dienst
  rendern (`ModuleModel::setRow()`), Download über `$kernel->handle()`. Junctions danach wieder entfernen.

## Geburtsjahr in den DWZ-Dateien (ab 1.62.0)

- Ab **01.01.2027** leer (Frank, TODO 07.12.2026): CSV- und DOS-Archive des Converters, Swiss-Chess Feld 6
  (auch reine FIDE-Sätze, alle Fassungen). Spalte/Feld bleibt stehen. NICHT: Originalarchive von nu
  (Downloader), ältere Dateien. Regel/Stichtag nur in `Helper\Geburtsjahr` (ohne Contao, `GeburtsjahrTest`).
- Converter: `ohneGeburtsjahr(time())` NACH `modifySpieler()` (Abgleichprotokoll vergleicht weiter), Spalte
  über die Überschrift; DOS liest die gepackte CSV, braucht also nichts Eigenes. Swiss-Chess-Befehl
  entscheidet nach `filemtime` der Quell-CSV → `SwissChess::ohneGeburtsjahr()`.
- Prüfstand (Scratchpad-Muster `geburtsjahr_probe.php`): echte CSV `SwissChess-Dateien/dsb260909/`,
  100.370 Zeilen → CSV/DOS/LST ohne Geburtsjahr, übrige Felder gleich.

## Fallstricke / Besonderheiten

- **Überschrift und Linkleiste der Suchmodule (ab 1.50.0):** Spieler, Verein, Verband und Turnier
  setzen KEINE eigene Überschrift mehr — `Module::generate()` füllt eine leere Template-Überschrift
  NACH `compile()` aus dem Modulfeld (geprüft 4.13.58 und 5.7, gilt auch für die in `compile()` neu
  erzeugten FrontendTemplates). `hl = 'h1'` bleibt gesetzt, die Ebenenwahl im Feld wirkt also nicht.
  Kein Schalter „Überschrift ausblenden" bauen: leeres Feld = keine Überschrift. Die Linkleiste ist
  über `wertungsportal_ohneNavigation` abschaltbar; jede Zuweisung von `navigation` liest das
  Modulfeld über `$this->` (Modul), nicht über das Template. Die Templates schließen
  `div.dewislinks` in `<?php if($this->navigation): ?>` ein, sonst bliebe der leere Rahmen stehen.
  `Referentenliste.php` und `wertungsportal_referenten` sind bewußt nicht umgestellt. Anlaß war eine
  Anzeige zwischen Linkleiste und Suchformular auf schachbund.de.

- **`Statement::execute()` mit Array-Argument** (`->execute($chunk)`) funktioniert nur in Contao
  4.13 (dort ausgepackt, mit Deprecation). Contao 5 serialisiert das Array zu EINEM Parameter:
  `IN (?)` trifft nichts (bei Zahlenspalten sogar die Zeilen mit 0), mehrere Platzhalter
  scheitern. Immer `->execute(...$werte)`, bei Stapel-INSERTs `->execute(...array_merge(...$zeilen))`.
  Ausgepackt werden nur Listen: Zeichenkettenschlüssel würden unter PHP 8.1+ zu benannten
  Argumenten (PHP 7.4 bricht ab). Seit 1.43.1 sind alle 42 Stellen umgestellt;
  `tests/Contao5/ExecuteArgumenteTest.php` schlägt an, sobald wieder ein Array allein übergeben
  wird (Literal, Array-Funktion, `$x[] = …`, `foreach (array_chunk(…) as $x)`). Ein Array aus
  einem Methodenaufruf erkennt der Test nicht.

- **Konsolenbefehle** brauchen ihren Namen als `command` am `console.command`-Tag in
  `services.yml`. Symfony 7 (Contao 5) liest `$defaultName` nicht mehr; ohne Tag-Namen meldet
  `contao-console` „cannot have an empty name", und der Befehl fehlt. `$defaultName` bleibt für
  4.13 und muss gleich lauten (`tests/Contao5/KonsolenbefehleTest.php`).

- **Contao 5 löst Adressglieder anders auf als 4.13** (1.44.1): Den Hook `getPageIdFromUrl`
  (`API::getParamsFromUrl`, benennt `auto_item` in `id`/`zps`/`code` um) gibt es in 5 nicht. Dort heißt
  das einzelne Glied `auto_item`, zwei Glieder werden Schlüssel/Wert, und jeder ungelesene Parameter
  aus der Adresse ergibt 404 („Unused arguments"). Die Module lesen deshalb `Helper::urlParameter()`
  bzw. `Helper::turnierParameterAusUrl()` in `generate()`; beides ist unter 4.13 ein No-op. Neue
  Detailparameter immer dort anmelden. Doku: `docs/frontend-adressen.md`.
- **`header('Location: …')` leitet nicht um** — Symfony setzt den Status danach auf 200. Immer
  `\Contao\Controller::redirect()` (wirft die RedirectResponseException, 303). Der Wächter
  `tests/Contao5/EntfernteFunktionenTest.php` schlägt sonst an.
- **URL-Suffix nie fest schreiben:** `Helper::urlSuffix()` liefert das Suffix des Startpunkts (aus
  `$objPage->loadDetails()`), `get*seiteUrl()` liefert die Seite ohne Suffix. Link = Seite + `/` +
  Wert + `urlSuffix()`.
- **Unter Contao 5 entfernt:** die globalen Funktionen aus `functions.php` (`ampersand()`,
  `specialchars()`, `deserialize()`, `trimsplit()` …) → `StringUtil`/`ArrayUtil`; die Kurzform
  `'dataContainer' => 'Table'` → `\Contao\DC_Table::class`. Der Wächter prüft beides.
- **Prüfstände ohne Browser** (`F:\Claude\tools\contao-frontend-rendern.php`,
  `contao-backend-rendern.php`): booten den Kernel der Installation und rendern Frontend-Adressen
  bzw. Backend-Ansichten (`do=…&act=…`) mit Fehlerhandler für Bundle-Dateien — der einzige Weg, die
  5.7-Installation zu prüfen, solange Apache dort mit PHP 8.3 gegen eine 8.4-Lock läuft. Der
  Backend-Prüfstand blendet `ctable` aus und rollt zurück, weil `DC_Table::reviseTable()` sonst
  Kindsätze ohne Eltern löscht (in contao_test_413 Hunderttausende).

- **Identifier**: `nuLigaPersonId` identifiziert eine Person systemweit. Die `playerUuid` in
  Turnier-DTOs gilt NUR innerhalb des jeweiligen Turniers — nie als Personen-UUID speichern!
  Personen-`uuid` (aus /dwz/dwzliste/persons) ist eine dritte, eigene Kennung.
- **`index`** (Spalte in tl_wertungsportal_persons) ist ein reserviertes MySQL-Wort:
  kein sorting/filter im DCA, keine eigenen Finder wie findByIndex() bauen. Model-save() ist sicher.
- **birthyear** in tl_wertungsportal_persons ist varchar(10): Jahr (JJJJ) ODER volles Datum.
  API-Syncs nutzen `applyBirthyear()` und überschreiben ein manuell gepflegtes Datum nicht,
  solange das Jahr übereinstimmt.
- **Optionale API-Felder**: Die nu-API lässt Felder einfach weg (z. B. wins, lastCalculated bei nie
  berechneten Turnieren). Für Spieler-DTOs `Helper::PlayerDefaults()` verwenden, für Datumsfelder
  `Helper::ApiDatum()` — NIE direkt `\DateTime::createFromFormat(...)->format(...)` auf API-Werte.
- **API-Fehler im Frontend**: Turnier.php gibt API-Fehler über `templateFehler()` +
  `$this->fehler` in den Templates aus (kein Redirect auf die 404-Seite).
- Frontend-Links der Module sind roh per sprintf gebaut — im Contao-Vorschaumodus fehlt ihnen
  das `preview.php`-Präfix (im veröffentlichten Zustand egal).
- Nach Änderungen an `src/Resources/public/` auf dem Server `assets:install` nötig,
  nach DCA-/SQL-Änderungen `contao:migrate` bzw. Install-Tool.
- **Eigene Backend-Formulare nie in einen `tl_listing_container` setzen.** Dessen 15 px Rand und
  die 15 px Rand jedes `.widget` addieren sich (Felder bei 30 px, Text bei 15, `h2.sub_headline`
  bei 18). Maß ist System → Systemwartung: alles auf 15 px. Rohdaten und Zwischenspeicher lösen das
  seit 1.45.0 über die Klassen `wp-werkzeug…` der backend.css (Überschrift `wp-werkzeug-kopf`,
  Einleitung `wp-werkzeug-text`, Meldungen `-meldung`, Ergebnis `-ergebnis`); die Klassen der
  Systemwartung (`maintenance_inactive`) nicht übernehmen, sie sehen in 5.7 anders aus. Nachmessen
  mit statischen Prüfseiten aus `F:\Claude\tools\contao-backend-rendern.php` (`DUMP=<datei>`),
  `<base href>` auf contao413.test/contao57.test umschreiben, 1280 px, `getBoundingClientRect()`.
  ACHTUNG: `public/bundles/contaowertungsportal` ist in beiden Testinstallationen eine KOPIE — eine
  geänderte backend.css dorthin kopieren und die Seite neu rendern (sonst alter `?v=`-Stempel).
- **Kontrollkästchen mit Vorgabe „an"** (Rohdaten, „eingerückt"): Ein abgewähltes Kästchen schickt
  der Browser nicht mit. „Abgewählt" und „noch nie abgeschickt" unterscheidet nur `FORM_SUBMIT` —
  siehe `Rohabfrage::lesbar()`. Das Formular schickt sich beim Funktionswechsel selbst ab.
- **Patchskripte mit Heredoc-Paaren (`<<<'ALT'` … `<<<'NEU'`):** Ein mit dem falschen Wort
  geschlossener Block verschluckt lautlos die nächste Ersetzung und schreibt Skripttext in die
  Zieldatei; ein zweiter Lauf fügt Blöcke doppelt ein, deren neuer Text mit dem alten beginnt. Vor dem
  Lauf die Markerpaare prüfen, danach `php -l` auf JEDE Zieldatei, und nie ein ganzes Skript erneut
  laufen lassen — nur die fehlgeschlagene Datei zurücksetzen und gezielt nachziehen.
- **`REQUEST_TOKEN`** (Konstante) definiert nur Contao 4.13 — unter Contao 5 bricht jede Vorlage
  daran ab. Token immer über `contao.csrf.token_manager->getDefaultTokenValue()` holen
  (HTML-Attribut: `htmlspecialchars()`, JavaScript: `json_encode()`); in 4.13 derselbe Wert.
  Bis 1.41.0 standen fünf Vorlagen noch auf der Konstante.

## Testumgebung

- Backend: https://development.schachbund.org/contao (Login hat der User; Module unter „Wertungsportal": WP | Vereine, WP | Personen, WP | Turniere)
- Frontend-Vorschau: https://development.schachbund.org/preview.php/wertungsportal.html
  (Links Spieler/Verein/Turnier/Verband; Aliase spieler-2, verein-2, turnier, verband-2)
- Die nu-Testumgebung hat wenig Turnierdaten (praktisch nur „Test GER",
  uuid 381efcec-11f4-4fb5-b2d5-051bfcdbaf07, ohne Auswertung/lastCalculated) —
  gut zum Testen der Fehlerpfade, schlecht für Auswertungs-/Partien-Syncs mit echten Daten.
- Deployment: Der User kopiert den Ordner manuell auf den Server; Claude kann per
  Chrome-Erweiterung im eingeloggten Browser testen, aber nichts deployen.

## DWZ-Dateien: Download und Converter (ab 1.36.0 Konsolenbefehle)

`Classes/Downloader.php` (Befehl `wertungsportal:download`) und
`Classes/Converter.php` (Befehl `wertungsportal:converter`). **Bis 1.35.2 waren das
eigenstaendige Skripte unter `src/Resources/public/` (TL_MODE + system/initialize.php),
die der Hoster per Curl ueber eine URL aufgerufen hat — diesen Weg gibt es in Contao 5
nicht mehr.** Der Klassenrumpf ist unveraendert uebernommen, nur der Einstieg ist neu;
`docs/dwz-dateien.md` beschreibt die Umstellung des Cronjobs.

Download archiviert alle 20 LV-Zips datiert nach `files/wertungsportal/`; Converter laedt
LV-0, reichert spieler.csv mit FIDE-Daten aus tl_wertungsportal_elo an (Elo/Titel/Land
ersetzt, Namens-/Geschlechts-/Geburtsjahr-Abweichungen nur geloggt), packt je Verband
CSV- und DOS-Zips ins Jahresarchiv, kopiert aktuelle Fassungen nach `export/csv/` und
`export/dos/` und pflegt die Dbafs. Keine SQL-Variante. Beide geben 0 (Erfolg) oder 1
(Fehlschlag) zurueck.

**DOS-Zips seit 1.44.0 im alten DeWIS-Format** (Frank, 15.09.2026; Vorlage und letzter Stand
im bisherigen Aufbau liegen in `DOS-Downloads/`, gitignored, Personendaten): SPIELER.TXT,
VEREINE.TXT, VERBAENDE.TXT, README.TXT ohne Kopfzeile, `|`-getrennt, CP850, CRLF; SPIELER.TXT
mit 14 Feldern, nu-ID vorn, DWZ und Index als `1802-45` (ohne DWZ `0-0`). Aufbau in
`Classes/DosFormat.php` (Spalten über Überschriften, feste CP850-Ersatztabelle statt
`//TRANSLIT`), gepackt von `Converter::packeDos()` per `addFromString()` mit OVERWRITE —
sonst mischt ein zweiter Lauf am Deploy-Tag alte und neue Einträge. VEREINE.TXT ohne
Verbandseinträge (ZPS auf 00); anders als `Helper::istVerband()` bleiben L0001/M0001 drin,
dort sind Mitglieder gemeldet. Bis 1.43.3 war das DOS-Zip eine CP850-Kopie der CSV-Dateien.

Die README.txt in den Verbands-Zips wird per `writeReadme()` angepasst (Ueberschrift
"Landesverband: X - Name" aus verbaende.csv + Spieler-/Vereinszahlen des Verbands);
**Vorsicht: Die nu-Dateien sind windows-1252-kodiert**, die Anpassung arbeitet bewusst
byte-basiert ohne Encoding-Konvertierung, CRLF-Zeilenenden bleiben erhalten.

Beide laden ueber `Helper::DownloadDatei()`: prueft Curl-Fehler, HTTP-Status 200 und
Zip-Konsistenz (CHECKCONS), wiederholt bis zu 3-mal (5 s Pause) und loescht defekte
Dateien statt sie zu archivieren. TLS-Verifikation ist weiterhin deaktiviert
(Bestandsverhalten beibehalten). Der frueher noetige `?key=`-Token samt Einstellung
`wertungsportal_crontoken` ist ersatzlos entfallen.

## Personen-Import (Vereinsmitglieder-CSV)

Globale Operation „CSV-Import" unter WP | Personen (`key=importPersons`, Controller
`Classes/PersonenImport.php`, Template `be_wp_personenimport.html5`). Ablauf komplett in
AJAX-Schritten gegen Timeouts: Chunk-Upload (2-MB-Blöcke) in `system/tmp/wp-personenimport-
{userId}.csv`, dann Import in Paketen à 1000 Zeilen — der Client reicht den Byte-Offset
weiter, jeder Schritt öffnet die Datei neu, liest die Kopfzeile (Spaltenzuordnung über
NAMEN, reihenfolgeunabhängig; BOM-tolerant) und macht per fseek weiter. Bulk-Upsert über
`PersonsModel::importCsvRows()` (Schlüssel nuLigaPersonId = CSV-Spalte InterneNr; nur bei
Änderungen schreiben; published nur beim Anlegen). Quelldatei-Analyse (17.07.2026):
99.529 Zeilen / 95.819 eindeutige Personen, ExterneNr 1:1 zur InterneNr, UTF-8, Semikolon.
Der Import übernimmt je Zeile auch die Vereinsmitgliedschaft in die Kindtabelle
(`MembershipsModel::importCsvRows`): Match über **VKZ + Mitgliedsnummer** (Verbund-Index;
Analyse: 99.310 eindeutige Paare, KEINE Kollisionen), Update nur bei Änderungen inkl.
pid-Umverknüpfung, Insert sonst, keine Löschung; Vereine werden per `ClubsModel::syncList`
mit angelegt (2.168 Vereine in der Datei). Spielgenehmigung → licenceState-Mapping:
Aktiv/Passiv/Sondermitgliedschaft/ohne Spielgenehmigung → ACTIVE/PASSIVE/SONDER/OHNE
(SONDER/OHNE sind neue Optionen); SpielgenehmigungVon/Bis → neue Felder.
Bewusste Entscheidungen: Geschlecht m/w/d/unbekannt → MALE/FEMALE/DIVERSE/'';
GeschlechtImSpielbetrieb bleibt Kürzel m/w/d, alles andere '' (ab 1.56.1: „unbekannt" passte
nicht in varchar(8) → Contaos Verbindung läuft mit TRADITIONAL/STRICT_ALL_TABLES, ein einziger zu
langer Wert wirft „Data too long" und der ganze Schritt endet mit 500 — Import stand bei 43 %).
Neue Werte im Export daher zuerst gegen die Spaltenlängen prüfen; Geburtsdatum voll nach birthyear (API-Sync überschreibt es dank applyBirthyear-Jahresregel
nicht); Mehrfachzeilen einer Person sind laut Analyse identisch, die erste gewinnt;
218 Zeilen ohne VereinNr/Mitgliedernummer ergeben nur Personen ohne Mitgliedschafts-Import.
ACHTUNG möglicher Ping-Pong: Die CSV nennt den Verband anders als die nu-API
(z. B. "LVA Schleswig-Holstein" vs. "SVB Schleswig-Holstein") — API-Sync und CSV-Import
überschreiben federationName daher wechselseitig (je 1 Update pro Lauf, unkritisch).
`externeNr` entspricht größtenteils der alten dewisID (tl_dwz_spi) — Matching ist
geplanter Folgeschritt (Stand 18.07.2026): Zweck ist zunächst das SPIELERBILD aus
tl_dwz_spi — die Karteikarte sucht heute per `DwzSpiModel::findOneBy('dewisID', NuId)`,
also mit der NU-Nummer gegen die alte DeWIS-Nummer → kann praktisch nie treffen; künftig
stattdessen über die externeNr der Person matchen. Später evtl. Zusammenführung beider
Tabellen — dafür braucht tl_dwz_spi aber erst Echtdaten (aktuell nicht vorhanden).
WICHTIG: Die AJAX-POSTs des Imports dürfen KEINEN X-Requested-With-Header tragen —
Contaos eigenes Ajax-System fängt solche Requests sonst mit "Missing Ajax action" ab,
bevor der key-Callback läuft (im Livetest gefunden und im Template gefixt).
Livetest 18.07.2026 (Endpunkte mit der echten 26,5-MB-Datei über die Backend-Session
getrieben; das Datei-Upload-Tool des Browsers ließ nur <10 MB zu, daher per JS-Fetch):
Lauf 1 in 85 s / 100 Schritte — 94.101 Personen neu, 1.718 aktualisiert (die vorhandenen
API-Personen, z. B. Aagaard ID 67 mit erhaltener uuid/DWZ), 97.627 Mitgliedschaften neu,
1.683 aktualisiert (VKZ+Mitgliedsnummer-Match auf die API-Datensätze, z. B. ID 74 mit
neuem spielgenehmigungVon); Lauf 2 (Idempotenz) in 64 s — 0 Writes, alles unverändert.
Backend geprüft: Suche nach Externer Nummer, neue Filter (DIVERSE/Verstorben/Nation),
volle Adress-/Datenschutzfelder am Datensatz. Die Import-UI selbst (Dateifeld + Template-JS)
sollte der User einmal mit der echten Datei gegentesten.

## Offene Punkte (Stand 17.07.2026, nach Sync-Optimierung)

0. **[ERLEDIGT + live verifiziert 17.07.2026] Refactoring der Frontend-Module**:
   Datenaufbereitung der vier Module in eigene Formatter-Klassen ausgelagert (7 neue Dateien
   in src/Helper, Module von 346/472/292/296 auf 208/335/141/188 Zeilen geschrumpft).
   Nebenbei: Blacklist-Totabfragen entfernt, log_message hinter wertungsportal_debuglog,
   Vereinssuche-Validierung nur bei Eingabe, Karteikarte mit API-Fehler-Guard, Turnier lädt
   die Verbandsliste nur noch für das Formular. Retest aller Ansichten bestanden:
   Spielersuche (2 Treffer inkl. GM), PKZ-Guard, Karteikarte (73 Zeilen + Foto),
   Vereins-Formular (kein Fehlhinweis mehr), Vereinssuche, Vereinsliste Rang+Alpha mit
   Umschalt-Links, Verbandsformular inkl. Navigation, Verbandsrangliste (Carlsen-Zeile
   identisch; nu-Timeout-Fehlerpfad sauber), Turnierformular (196 Verbands-Optionen),
   Turniersuche, Auswertung, Ergebnisse (Kreuztabelle), Scoresheet (Summen identisch),
   Fehlerpfad "No evaluation found".

1. **[BEHOBEN + live verifiziert] Spielersuche „Nachname, Vorname"**: „Müller, Karsten" → jetzt
   2 Treffer inkl. GM (vorher 0), mit und ohne Leerzeichen; Einzelname („Müller" → 686) und
   Formulareingabe („Faber, Lutz" → 1) unverändert korrekt. Fix: Analyse auf Rohstring (Komma
   bleibt erhalten), erst DANACH Nachname/Vorname einzeln sluggen.
2. **[BEHOBEN, Upload+Livetest offen] 500er bei PKZ-/ZPS-Suche**: Numerische Eingabe im
   Spieler-Suchfeld (z. B. „12345") → HTTP 500 „Undefined variable $param" (Spieler.php:117,
   Altfehler): Für typ=pkz/zps wurde nie ein $param gebaut, autoQuery crashte. Fix umgesetzt:
   Guard `isset($param)` + Hinweis über den fehler-Slot des Suchformulars („Suche nach
   Mitglieds-/ZPS-Nummern wird nicht unterstützt"). Nach Upload testen: spieler-2.html?search=12345
   → Hinweis statt Fehlerseite.
3. **[BEHOBEN + live verifiziert] Per-Datensatz-Syncs batched („Fund 2")**: Personen-,
   Mitgliedschafts-, Historien-, Auswertungs- und Partien-Syncs laufen als Bulk
   (neue Methoden: `PersonsModel::syncList`/`syncFromPlayerDtos`,
   `MembershipsModel::syncForPersons`, `PersonsTournamentsModel::syncEntries`,
   `EvaluationModel::syncPlayers`; `MatchesModel::syncForTournament` umgebaut, API.php reicht
   die Turnier-UUID durch). Messwerte nach Upload (17.07.2026): Turnierergebnisse Fordopen
   2789 → **59** Queries (DB 860 → 45 ms), Vereinsliste Hamburger SK 7521 → **457** Queries
   (DB 2794 → 66 ms), Auswertung 115, Scoresheet 59, Spielersuche 55. Inhalte identisch
   (Kreuztabelle, Rangliste, Karteikarte 73 Zeilen); Backend-Integrität geprüft (K. Müller:
   beide Mitgliedschaften korrekt). `upsertPlayer`/`upsertByVkz`/`upsertEntry` bleiben für
   Einzelfälle erhalten (Karteikarten-Historie läuft weiter per Datensatz — 211 Queries, ok).
4. **[BEHOBEN + live verifiziert] FIDE-Anreicherung gebündelt**: Neue
   `Helper::getFIDEDatenListe()` (eine IN-Abfrage auf tl_dwz_elo, gechunkt à 500) ersetzt die
   Einzel-SELECTs je Spieler in `setFIDEDaten` (Spieler-/Vereinsliste), `Verband.php`
   (Verbandsrangliste, vorher API::getFIDE je Spieler) und `Turnierauswertung.php`.
   `getFIDEDatenLokal`/`API::getFIDE` bleiben für Einzelabrufe (Karteikarte) erhalten.
   Messwerte (17.07.2026): Vereinsliste Hamburger SK 457 → **61** Queries (Gesamtbilanz seit
   Beginn: 7521 → 61), Turnierauswertung Fordopen 115 → **58**, Verbandsrangliste DSB Top 10
   Steady-State 58, Spielersuche 54. FIDE-Spalten (Elo/Titel) überall unverändert korrekt
   (Sarin/Carlsen/K. Müller gegengeprüft). ~55 Queries sind der Contao-Seiten-Grundstock.
   Rest-Hinweis: Ladezeit großer Listen ist der nu-API-Abruf selbst (heute auch mal 30-s-Timeout
   der nu-API beobachtet — Seite zeigt sauber die cURL-Fehlermeldung, Retry klappt); mit
   aktivem wertungsportal_cache (Produktion) nur beim Erstaufruf.
3. **[BEHOBEN + live verifiziert 17.07.2026] Vorschaumodus-Links**: Modul-Links und
   Formular-Actions werden über neue Helper-Methoden `get*seiteUrl()` gebaut (Router-generierte
   URL ohne .html-Suffix, im Vorschaumodus automatisch mit preview.php-Präfix, pro Request
   gecacht). Verifiziert: Ergebnisse→Auswertung-Klick, Spielername→Karteikarte und
   Scoresheet-Links behalten preview.php; Spieler- und Turniersuche-Submits bleiben in der
   Vorschau (Turniersuche 4409 Treffer); Normalmodus-Regression ok (Alias-Links, Klick und
   Formular-Submit funktionieren unverändert). Die Alias-Getter `get*seite()` bleiben BEWUSST
   für die URL-Fragment-Vergleiche und die relativen Location-Redirects in API.php/Verein.php
   (relative Location-Header funktionieren in beiden Modi — NICHT auf die Url-Variante
   umstellen, sonst doppeltes preview.php-Präfix!).
   Erledigt außerdem: Punkt „Erg. 0/" aus früherem Test war Testdaten-Artefakt (nie
   berechnetes Test GER); mit echten Auswertungsdaten rendert alles korrekt.

## Bereits verifiziert (Browsertests 17.07.2026)

Backend-Module inkl. Icons/Reihenfolge, Rotfärbung beim Toggler (Liste + Elternansicht, live in
beide Richtungen), Mitgliedschafts-Elternansicht (Kopfdaten, keine Zwischenüberschriften),
Syncs für Spielerliste, Karteikarte(+Historie), Verbändeliste und Vereinsliste (65 Spieler
SK Ladenburg → Personentabelle), Karteikarten-Fix (wins), Fehlerausgabe statt 404-Umleitung
bei Turnierauswertung.

Retest nach PlayerDefaults-Upload (17.07.2026): Turnierergebnisse-Seite rendert vollständig
(9 Spieler, Rundenspalten, kein 500er), Turnierauswertung zeigt die API-Fehlermeldung
("No evaluation found"), Scoresheet funktioniert, leere Turniersuche über 19 Monate liefert
178 Treffer ohne Fehlerseite (~3,3 s, 5184 Queries — vor der Sync-Optimierung).

Eingabe-Testrunde Frontend + Backend (17.07.2026, Chrome, eingeloggt als Webmaster):
- Spielersuche "Faber" → 10 Treffer; Karteikarte (Lutz Faber) rendert vollständig.
- Vereinssuche "Zwickau" → 1 Verband + 2 Vereine; Eingabevalidierung greift
  ("Zwickau<script>" wird abgewiesen, kein Redirect/XSS).
- Verbandsliste: Top 10 männlich (10 m), Top 10 weiblich (10 w), Altersfilter 0–18 —
  Filter korrekt angewandt (Geschlecht-Radio-Werte sind m/f, NICHT m/w).
- Turniersuche Stichwort "Senioren" → 3 Treffer (case-insensitiv).
- Backend WP|Personen: Suche per FIDE-ID → 1 Treffer; Publish-Toggle färbt Zeile live rot
  und zurück; Mitgliedschafts-Elternansicht zeigt Kopfdaten + Verein.
- Backend WP|Turniere: Liste durch die Frontend-Suchen gefüllt (bestätigt Batch-Insert-Sync
  mit Echtdaten end-to-end); Auswertungsstatus-Filter NOT_RATED → 15 Treffer.
- Keine Bundle-Fehler gefunden. Nebenbeobachtungen: das FE-Suchformular verliert beim ersten
  Submit direkt nach Seitenladung gelegentlich die Eingabe (Automations-Timing, kein Bug, 2.
  Versuch klappt stets); ein nu-Turnier hat leeren Namen "-" (Datenqualität nu); Contao-
  Filter im BE bleiben in der Session aktiv, Reset nur über das "Filter zurücksetzen"-Icon
  (nicht über "Zurücksetzen"-Button) — Contao-Standardverhalten.

Testrunde nach Such-Fix-Upload (17.07.2026): „Müller, Karsten" (mit/ohne Leerzeichen) → 2 Treffer
inkl. GM; Regression „Müller" → 686; Formulareingabe „Faber, Lutz" → 1 Treffer. Klickstrecken:
Karteikarte GM K. Müller (2 Mitgliedschaften, aktiv+passiv, korrekt), Verein Hamburger SK
(765 Mitglieder, rendert, aber langsam — siehe Offene Punkte #3), Vereinssuche „Bremer" → 4,
Bremer SG rendert, Verbandsliste Hamburg Top 25 (Carlsen #1), Turniersuche mit Verbandsfilter
zps=400 → 98 Treffer, Mannschaftsturnier ohne Auswertung zeigt saubere API-Fehlermeldung.
Dabei gefunden: 500er bei numerischer Suche (Offene Punkte #2, gefixt).

Lasttest mit vollen Echtdaten (17.07.2026, nu-Produktivschnittstelle in den Bundle-Einstellungen):
- Spielersuche „Müller" → 686 Treffer, rendert vollständig.
- Große Turniersuche (leer, 01/2025–12/2026) → **7218 Turniere**, rendert ohne Timeout/Fehlerseite
  (früher der kritische Fall). Symfony-Profiler: nur **68 DB-Queries** (Batch-syncList greift!),
  ~1,7 s. ACHTUNG Fehldeutung vermeiden: die „~14800" in der Debug-Toolbar sind DEPRECATION-Logs
  (Framework-Rauschen, 0 Errors, in Produktion aus), NICHT Queries.
- Klickstrecke (Echtdaten): Turniersuche „Fordopen" → Turnierauswertung (77 Spieler, echte
  DWZ-alt/neu/Leistung) → Karteikarte Jonas Schwibbert (**72 Turniereinträge 2010–2026**, kein
  500er) → Scoresheet 30. Fordopen 2025 (7 Runden, Summen) → Turnierergebnisse (Kreuztabelle
  82 Spieler). Alle Seiten korrekt. Einziger Wermutstropfen: Turnierergebnisse = 2789 Queries
  (Matches-Sync nicht batched, siehe Offene Punkte #2).

Sync-Optimierung nach Upload verifiziert (17.07.2026, Symfony-Profiler): Alle API-Abgleiche
schreiben nur noch bei tatsächlichen Änderungen (`ApiSyncTrait::applyApiFields`), syncClubs/
syncTournaments laufen über Bulk-Methoden (`syncList` mit Batch-INSERT). published wird nur
noch beim Anlegen gesetzt (manuell deaktivierte Datensätze bleiben deaktiviert). Messwerte
vorher → nachher: Turniersuche-Formular 4826 → 53 Queries (3,1 → 0,6 s), leere 19-Monats-Suche
5184 → 54 Queries (3,3 → 0,85 s, 178 Treffer vollständig), Verbandsseite 53 Queries,
Turnierergebnisse 139 Queries, Karteikarte (inkl. Historie-Sync) 80 Queries. Alle Seiten
inhaltlich unverändert korrekt (Verbändeliste inkl. Bugfix-Verbände, Karteikarte mit
Mitgliedschaft/FIDE/Historie).
