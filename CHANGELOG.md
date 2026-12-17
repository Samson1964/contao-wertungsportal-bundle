# Wertungsportal Changelog

## Version 2.0.0 (in Arbeit, Zweig 2.x)

* Add: **Wertungsarchiv** (ELOBASE, DeWIS, Wertungsportal) in einer eigenen, zweiten Datenbank
  (`WERTUNGSARCHIV_DATABASE_URL`, `WERTUNGSARCHIV_PFAD` in `.env.local`); Tabellen außerhalb
  von Contaos DCA, angelegt mit `wertungsportal:archiv-schema`
* Add: Import der Übergabe mit `wertungsportal:archiv-import <archiv>` (Prüfsummen, blockweise,
  wiederholbar): Turnierliste, Personen samt Brücke zwischen den Archiven, Kartei
* Add: Gesamtpersonen aus den Kanten der Brücke: `wertungsportal:archiv-personen`
* Add: Schalter **Zugriff auf das Wertungsarchiv** in tl_member (contao:migrate) — die Ausgabe
  des Archivs sehen nur angemeldete Mitglieder mit diesem Schalter
* Add: **Freigaben im Wertungsarchiv** (TODO 07.12.2026): Mit dem Schalter sieht ein Mitglied die
  Archivturniere ganz, die Archivdaten von Personen (Karteikarte, Archiv-Karteikarte, Archivtreffer der
  Suche) aber nur die EIGENEN. Neue Felder in tl_member (contao:migrate): **Eigene NU- oder G-Nummer** (G für Spieler ohne NU-Nummer; leer:
  Zuordnung über die E-Mail des Kontos, wenn genau ein Spieler sie führt), **Eigene Wertungsarchiv-Daten
  freigeben**, **Zugriff auf fremde Wertungsarchiv-Daten** (zusätzlich die Daten derer, die freigegeben
  haben). Nur im Backend einstellbar
* Add: Backend-Modul **Wertungsarchiv**: Überblick, Suche nach Gesamtpersonen, Archivpersonen und
  Kanten einer Gesamtperson, Prüffälle; Kanten ablehnen oder wieder bestätigen
* Add: Ausgabe des Archivs — nur für Mitglieder mit Zugriff: ältere Turniere aus ELOBASE und DeWIS
  auf der Karteikarte (Regel „jüngste Quelle“, Turniere vor der ersten Mitgliedschaft gekennzeichnet),
  Karteikarte `spieler/G<Nummer>` für Spieler ohne NU-Nummer, Archivtreffer in der Spielersuche,
  Archivturniere unter `turniere/A<Nummer>` und alten ELOBASE-Codes
* Add: Ergebnisse der Archivturniere (`turniere/A<Nummer>/Ergebnisse`) als Kreuztabelle oder
  Rundenansicht
* Add: **Archivwerte im DWZ-Diagramm** der Karteikarte (grau hinterlegt, ohne geschätzte Leistung),
  Diagramm auch auf der Archiv-Karteikarte `spieler/G<Nummer>`
* Add: **Monatlicher Abzug des Wertungsportals**: `archiv-import wp` erklärt Brücken, die der neue
  Abzug nicht mehr führt, für „entfallen“ (Schemafassung 4, Spalte `archiv_kante.gesehen` —
  `archiv-schema --force`), schützt Klarnamen vor Hash- und Leernamen und meldet Turniere und
  Personen, die nicht mehr in der Übergabe stehen
* Add: Archivzeilen der Karteikarte (Spalte Nr.) und der Archiv-Karteikarte (Spalte Quelle) zeigen ein
  **Archivsymbol** vor „ZDB“, „DeWIS“ bzw. „Portal“, linksbündig
* Add: Archivturniere mit den Spalten **E** (Entwicklungskoeffizient) und **Gegn.** (Gegnerschnitt)
* Add: Import der ELOBASE-Kartei übernimmt `erg_turnierleistung`, `erg_gegnerschnitt` und
  `erg_e_koeffizient`, sobald die Aufbereitung sie liefert (Rückfrage R5)
* Add: `archiv-import elobase` liest `dewis_ersatz.jsonl` (Rückfrage R1) und legt für ELOBASE-Personen,
  deren DeWIS-ID in DeWIS gelöscht wurde, eine Kante zur Ersatzperson an (Quelle `dewis_ersatz`,
  37 Kanten); nicht mehr geführte Ersatzkanten werden „entfallen“
* Add: **Reklamationen im Wertungsarchiv** — Fahne hinter jedem Archiveintrag der Karteikarte, Dialog mit
  zehn Gründen und Bemerkung, Knopf „Turnier fehlt?“ unter der Tabelle. Ablage nur in
  `var/wertungsarchiv/reklamationen.jsonl`; reklamierte Zeilen tragen die Marke „reklamiert“, erneutes
  Reklamieren zeigt die bisherigen Meldungen (ohne Namen). Route `POST /wertungsportal-api/archiv-reklamation`
* Add: Nächtlicher Cronjob (5:15 Uhr) mailt dem Webmaster (`adminEmail`) die neuen Archivreklamationen
* Add: ELOBASE-Einträge aus älteren ZDB-Abzügen tragen den Abzug in der Spalte Nr. („ZDB 8/1998“); die
  Archivturnier-Seite nennt die Herkunft des Turnierkopfs
* Add: Besuchte Turnierlinks der Karteikarte erscheinen violett
* Add: ELOBASE-Turniere mit dem Kennzeichen `dublette` (ältere Fassung desselben Turniers unter anderem
  Code, `erg_dublette_von`, Rückfrage R6) erscheinen in keiner Karteikarte; ihre Turnierseite verweist auf
  die gültige ZDB-Fassung
* Change: Turniere vor der ersten Mitgliedschaft tragen die Marke „vor 1. Anmeldung“ statt der grauen
  gestrichelten Linie links von „Nr.“
* Add: Ergebnisse der Archivturniere zeigen die **Farbe** (Rückfrage R3) wie die Ergebnisse von nu —
  Rundenansicht hell/dunkel hinterlegt, Kreuztabelle weiß/grau, Tooltip „mit Weiß/Schwarz“;
  ELOBASE führt keine Farbe, dort bleibt die Ansicht wie bisher
* Change: E erscheint ohne „.0“ und mit Komma („28“, „39,3“)
* Change: `doctrine/dbal` ist jetzt eine direkte Abhängigkeit (^3.3 || ^4.0)
* Fix: **DeWIS gegen Portal wird je Karteizeile entschieden, nicht je Turnier.** nu führt Spieler ohne
  NU-Nummer nur anonymisiert (DWZ vorher eingeklammert, ohne Index und neue DWZ). Bisher verdrängte ein
  solches Portalturnier die vollständige DeWIS-Zeile: Die Karteikarte `spieler/G<Nummer>` zeigte
  „Portal“ ohne neue DWZ, die Karteikarte mit NU-Nummer verlor die Zeilen ganz (etwa nach Jahren
  ohne Mitgliedschaft). Jetzt verdrängt nur noch eine Portalzeile derselben Person, die nu live zeigt
  (Karteikarte mit NU-Nummer) bzw. die eine neue DWZ hat (Karteikarte G<Nummer>)
* Fix: Ebenso **ELOBASE gegen DeWIS je Karteizeile**: DeWIS hat beim Import der ELOBASE-Turniere
  2011 bis Juli 2013 einzelne Spieler einer anderen oder zweiten DeWIS-Person zugeordnet. Deren
  ELOBASE-Zeile fiel bisher ganz von der Karteikarte (298 Zeilen bei 91 Personen); jetzt entfällt sie nur,
  wenn dieselbe Person im DeWIS-Turnier steht

## Version 1.64.3 (2026-12-17)

* Fix: **Rangliste des DBSB (`/dwz-verbaende/L00`) zeigte den falschen Wertungsreferenten und „Unbekannter
  Verband"** — der Referent ist unter L0001 eingetragen (so steht der DBSB im Vereinsbestand und bei nu), die
  Rangliste fragte aber nach L0000 und landete beim DSB („Für diesen Verband ist niemand gesondert eingetragen").
  `Helper::vkzKette()` führt nach L0000/M0000 jetzt L0001/M0001 (`Helper::SONDERVERBAENDE`), und
  `Referentenbaum::zustaendig()` wertet diesen Eintrag als den Verband selbst. Den Namen für Titel und
  Überschrift holt die Rangliste unter `Helper::verbandseintrag()` (L0001 statt L0000), ersatzweise aus der
  Verbandsnavigation. Gilt ebenso für die Schwalbe (M00/M0001). Nach dem Einspielen nichts weiter zu tun

## Version 1.64.2 (2026-12-15)

* Change: **Abrufe bei nu tragen eine Kennung (User-Agent)** `DSB-Wertungsportal (schachbulle/contao-wertungsportal-bundle)`
  — Tokenanfragen, Schnittstelle und Zip-Downloads (`OAuth2Client::USER_AGENT`). Bis 1.64.1 gingen sie ganz
  ohne User-Agent hinaus. Am 15.12.2026 sperrte Akamai vor nu den Server von schachbund.de (HTTP 403 für Token
  und Abfragen), während andere Adressen durchkamen; ob die fehlende Kennung der Grund war, ist nicht belegt.
  Die Kennung macht die Abrufe für nu zuordenbar und läßt sich in einer Freigabe nennen. Nach dem Einspielen
  nichts weiter zu tun

## Version 1.64.1 (2026-12-15)

* Fix: **Sperrseite vor der nu-Schnittstelle weckt den Notbetrieb.** Akamai, der Vorschaltdienst von nu,
  weist Anfragen derzeit mit HTTP 403 und einer HTML-Seite „Access Denied" ab. Bis 1.64.0 galt das als
  gewöhnliche Fehlantwort: Vereinssuche, Vereinslisten, Spielersuche und Verbandsnavigation blieben leer,
  die Karteikarte zeigte den Text der Sperrseite. Jetzt wie bei 502/503/504 Zwischenspeicher bzw. örtlicher
  Bestand mit Hinweis und eine Zeile im Systemprotokoll (`API::istSperrseite()`). Ein 403 mit JSON von nu
  bleibt ein Fehler. Die Sperre selbst muss nu aufheben. Nach dem Einspielen nichts weiter zu tun

## Version 1.64.0 (2026-12-14)

* Add: **Turnierende in der Turnierhistorie im Backend** (WP | Personen → Turnierhistorie). Die Liste zeigt
  das Enddatum vor dem Turniernamen. Das Bearbeitungsformular zeigt über der Turnier-UUID die
  Anzeigefelder „Turnier“ (Name, bisher nur die UUID) und „Turnierende“. Beides kommt aus der Turniertabelle
  (WP | Turniere) und wird dort geändert; die Turnierhistorie bekommt keine neue Spalte. Format nach dem Datumsformat der Contao-Einstellungen.
  Nach dem Einspielen nichts weiter zu tun (kein migrate, kein assets:install)

## Version 1.63.0 (2026-12-11)

* Add: **Mitgliedergruppe gleich nach dem Spieler-Import abgleichen.** Ist der CSV-Import des
  Mitgliederbestands (`Vereine__Vereinsmitglieder__…`) unter WP | Personen fertig, ordnet das Bundle die
  „Mitgliedergruppe für DSB-Mitglieder" sofort neu zu, statt bis zum nächsten Monatslauf zu warten. Das
  Ergebnis steht in der Ergebnisbox der Importseite und im Systemprotokoll. Nach den Dateien der
  Spielgenehmigungen geschieht nichts (sie enthalten keine Adressen); ohne eingestellte Gruppe auch nicht.
  Der monatliche Cronjob und `wertungsportal:mitgliedergruppe` bleiben. Nach dem Einspielen nichts weiter
  zu tun (kein migrate, kein assets:install)

## Version 1.62.0 (2026-12-07)

* Change: **Ab 01.01.2027 kein Geburtsjahr in den DWZ-Dateien** des Bundles. Die Spalte bzw. das
  Feld bleibt stehen und ist leer: `spieler.csv` der CSV-Archive, Feld 8 der `SPIELER.TXT` der
  DOS-Archive (die README.TXT sagt es), Feld 6 der Swiss-Chess-Dateien in allen drei Fassungen,
  auch bei den Sätzen der übrigen FIDE-Spieler. Maßgeblich ist der Stand der Datei (Converter: Tag
  des Laufs, Swiss-Chess: Datum der Quell-CSV); ältere Dateien und die Originalarchive von nu
  bleiben unverändert. Regel in `Helper\Geburtsjahr`, Doku in `docs/dwz-dateien.md`. Nach dem
  Einspielen nichts weiter zu tun (kein migrate, kein assets:install)

## Version 1.61.1 (2026-11-25)

* Fix: DWZ-Archiv-Suche — „Nachbardateien“ zählt den nächsten Tag mit. Mit 1 und ohne Datei am
  gesuchten Tag kamen zwei Tage davor und zwei danach, jetzt einer davor und einer danach
* Change: DWZ-Archiv-Suche mit eigener Gestaltung statt Bootstrap-Klassen (das Theme auf
  schachbund.de lädt kein Bootstrap): Formular als Kasten mit gleich hohen Feldern, eine Tabelle
  für alle Formate mit Zwischenzeilen statt einer Tabelle je Format, Dateien desselben Tags in
  einer Zeile, genauer Treffer hinterlegt, Spalte „Quelle“ als Tooltip am Dateinamen. Auf dem
  Handy stehen Abstand und Größe unter Stand und Dateiname. Nach dem Einspielen `assets:install`
  und `cache:clear` (Twig-Vorlage)

## Version 1.61.0 (2026-11-25)

* Add: **Frontend-Modul „DWZ-Archiv-Suche“** (`wertungsportal_dwzarchiv`): Datum, Verband und Format
  wählen, angezeigt werden die Dateien zu diesem Tag, sonst die nächsten davor und danach mit dem
  Abstand in Tagen. Liest `files/wertungsportal/downloads` und `files/dewis` direkt (ohne
  Dateiverwaltung), neue Dateien erscheinen ohne Pflege. Verband fest einstellbar (Unterseiten der
  Landesverbände), Formate wählbar, Nachbardateien, Block „Neueste Dateien“. Swiss-Chess in vier
  Gruppen (bis 7, 8 und 9, 10.0 bis 10.02, ab 10.03). Fragment-Controller mit Twig-Vorlage, läuft
  unter 4.13 und 5.7 (`docs/dwz-archiv-suche.md`)
* Add: Auslieferung der Archivdateien über `/wertungsportal-api/dwz-archiv/…` — nur Dateien nach dem
  Namensmuster innerhalb der Basisordner, sonst 404
* Add: Konsolenbefehl `wertungsportal:dwz-archiv` — baut den Index auf und zeigt Bestand, Lücken und
  unpassende Dateien. Nach dem Einspielen: `contao:migrate` (vier Spalten in `tl_module`),
  `assets:install`, `cache:clear`

## Version 1.60.1 (2026-11-23)

* Fix: Fassung für Swiss-Chess ab 10.03 — Zeichen außerhalb der bisherigen Codepage (Š, ý, ø, Ó …)
  stehen wieder als Grundbuchstabe in der Datei. Mit „Š“ fand Swiss-Chess 10.04 „Šakota“ nicht, und
  „Š“ läßt sich dort nicht eingeben. Umlaute, ß, é, á, ñ usw. bleiben in windows-1252; geprüft in
  Swiss-Chess 10.04: Umlaute richtig (die Fassung ab 10.0 zeigt sie dort falsch)

## Version 1.60.0 (2026-11-23)

* Add: **Swiss-Chess-Hintergrunddateien für Swiss-Chess ab 10.03** als drittes Archiv
  `swiss1003/dsb-swiss1003_JJJJMMTT.zip` (Export `export/swiss1003/dsb-swiss1003.zip`, Dateien
  `fdsbJJMMTTw`): Namen und Vereine in windows-1252 („ANSI“) statt CP437, damit 10.03 die Umlaute
  richtig zeigt; Š, á, ý, ø und Ó bleiben erhalten. Eimer, Sortierung und Index wie in der Fassung ab
  10.0 (gegen den Export vom 18.11.2026: SWX byte-gleich, alle Zahlenfelder gleich). Die Dateien von
  swiss-chess.de sind ab 10.03 verschlüsselt und nicht nachbaubar — ob 10.03 diese unverschlüsselte
  Fassung liest, ist noch nicht in Swiss-Chess geprüft (`docs/swiss-chess.md`)

## Version 1.59.0 (2026-11-18)

* Add: **Akademische Titel** aus dem monatlichen Spieler-Import (Spalte „Titel") erscheinen an
  den Spielernamen: in Listen hinten an („Müller, Hans, Dr.") — Spielersuche, Vereinsliste,
  DWZ-Listen der Verbände, Bestenliste, Turnierauswertung, -ergebnisse, Spielberichtsbogen —, in
  den Überschriften von Karteikarte und Spielberichtsbogen vorn („Dr. Hans Müller"). Die Titel
  werden einmal je Seitenaufruf geladen (rund 2.700 Personen)
* Add: Vereinslisten-Schnittstelle liefert das Feld `akademischerTitel` (`titel` bleibt der FIDE-Titel)

## Version 1.58.0 (2026-11-14)

* Add: **Alte Turniercodes aus DeWIS** (Export aus portal64, 66.685 Turniere) in der neuen Tabelle
  `tl_wertungsportal_altcodes`, übernommen mit dem Befehl `wertungsportal:turniercodes <datei>`
  (latin-1 oder UTF-8, `--dry-run`, beliebig oft). Backend: Wertungsportal → Alte Turniercodes
* Add: Alte Adressen mit Turniercode (`turniere/C619-C05-WAM.html`, `…/Ergebnisse.html`, alter
  Spielberichtsbogen) leiten dauerhaft (301) auf die neue Turnierseite weiter; tragen mehrere
  Turniere denselben Code, zeigt die Seite eine Auswahl
* Add: „Erste Berechnung am" und „Alter Turniercode" im Kopf von Auswertung, Ergebnissen und
  Spielberichtsbogen für die aus DeWIS übernommenen Turniere

## Version 1.57.0 (2026-11-12)

* Change: Die Kopie jeder Reklamation an den DSB-Admin geht als **Cc** statt als Bcc — der
  Wertungsreferent sieht, daß der DSB mitliest. Die Adresse bleibt die aus den Einstellungen
* Change: „Erste Berechnung am" erscheint in Turnierauswertung, Turnierergebnissen und
  Spielberichtsbogen nur noch mit einem Datum. Die Zeile stand bisher immer auf „unbekannt": nu
  liefert dieses Datum nicht (nur das der letzten Berechnung)
* Fix: „Letzte Berechnung am" stand auf „unbekannt", wenn nu die Zeit mit Millisekunden liefert
  („2026-11-12T08:44:09.363") — Sekundenbruchteile werden jetzt übergangen

## Version 1.56.1 (2026-11-02)

* Fix: **Spieler-Import aus der Vereinsmitglieder-CSV brach bei 43 % mit einem 500er ab.** Im Export
  vom 02.11.2026 steht bei zwei Personen „unbekannt" als Geschlecht im Spielbetrieb — neun Zeichen für
  eine Spalte mit acht. Contaos strikter SQL-Modus verwirft dann den ganzen Schritt („Data too long").
  Übernommen werden jetzt nur die Kürzel m/w/d, alles andere bleibt leer

## Version 1.56.0 (2026-11-02)

* Fix: **Spielersuche mit kurzem Nachnamen und Vornamensanfang fand nichts** („Li, Nat", „Ma, Yu").
  nu vergleicht den Vornamen nur vollständig (Vorgang SPS-33996), und die örtliche Suche springt erst
  ab drei Zeichen Nachname ein. Bei kürzeren Nachnamen wird jetzt nur nach dem Nachnamen gefragt und
  der Vornamensanfang im Portal gefiltert (ohne Rücksicht auf Groß-/Kleinschreibung und Umlaute)
* Add: Spielersuche ohne Treffer zeigt „Keine Spieler gefunden." mit Tipps (Nachnamensanfang, andere
  Schreibweise bei Umlauten und Doppelnamen) — bisher blieb die Seite unter dem Formular leer
* Fix: **Spielberichtsbogen bei Sonderwertung:** Hatte ein Spieler für seine Gegner mit seiner
  Turnierleistung gezählt, stimmten die Schwarzpartien nicht (`1 − expected` gilt nur ohne
  Sonderwertung). Die Zeilen ergaben z. B. 3,026 statt 2,368. Schwarzpartien werden jetzt mit der
  eigenen DWZ gegen den Wert von Weiß gerechnet; ob Weiß mit seiner Leistung zählte, entscheidet die
  Summe `winsExpected`. Die DWZ-Spalte zeigt in diesem Fall die Leistung, hervorgehoben und mit Hinweis
* Fix: **Karteikarte zeigte bei Vereinen des Bezirks Neckar-Fils „Verband: Kreis Esslingen/Göppingen"**.
  Die Mitgliederverwaltung führt diesen Kreis mit der VereinNr `C03`, der Nummer seines Bezirks; der
  CSV-Vereinsimport legt daraus eine dreistellige Zeile an, und die Abfrage nahm ohne Sortierung die
  erste passende Zeile. Bei gleicher Nummer gewinnt jetzt die fünfstellige Verbandszeile von nu
* Fix: Fußzeile der Formularmails endete ohne Namen im Mitgliedskonto mit „Eine Antwort auf diese
  E-Mail geht direkt an ." — jetzt steht dort die Adresse

## Version 1.55.1 (2026-10-19)

* Fix: **Reklamation ohne Leerzeilen, Schreibmarke mitten in „Mit freundlichen Grüßen"** (Fehlerbericht
  vom 14.10.2026). Der vorbereitete Text reist im Attribut `data-text`; Contaos Markup-Minimierung macht
  außerhalb von pre/textarea/script/style aus jedem `\n\n` ein `\n` — auch in Attributen. Zeilenumbrüche
  und Tabulatoren gehen jetzt als Zeichenreferenz (`&#10;`, `&#9;`) ins Attribut. Das Skript setzt die
  Schreibmarke außerdem unter die Zeile „Was stimmt nicht?" statt auf eine feste Zeichenzahl. Betrifft
  auch `data-info` bei „Logo/Infos ändern"
* Fix: Die Prüfung „unverändert abgeschickt" auf dem Server übersieht Leerzeilen und Einrückungen — eine
  Seite, die noch mit der alten Fassung ausgeliefert wurde, kommt sonst mit einer leeren Reklamation durch
* Fix: **„Vereine" hinter einem Bezirk** in der Verbandsnavigation (z. B. 284 Maindreieck) zeigte die
  Mitglieder aller Vereine unter dem Namen des ersten Treffers (SV Würzburg). Jede dreistellige
  Kennziffer gilt jetzt als Verband; die Seite listet die Vereine darunter
* Change: **Logo und Spielerbild in schmalen Fenstern** (unter 620 px) stehen kleiner (höchstens 140 px)
  ÜBER den Angaben statt daneben; die Kopftabellen zeigen „Bezeichnung – Wert" untereinander — kein
  seitliches Scrollen mehr. Ohne eigenes Bild (Platzhalter oder Standardbild aus den Einstellungen)
  fällt das Bild dort weg; „Foto ändern" / „Logo/Infos ändern" bleibt für angemeldete Mitglieder stehen.
  Der Kopf der Vereinsseite ist dafür wie die Karteikarte aufgebaut (Flex statt rowspan-Zelle), beide mit
  den gemeinsamen Klassen `wp-kopf`, `wp-kopf-bild`, `wp-kopf-daten`
* **Einspielen:** Ordner kopieren, `assets:install` (geänderte `default.css` und `reklamation.js`),
  kein migrate. Wer `wertungsportal_verein.html5` oder `wertungsportal_spieler.html5` im Theme angepasst
  hat: Die Kopfbereiche haben neues Markup

## Version 1.55.0 (2026-10-13)

* Add: **Verbände kommen wieder von nu** — über den neuen Endpunkt `/dwz/dwzliste/federations`
  (Auskunft von nu vom 12.10.2026: Die Vereinsliste liefert seit dem Release am 07.10.2026 mit Absicht
  nur noch Vereine). Landesverbände, Bezirke und Kreise erscheinen damit wieder in Verbandsnavigation,
  Turniersuche, Vereinssuche und den Überschriften der Ranglisten — auch dort, wo der örtliche
  Vereinsbestand sie nicht mehr hatte. Umbenennungen, neue und aufgelöste Verbände kommen von selbst an.
  Doku: `docs/verbaende.md`
* Change: **Die Verbände tragen die Namen von nu.** Die Landesverbände heißen „Baden", „Bayern",
  „Sachsen" … statt „Badischer Schachverband e.V." usw. — in Navigation, Ranglisten und den Listen der
  Wertungsreferenten. Der Vereinsbestand wird beim nächsten Abgleich mit umbenannt
* Change: Rangfolge der Verbandsquellen: Struktur von nu (wenn sie alle 17 Landesverbände enthält),
  sonst örtlicher Vereinsbestand, darunter die feste Liste. Die Zwischenlösung aus 1.54.1 ist damit
  nur noch der Rückfall bei gestörter Schnittstelle
* Change: Die 17 Kreise in Württemberg haben bei nu keine eigene Kennziffer (sie tragen die ihres
  Bezirks) und werden deshalb nicht als eigene Verbände geführt. `000` Deutschland, `001` Schachjugend,
  `K00` Ausland, `L00` DBSB und `M00` Schwalbe werden nicht übernommen — DBSB und Schwalbe laufen
  weiter über `L0001`/`M0001`
* Add: Rohdaten-Download „Alle Verbände (Landesverbände, Bezirke, Kreise)"; „Alle Vereine und
  Verbände" heißt jetzt „Alle Vereine"
* Change: **Wertungsportal → Zwischenspeicher**, Suchart „Verein" mit `00000` verwirft neben der
  Vereinsliste auch die Verbandsstruktur
* Change: **Spielersuche:** Der Hinweis unter dem Feld nennt die Schreibweise ausdrücklich — Nachname
  oder dessen Anfang, optional nach einem Komma der Vorname („Müller", „Mül", „Müller, Karsten")
* **Einspielen:** Ordner kopieren (kein migrate, kein assets:install). Danach unter
  **Wertungsportal → Zwischenspeicher** Suchart „Verein", Wert `00000`, „Gefundene Einträge löschen" —
  sonst zeigt das Frontend noch bis zu einer Woche die Liste ohne Bezirke und Kreise. Der erste Aufruf
  einer Verbands- oder Turniersuchseite danach holt Vereinsliste und Verbandsstruktur neu und legt die
  fehlenden Verbände im Vereinsbestand an

## Version 1.54.1 (2026-10-08)

* Fix: **Verbände fehlten in Navigation und Auswahl.** Seit dem 07.10.2026 liefert nu unter
  `/dwz/dwzliste/clubs` keinen einzigen Verbandseintrag mehr (gemessen am 08.10.: 2.190 Einträge,
  keiner mit Kennziffer auf `00`; 195 fehlten). Die Ergänzung `API::BugfixVerbaende()` kannte nur die
  14 Landesverbände, die schon immer fehlten — jetzt auch **Baden (10000), Hessen (50000) und
  Sachsen (F0000)**
* Fix: **Bezirke und Kreise** (10100 Mannheim, 21000 Mittelfranken …) kommen jetzt aus dem örtlichen
  Vereinsbestand, der den letzten Stand von nu trägt — nur veröffentlichte, nicht gelöschte
  Einträge, nie `00000`. Der Bestand geht der festen Liste vor: Ein im Backend berichtigter Name
  bleibt stehen. Liefert nu die Verbände wieder, tut die Ergänzung nichts. Doku: `docs/verbaende.md`
* Add: **Wertungsportal → Zwischenspeicher**, Suchart „Verein" mit dem Wert `00000` verwirft die
  Liste aller Vereine und Verbände (liegt bis zu einer Woche im Zwischenspeicher) — bisher ging das
  nur über das Leeren des gesamten Zwischenspeichers
* Change: Die Einzelabfrage eines Verbandes vergleicht die Kennziffer als Zeichenkette
* **Einspielen:** Ordner kopieren (kein migrate, kein assets:install). Danach unter
  **Wertungsportal → Zwischenspeicher** Suchart „Verein", Wert `00000`, „Gefundene Einträge
  löschen" — sonst zeigt das Frontend noch bis zu einer Woche die Liste ohne Verbände. Bezirke und
  Kreise pflegt nu nicht mehr: Änderungen künftig unter **Wertungsportal → Vereine** nachziehen

## Version 1.54.0 (2026-10-06)

* Add: **„Foto ändern"** unter dem Spielerbild der Karteikarte und **„Logo/Infos ändern"** unter dem
  Vereinslogo — Formulare im Dialog wie die Reklamation, nur für angemeldete Mitglieder. Sie ersetzen
  die mailto-Links „Foto senden" und „Logo senden". Empfänger ist der DSB-Admin, auf Wunsch geht eine
  Kopie an das Mitglied. Foto: Betreff, Bilddatei, Nachricht. Verein: Betreff, Logo, Homepage und
  „Über den Verein" (TinyMCE), vorbelegt mit den hinterlegten Angaben. Doku: `docs/aenderungen.md`
* Add: Dateianhänge nur als Bild (JPEG, PNG, GIF, WebP — am Inhalt geprüft), höchstens 5 MB; die Datei
  wird nirgends abgelegt, sondern unter einem vom Bundle gebildeten Namen an die Mail gehängt. Neue
  Route `POST /wertungsportal-api/aenderung`; die Meldungen stehen im Backend unter „Reklamationen"
* Add: **Mitgliedergruppe für DSB-Mitglieder** (Einstellungen): Ein monatlicher Cronjob gibt sie jedem
  Mitglied, dessen E-Mail-Adresse im Spielerbestand vorkommt (`email1` oder `email2`), und nimmt sie
  den übrigen. Von Hand: `wertungsportal:mitgliedergruppe`, mit `--dry-run` zum Ansehen. Bei leerem
  Spielerbestand geschieht nichts. Doku: `docs/mitgliedergruppe.md`
* Change: Beim Referenten erscheint in allen Ausgaben **nur noch die Funktions-E-Mail**. Die
  E-Mail-Adressen aus der Adressverwaltung (meist private) werden nirgends mehr angezeigt; ohne
  Funktions-E-Mail steht keine E-Mail-Adresse da. Reklamationen erreichen den Referenten weiterhin
* Change: Tabelle, Baum und Gliederung der Referenten führen **auch die unbesetzten Verbände** auf,
  mit dem Vermerk „nicht besetzt"
* Change: **Reklamation:** Wird im Formular nichts verändert, wird nichts abgesendet (geprüft im
  Browser und auf dem Server); dasselbe gilt für „Logo/Infos ändern"
* Change: Der Hinweis auf den fälligen Spieler-Import erscheint nach **30 Tagen** (bisher ab dem 32.)
  und spricht von „Spieler" statt „Personen"
* Change: Hilfetext des Spieler-Imports nennt die drei Exportdateien mit ihren Originalnamen in der
  Reihenfolge des Imports (Vereinsmitglieder, Abgemeldete, Angemeldete)
* **Einspielen:** `assets:install` (neues Skript `js/aenderung.js`, Stile) und `cache:clear`
  (neue Route, neuer Cronjob, neuer Befehl). Kein migrate. Danach unter Einstellungen die
  Mitgliedergruppe wählen und einmal `wertungsportal:mitgliedergruppe --dry-run` ansehen. Bei den
  Referenten die Funktions-E-Mail eintragen — sonst steht dort keine E-Mail-Adresse mehr

## Version 1.53.0 (2026-09-30)

* Add: **Zuständiger Wertungsreferent bei Spielern, Vereinen, Verbänden und Turnieren**, jeweils mit
  Herkunft **API** (von nu) oder **Lokal** (aus „Referenten"). nu liefert nur bei Turnieren einen
  (den Auswerter); fehlt er, steht der lokale da, weicht er ab, der lokale zusätzlich. Karteikarte:
  Zeile „Zuständiger Wertungsreferent" (bisher fest „-") über den Verein der aktiven Mitgliedschaft;
  Verein: neue Zeile im Vereinskopf; Verband: Kennzeichnung am Block unter der Rangliste. Neue Klasse
  `Helper\Zustaendigkeit`, Doku `docs/referenten.md`
* Add: Reklamationen zu Karteikarte und Verein gehen an die lokalen Referenten statt an den DSB-Admin;
  bei Turnieren ohne Auswerter von nu ebenfalls
* Add: Frontend-Modul **Wertungsreferenten (Baum)** (`wertungsportal_referentenbaum`): Verbände als
  verschachtelte Liste ohne den DSB, je Verband Kennziffer und Name, je Referent Vor- und Nachname
  und E-Mail-Adressen
* Add: Eigener **Absender der Reklamationen** (Adresse und Name) unter Einstellungen → Reklamationen;
  leer gilt weiter „E-Mail-Versand" (dort stand „DSB | Registrierung DWZ-Abfrage")
* Fix: Im Backend-Modul Referenten stand bei `00000` ein gewöhnlicher Verein (auf schachbund.de
  „SC Lörzweiler") — ein Eintrag mit dieser Kennziffer im Vereinsbestand überschrieb die Beschriftung.
  `00000` heißt jetzt immer „Deutscher Schachbund", auch in den Frontend-Ausgaben
* Fix: Das Veröffentlichen-Symbol fehlte in der Liste der Referenten (`toggle` stand an der Operation
  statt am Feld `published`)
* Fix: **Reklamation auf der Turnierauswertung** (seit 1.51.0): Der Turnierkopf steckt dort unter
  `tournament` und wurde nicht gelesen — im vorbelegten Text fehlten Turniername, Zeitraum und
  Turniercode, und die Reklamation ging an den Admin statt an den Auswerter
* Fix: Unter Contao 5 brach die Verbandsrangliste ab, sobald Referenten eingetragen sind
  (`new \FrontendTemplate` im Template — den globalen Klassennamen gibt es dort nicht); ebenso das
  Modul „Wertungsreferenten"
* Fix: Die Zuständigkeit übersprang in Bayern und Sachsen den Bezirk (Verein in Augsburg: Kreis 27100 →
  sofort Landesverband 20000, Bezirk Schwaben 27000 nie). `Helper::vkzKette()` kennt jetzt die Stufe
  „erste zwei Stellen + 000"; in den übrigen Landesverbänden ändert sich nichts
* Change: Die immer leere Tabelle „Zuständiger Wertungsreferent" am Ende der Verbandsliste ist entfernt
* **Einspielen:** `assets:install` (Stile in `css/default.css`) und `cache:clear`. Kein migrate.
  Danach unter Einstellungen → Reklamationen den Absender eintragen und, wer mag, das Modul
  „Wertungsreferenten (Baum)" anlegen. Auf schachbund.de den Vereinsbestand prüfen:
  `SELECT id, clubVkz, clubName FROM tl_wertungsportal_clubs WHERE clubVkz = '00000'`

## Version 1.52.0 (2026-09-30)

* Change: **Kontaktdaten der Wertungsreferenten nur noch aus der Adressverwaltung.** Anschrift,
  Telefonnummern und E-Mail-Adressen kommen allein aus der zugeordneten Adresse (`tl_adressen`), und
  zwar vollständig — alle öffentlichen E-Mail-Adressen (E-Mail 1–6) und Telefonnummern (Telefon 1–4),
  nicht mehr nur die erste. Es gelten die Schalter `email_view`, `telefon_view`, `ort_view` und
  `strasse_view` der Adresse. Inaktive oder gelöschte Adresse: nur Name und Funktions-E-Mail
* Change: Die Felder **Telefon, Straße, PLZ und Ort** der Referenten sind aus Eingabemaske, Palette,
  Sprachdateien und allen Ausgaben entfernt. Die Datenbankspalten bleiben samt Inhalt stehen (in der
  DCA nur noch als Spaltendefinition, damit `contao:migrate` sie nicht zum Löschen vorschlägt)
* Change: Die E-Mail des Referenten heißt jetzt **Funktions-E-Mail** (Adresse des Wertungsreferats,
  z. B. `dwz@verband.de`). Sie steht in allen Ausgaben vor den E-Mail-Adressen der Adresse und
  empfängt die Reklamationen; ohne sie gehen Reklamationen an die erste E-Mail-Adresse der Adresse.
  Die leere Auswahl heißt „– keine Adresse: nur Name und Funktions-E-Mail –"
* Add: Frontend-Modul **Wertungsreferenten (Tabelle)** (`wertungsportal_referententabelle`) als Ersatz
  für das Modul der Adressverwaltung auf `adressen_wertungen.html`: Verbände nach Kennziffer, je
  Verband die veröffentlichten Referenten mit Name, Funktions-E-Mail und den Daten der Adresse;
  Überschrift aus dem Modul, ohne Linkleiste. Doku: `docs/referenten.md`
* Remove: Knopf **„Aus der Adressverwaltung übernehmen"** (1.51.0, auf schachbund.de ausgeführt) —
  das Adressen-Bundle verliert das Feld `wertungsreferent`, aus dem er las. Das Wertungsportal liest
  dieses Feld nicht mehr
* **Einspielen:** Beim Kopieren des Ordners auf dem Server von Hand löschen:
  `src/Classes/Referentenuebernahme.php` und
  `src/Resources/contao/templates/be_wp_referentenuebernahme.html5`. Danach `assets:install`
  (Stile in `css/default.css` und `css/backend.css`) und `cache:clear`. `contao:migrate` ist nicht
  nötig — das Schema ändert sich nicht. Anschließend das neue Modul anlegen und auf
  `adressen_wertungen.html` gegen das der Adressverwaltung tauschen

## Version 1.51.0 (2026-09-30)

* Add: **Reklamationen.** Angemeldete Mitglieder sehen neben dem Wertungsreferenten einer Ansicht einen
  Link „Reklamation". Er öffnet ein Formular in einer Lightbox (natives `<dialog>`, ohne Bibliothek),
  dessen Betreff („Reklamation zu …") und Text schon alles enthalten, was der Empfänger braucht:
  Turnier, Zeitraum, Turniercode, Spieler mit NU-Nummer, Verein oder Rangliste und die Adresse der
  Seite. Beides ist frei änderbar. Abgeschickt wird per `fetch` an die neue Route
  `POST /wertungsportal-api/reklamation`; die Seite bleibt stehen. Doku: `docs/reklamationen.md`
* Add: Der Link steht bei Turnierauswertung, Ergebnisliste und Spielberichtsbogen neben dem Auswerter
  (Empfänger: der Auswerter), bei der Karteikarte neben „Zuständiger Wertungsreferent", unter der
  DWZ-Liste eines Vereins, unter der Rangliste eines Verbandes (Empfänger: die zuständigen Referenten
  aus „Referenten") und unter den Trefferlisten der drei Suchen. **Ist kein Name vorhanden, geht die
  Reklamation an den DSB-Admin**
* Add: Absender ist die Absenderadresse unter „E-Mail-Versand", der DSB-Admin bekommt jede Reklamation
  als Blindkopie (außer er ist selbst Empfänger — dann nennt auch der Dialog keine Kopie), Antworten
  gehen an die Adresse aus dem Mitgliedskonto. Eine Fußzeile, die das Mitglied
  nicht ändern kann, nennt Name, Adresse und Mitgliedsnummer aus dem Konto, die Seite und die Zeit
* Add: Einstellungen „Reklamationen" mit Adresse und Name des DSB-Admins. **Ohne Adresse erscheint der
  Link nirgends**
* Add: Backend-Modul **Reklamationen** (`tl_wertungsportal_reklamationen`): jede Reklamation mit Absender,
  Empfänger, Betreff, Text und Stand — auch die, deren Versand scheiterte (rot, mit der Meldung des
  Mailservers). Bearbeitbar sind nur „Erledigt" und eine Notiz
* Sicherheit: Der Empfänger kommt nie aus dem Formular, sondern steht beim Anzeigen der Seite fest und
  reist signiert durch den Browser (HMAC-SHA256 mit dem Kernel-Secret). Die Route prüft die Anmeldung
  selbst und läuft mit Contaos Anfragetoken; höchstens 5 Reklamationen je Mitglied und Stunde;
  Zeilenumbrüche im Betreff werden eingeebnet, damit sich keine Kopfzeilen unterschieben lassen
* Add: **Wertungsreferenten mit Adresse aus der Adressverwaltung.** Ist `schachbulle/contao-adressen-bundle`
  installiert, lässt sich jedem Referenten eine Adresse zuordnen (Auswahl mit Suche, Stift öffnet die
  Adresse). Name, E-Mail, Telefon und Anschrift kommen dann bei jeder Ausgabe frisch von dort; die
  eigenen Felder springen nur ein, wo die Adresse nichts hat. Was dort als nicht öffentlich markiert
  ist, bleibt auch hier verborgen — Reklamationen erreichen den Referenten trotzdem. Inaktive oder
  gelöschte Adressen zeigt die Liste rot an; dann gelten die eigenen Angaben. Doku: `docs/referenten.md`
* Add: Knopf **„Aus der Adressverwaltung übernehmen"** im Modul Referenten: legt die dort als
  Wertungsreferenten eingetragenen Personen samt Verbänden als Referenten an — erst Vorschau, dann
  Übernahme, wahlweise gleich veröffentlicht. Schon verknüpfte Adressen werden übergangen, ein zweiter
  Lauf verdoppelt nichts. Die Zuständigkeit wird danach nur noch im Wertungsportal gepflegt; Feld und
  Frontend-Modul „Wertungsreferenten" des Adressen-Bundles sind veraltet
* Add: Der DSB selbst (`00000`) steht in der Auswahl „Zuständig für" — bisher ließ sich kein Referent
  des Bundes zuordnen, weil die Liste nur den Vereinsbestand kannte
* Change: `Referentenbaum` liefert neben der verschleierten Adresse (`email`) die Klartextadresse
  (`adresse`) für den Versand — sie gehört in kein Template
* **Einspielen:** `contao:migrate` (neue Tabelle `tl_wertungsportal_reklamationen`, neue Spalte
  `tl_wertungsportal_referenten.adresse`), `assets:install` (neues Skript `js/reklamation.js`,
  Stile in `css/default.css` und `css/backend.css`), `cache:clear` (neue Route und neuer Dienst).
  Danach unter **Wertungsportal → Einstellungen → Reklamationen** die Adresse des DSB-Admins eintragen
  und unter **Referenten** die Übernahme aus der Adressverwaltung ansehen

## Version 1.50.0 (2026-09-29)

* Add: **Die Linkleiste „Spieler | Vereine | Verbände | Turniere" ist je Modul abschaltbar** — neues
  Feld „Navigation ausblenden" (`wertungsportal_ohneNavigation`) in den Modulen Spieler, Verein,
  Verband und Turnier. Anlaß: Auf der DWZ-Spielersuche von schachbund.de soll eine Anzeige zwischen
  Linkleiste und Suchformular stehen; Überschrift und Linkleiste stehen dafür als eigene
  Inhaltselemente über dem Modul. Ohne Leiste gibt das Template auch den leeren Rahmen
  (`div.dewislinks`) nicht mehr aus — in allen neun Templates mit Linkleiste
* Change: **Die Überschrift kommt jetzt aus dem Modulfeld „Überschrift".** Die fest eingebauten Texte
  „Wertungsportal - Spieler", „Wertungsportal - Verein", „DWZ - Verband" und „DWZ - Turnier" sind
  entfallen (11 Stellen). Ein leeres Feld heißt: keine Überschrift. Die Ebene bleibt `h1` — die
  Auswahl der Ebene im Feld wirkt in diesen Modulen nicht
* **Einspielen:** `contao:migrate` (neue Spalte `tl_module.wertungsportal_ohneNavigation`). **VORHER**
  in den Modulen die bisherige Überschrift ins Feld „Überschrift" eintragen oder als Inhaltselement
  setzen — sonst stehen die Suchseiten ohne H1 da. Bis zum `contao:migrate` fehlt nur die neue
  Spalte; die Linkleiste erscheint dann wie bisher

## Version 1.49.0 (2026-09-28)

* Add: **Erst-DWZ des Gegners im Spielberichtsbogen.** Bekommen in einem Turnier Spieler ihre erste
  DWZ, rechnet nu die Auswertung ein zweites Mal und setzt dabei die Erst-DWZ ein — ihre Gegner
  bekommen so einen Erwartungswert gegen jemanden, der vor dem Turnier keine DWZ hatte. Bisher stand
  dann eine leere DWZ-Zelle neben dem We. Gemeldet für Hendrik Pham (NU4481210): Gegnerin ohne alte
  DWZ, Erst-DWZ 1348 - 1, We 0,294 — nachgerechnet exakt Φ((1195 − 1348) / (200·√2)). Jetzt steht
  die Erst-DWZ in der Spalte, farbig hervorgehoben (Klasse `erst-dwz`) und mit einem Hinweis im
  Tooltip. Die Regel verlangt alle drei Bedingungen (Frank Binding): keine alte DWZ, trotzdem ein
  Erwartungswert von nu, eine neue DWZ mit Index 1 (`Spielerwertung::gezaehlteErstDwz()`).
  Damit geht auch der Gegnerschnitt der Summenzeile aus den sichtbaren Zahlen auf
* Change: Der Tooltip des Spaltenkopfs „DWZ" erklärt die Hervorhebung
* **Einspielen:** `assets:install` — die Farbe steht in `public/css/default.css`

## Version 1.48.0 (2026-09-25)

Nur das Beispielskript (`docs/oauth2-beispiel/`), das Bundle selbst ist unverändert.

* Add: **Anleitung für Einsteiger** als `README.md` im Beispielordner — für alle, die PHP
  können, aber noch nie mit einer Schnittstelle gearbeitet haben. Zwölf Abschnitte vom leeren
  Verzeichnis über das Beantragen des Zugangs und den ersten Aufruf bis zur Liste dessen, was vor
  dem Livegang geprüft sein sollte. Enthält die vier Regeln, an denen sonst alle scheitern
  (Zwischenspeicher, schreibbare Tokendatei, Zugangsdaten außerhalb des Web-Verzeichnisses,
  fehlende Felder) und eine Tabelle der üblichen Fehlermeldungen samt Abhilfe
* Add: `beispiel-6-webseite.php` — eine fertige Seite mit Suchformular. Zeigt die drei Dinge, die
  eine Schnittstellenabfrage im Web braucht: einen Zwischenspeicher (sonst löst jeder Besucher
  einen Abruf aus), `htmlspecialchars()` bei jeder Ausgabe und eine Fehlerbehandlung, die dem
  Besucher eine Meldung zeigt statt einer weißen Seite. Läuft ohne Webserver über `php -S`

## Version 1.47.1 (2026-09-25)

Nur das Beispielskript (`docs/oauth2-beispiel/`), das Bundle selbst ist unverändert.

* Fix: **Die Beispielklasse löst keine Dateisystem-Warnungen mehr aus.** Ob die Tokendatei
  benutzbar ist, wird jetzt EINMAL beim Einrichten geprüft (`ablagePruefen()`, legt das
  Verzeichnis bei Bedarf an); danach wird sie gar nicht erst angefaßt, wenn sie es nicht ist.
  Vorher versuchten `fopen()` und `file_put_contents()` es bei jedem Zugriff — die Warnungen
  waren zwar mit `@` verdeckt, ein Rahmenwerk mit eigenem Fehlerhandler hätte sie aber
  protokolliert. Geblieben ist eine einzige, absichtliche Meldung (`E_USER_WARNING`) mit der
  Aufforderung, die Schreibrechte zu prüfen
* Change: Array-Typen in allen Docblocks der Klasse (`array<string,mixed>`,
  `array{status:int,text:string}`, `Generator<int,array<string,mixed>>`) — PHPStan Stufe 6
  meldet damit gegen PHP 7.4, 8.3 und 8.4 nichts mehr, und dem Leser sagen sie mehr als ein
  blankes `array`
* Add: Die Anleitung nennt, was tatsächlich geprüft wurde: ausgeführt unter PHP 8.3 und 8.4 mit
  `error_reporting=E_ALL` und einem Fehlerhandler, der auch unterdrückte Meldungen sichtbar macht

## Version 1.47.0 (2026-09-25)

* Add: **Beispielskript für den OAuth2-Zugriff** unter `docs/oauth2-beispiel/` samt Anleitung
  `docs/oauth2-beispiel.md` — gedacht zur Veröffentlichung auf der DSB-Website. Eine
  eigenständige Klasse (`DsbOAuth2Client`, eine Datei, ohne Contao und ohne Composer, PHP ab 7.4)
  und fünf Beispiele: Turniersuche, ein Turnier vollständig, Spielerhistorie, DWZ-Liste
  seitenweise, Zip-Download
* Add: Die Klasse führt die Regeln mit, die im Dauerbetrieb zählen — ein Token und danach nur
  Erneuerungen (nu erlaubt fünf neue je Kennung in 30 Minuten), Tokendatei statt Arbeitsspeicher,
  Dateisperre gegen gleichzeitiges Erneuern, Scope in jeder Anfrage, 30 Minuten Wartezeit nach
  einem HTTP 403, Erneuerung und Wiederholung nach einem 401, Zertifikatsprüfung, Paginierung
  über einen Generator und Zip-Downloads mit Prüfung auf Vollständigkeit
* Add: Die Anleitung nennt die Fallstricke, die man sonst teuer lernt: Wo die Tokendatei liegen
  muß, warum ein HTTP 403 drei Ursachen haben kann, wann beide Scopes in eine Anfrage gehören,
  daß fehlende Felder fehlen statt 0 zu sein, daß Nichtmitglieder keine neue DWZ bekommen und
  daß Umstufungen ganz ohne Wertungsangabe kommen können

## Version 1.46.3 (2026-09-24)

* Fix: **Leere DWZ-Umstufungen stehen nicht mehr in der Karteikarte.** Die Turnierhistorie
  (`/dwz/persons/{id}/history`) enthält auch Umstufungen ganz ohne Wertungsangabe — nur Stichtag und
  Name, etwa `{"referenceDate": "2026-06-08", "name": "Umstufung 2026"}`. Bei einem Spieler ohne DWZ
  und ohne ausgewertetes Turnier ist die jährliche Umstufung folgenlos, nu vermerkt sie aber trotzdem.
  Gemeldet für NU4112056: Dort stand „Umstufung 2026 (08.06.2026)" als einzige Zeile der Kartei, ohne
  DWZ und mit der Marke AKT. Umstufungen, bei denen nur die ALTE Wertung bekannt ist, bleiben stehen —
  das kann eine Streichung sein (`Karteikarte::umstufungOhneWerte()`)
* Fix: **AKT nur noch, wenn der oberste Eintrag auch eine DWZ ausweist.** Die Prüfung verglich mit
  `&nbsp;`, einem Wert, den `Helper::DWZ()` nie zurückgibt (bei fehlender Wertung kommt eine leere
  Zeichenkette). Damit trug auch ein Eintrag ohne DWZ die Marke der aktuellen Wertung

## Version 1.46.2 (2026-09-24)

Abgleich mit der Anleitung „OAuth2-Zugriff auf das DSB-Wertungsportal" (nu, Stand September 2026).
Fünf Abweichungen, alle an der Anmeldung:

* Fix: **Der Scope geht jetzt auch in die Erneuerung** über das Refresh-Token. Die Anleitung führt ihn
  dort ausdrücklich auf; bis 1.46.1 ging er nur beim ersten Abruf mit. nu hat das hingenommen,
  zugesichert ist der Geltungsbereich eines so erneuerten Tokens aber nicht — für die DWZ-Liste hieße
  ein Token ohne `dwz_liste`, daß nach fünf Minuten jeder Abruf mit 401 zurückkommt
* Fix: **Nach einem HTTP 401 wird unter der Dateisperre erneuert.** Sie gab es schon, der 401-Pfad lief
  aber daran vorbei. Weist nu mehrere gleichzeitige Abrufe ab, erneuerten sonst alle zugleich; nu löst
  nur das jüngste Refresh-Token ein, die übrigen weichen auf `client_credentials` aus — und davon sind
  nur **fünf in 30 Minuten** erlaubt. Hat ein anderer Vorgang inzwischen erneuert, wird dessen Token
  übernommen, statt selbst anzufragen
* Fix: **Der Zip-Download erneuert bei HTTP 401 und wiederholt einmal**, statt abzubrechen — so sieht es
  die Anleitung für abgelaufene Autorisierung vor. Erneuert wird über das Refresh-Token und ohne die
  sonst übliche Pause von fünf Sekunden; die gilt einer stockenden Leitung, nicht einem Tokenwechsel
* Change: **Wartezeit nach HTTP 403 auf 30 Minuten** (`TOKENSPERRE_KONTINGENT`). Hinter diesem Status
  steckt bei nu immer dieselbe Sammelmeldung — fehlende Freischaltung, erschöpftes Kontingent oder
  falscher Scope. Das Kontingent zählt in einem Fenster von 30 Minuten; nach fünf Minuten erneut
  anzufragen verbrennt nur die verbliebenen Versuche. Für alle anderen Fehler bleibt es bei fünf Minuten
* Change: Nennt die Antwort keine Lebensdauer, gilt jetzt die dokumentierte von **300 Sekunden**
  (`TOKEN_LEBENSDAUER`) statt der Stunde, die bis 1.46.1 im Code stand. Die Beispielantwort der Anleitung
  enthält das Feld gar nicht; bliebe es einmal aus, hielte die Anlage ein längst abgelaufenes Token 55
  Minuten lang für gültig und bekäme auf jeden Abruf ein 401
* Change: `wertungsportal:token` warnt, wenn für beide Zugänge **dieselbe Client-ID** eingetragen ist und
  deren Scope `dwz_liste` nicht abdeckt. Das gemeinsame Token taugte dann nicht für die DWZ-Liste, sobald
  nu die Anmeldung verlangt. Abhilfe ist ein Scope mit beiden Angaben: `dsb_tournament dwz_liste`
* Add: `docs/zugang.md` nennt die Vorgaben von nu mit Zahlen (Lebensdauer, Kontingent, Refresh-Regeln)
  und den Fall der gemeinsamen Kennung

## Version 1.46.1 (2026-09-23)

* Add: **Der Scope der DWZ-Liste heißt `dwz_liste`** — die Angabe hat nu nachgereicht, in der ersten
  Mitteilung an die Umsysteme fehlte sie. Ohne ihn gibt der Token-Endpunkt kein Token aus („Wrong or no
  scope(s) provided"). Das Bundle fordert ihn jetzt von sich aus an, solange im Feld „Scope der DWZ-Liste"
  nichts steht (`OAuth2Client::SCOPE_DWZLISTE`); ein Eintrag geht wie bisher vor. Beim Einrichten genügen
  damit Client-ID und Client Secret
* Change: `wertungsportal:token` zeigt in der Zeile „Scope", was tatsächlich angefordert wird, und
  vermerkt, wenn es die Vorgabe ist

## Version 1.46.0 (2026-09-22)

**Nach dem Einspielen:** Unter Wertungsportal → Einstellungen → **„Zugang zur DWZ-Liste"** Client-ID
und Client Secret eintragen, dann `php vendor/bin/contao-console wertungsportal:token --pruefen`. Keine
Datenbankänderung, `contao:migrate` ist nicht nötig. Ohne die neuen Angaben läuft alles wie bisher —
solange nu die DWZ-Liste frei ausliefert.

* Add: **Anmeldung für die DWZ-Liste.** nu schützt `/dwz/dwzliste/…` künftig per OAuth2 und hat dem DSB
  dafür eine eigene Kennung gegeben. Das Bundle führt jetzt zwei Zugänge: Turniere und Personen
  (`/dwz/tournaments`, `/dwz/persons`, wie bisher) und die DWZ-Liste (Spielersuche, Karteikarte, Vereins-
  und Verbandslisten, Ranglisten, Vereinslisten-Schnittstelle, Zip-Downloads). Jeder Zugang hat eigene
  Zugangsdaten, eine eigene Tokendatei (`system/tmp/wertungsportal-token-dwzliste.json`), eine eigene
  Wartezeit nach einem Fehlschlag und ein eigenes Tokenprotokoll
  (`var/logs/wertungsportal-token-dwzliste-JJJJ-MM.log`) — das Kontingent von nu gilt je Kennung, ein
  Engpass der einen sperrt die andere nicht mehr mit. Dieselbe Client-ID in beiden Zugängen ergibt ein
  gemeinsames Token. Welcher Zugang gilt, entscheidet `OAuth2Client::zugangFuer()`; die Aufrufer merken
  davon nichts. Doku: `docs/zugang.md`
* Add: **Übergang ohne Ausfall.** Ohne Zugangsdaten der DWZ-Liste wird sie wie bis 1.45.1 ohne Anmeldung
  abgerufen. Ist trotz Zugangsdaten kein Token zu bekommen (falsches Geheimnis, falscher Scope,
  Kontingent), wird ohne versucht — solange nu frei ausliefert, merken die Besucher nichts. Verlangt nu die
  Anmeldung, wird aus dem HTTP 401 ein Tokenfehler: Die Besucher bekommen den Notbetrieb mit Hinweis statt
  einer Fehlermeldung, und im Systemprotokoll steht der Grund („… keine Zugangsdaten eingetragen" bzw. die
  Antwort von nu). Bis 1.45.1 hätte die Umstellung bei nu auf allen Spieler-, Vereins- und Verbandsseiten
  eine Fehlermeldung erzeugt
* Change: **`wertungsportal:token`** zeigt beide Zugänge getrennt. `--pruefen` ruft je Zugang einen
  Endpunkt ab, nennt den Weg (eigenes Token, gemeinsames, ohne Anmeldung) und warnt ausdrücklich, wenn die
  DWZ-Liste trotz eingetragener Zugangsdaten nur ohne Token durchkam — sonst fiele ein falsches Geheimnis
  erst auf, wenn nu umstellt. `--auswertung` wertet beide Tokenprotokolle aus
* Change: **Zip-Downloads der DWZ-Liste** (`wertungsportal:download`, `wertungsportal:converter`) laden mit
  dem Token der DWZ-Liste über `OAuth2Client::herunterladen()` (ersetzt `Helper::DownloadDatei()`). Die
  Adresse folgt der Basisadresse der Einstellungen statt der fest eingetragenen Produktivadresse
  (`OAuth2Client::downloadAdresse()`, ohne Basisadresse wie bisher). Bei HTTP 401 wird nicht wiederholt,
  sondern gleich mit Grund gemeldet
* Fix: **Die Zip-Downloads prüften das Zertifikat der Gegenstelle nicht** (`CURLOPT_SSL_VERIFYPEER` aus).
  Mit einem Token in der Anfrage darf das nicht sein; die Prüfung ist jetzt eingeschaltet wie bei allen
  übrigen Abrufen (gegen den Server von nu mit PHP 8.3 und 8.4 geprüft)
* Change: Ohne eingetragenen Scope fordert der Tokenabruf keinen mehr an (bis 1.45.1 ging ein leeres
  `scope=` hinaus). Für die DWZ-Liste hat nu keinen Scope genannt; beim Turnierzugang steht
  `dsb_tournament`, dort ändert sich nichts
* Fix: Mit eingeschaltetem Debug-Log stand das **Client Secret im Klartext** in
  `wertungsportal_oauth2client.log`. Jetzt nur noch „gesetzt, n Zeichen"
* Tests: `tests/Helper/OAuth2ClientTest.php` (10 Prüfungen) gegen einen Nachbau der Schnittstelle
  (`tests/Helper/NuSchnittstelleAttrappe.php` auf dem eingebauten PHP-Server) — Weiche, getrennte
  Tokendateien und Protokolle, gemeinsame Kennung, Übergang, Erneuerung nach 401, Downloads; mit erfundenen
  Kennungen, nie gegen nu. Zusammen 197 Prüfungen. Dazu in 4.13 und 5.7: Einstellungsmaske und
  `wertungsportal:token`; `--pruefen` in allen vier Lagen gegen den Nachbau und einmal gegen nu (4.13, ohne
  Zugangsdaten der DWZ-Liste); Spieler-, Vereins- und Turniersuche gegen die echte Schnittstelle

## Version 1.45.1 (2026-09-17)

**Neue Spalte — beim Deployment `contao:migrate` ausführen** (`ratingNewDisplayString` in
tl_wertungsportal_tournaments_evaluation). Wer 1.45.0 noch nicht eingespielt hat, erledigt mit einem Lauf
alle drei Spalten. Ohne `contao:migrate` läuft alles weiter; geprüft wird jetzt je Spalte, fehlt nur die
neue, gleicht der Abgleich die übrigen ab.

* Change: **Teilnehmer ganz ohne Wertung zeigen ihre errechnete Zahl als Eingangswertung.** nu liefert
  für sie nur `ratingNewDisplayString` in Klammern, etwa „(1318)" — die Zahl, mit der sie für ihre
  Gegner zählen (nachgerechnet: 1887 gegen 1318 ergibt genau das gelieferte `expected` 0,977875). Sie
  steht jetzt unter „DWZ alt" in der Turnierauswertung, unter „DWZ" in Turnierergebnissen und
  Spielberichtsbögen und über dem eigenen Bogen („Eingangswertung 1318"); in 1.45.0 blieb die Zelle leer.
  Übernommen wird nur die Klammerform ohne Index — eine neue Wertung ohne Klammern wäre eine echte neue
  DWZ und darf für Nichtmitglieder auch dort nicht erscheinen (Wertungsordnung 3.4.3). Entscheidung von
  Frank Binding
* Change: **Keine Klammern mehr** (Entscheidung von Frank Binding): „(1537)", die frühere DWZ eines
  Ausgetretenen, erscheint als „1537"; ein aus `factorKDisplayString` gelesener Koeffizient wie „(56.9)"
  als 56.9 und damit genau so wie ein aus `factorK` gelesener („(38.0)" wie 38.0: „38")
* Change: Nichtmitglieder erscheinen **nie mit Index**, so wie nu sie zeigt. Betrifft nur ältere Zeilen
  der Spiegeltabelle, die bei textuellen Teilnehmern noch Zahl und Index tragen (im Testbestand 53), bis
  zum nächsten Abgleich
* Add: Spalte `ratingNewDisplayString` in der Spiegeltabelle, damit der Notbetrieb die errechnete Zahl
  ebenfalls kennt; Spaltenwächter je Spalte (`zusatzspalten()` statt `hatMitgliedsspalten()`). Geprüft in
  4.13 und 5.7: Abgleich vor und nach dem Anlegen der Spalte, Batch-INSERT in einer zurückgerollten
  Transaktion, Notbetrieb zeigt dieselben Werte wie die Schnittstelle
* Tests: `SpielerwertungTest` um Klammern, errechnete Zahl und Index ergänzt (20 Prüfungen, zusammen 187).
  PHPStan Stufe 6 gegen 4.13 und 5.7 ohne neue Funde. Rückwärtsvergleich eines großen Turniers gegen
  1.45.0: nur „(1537)" → „1537" und die Tooltips

## Version 1.45.0 (2026-09-17)

**Neue Spalten — beim Deployment `contao:migrate` ausführen** (`member` und `ratingOldDisplayString` in
tl_wertungsportal_tournaments_evaluation). Ohne `contao:migrate` läuft alles weiter, nur der Notbetrieb
kennt die neuen Angaben nicht. Für die geänderte Backend-CSS ist **`assets:install`** nur nötig,
wenn `web/bundles/contaowertungsportal` auf dem Server eine Kopie statt einer Verknüpfung ist.

* Fix: **Nichtmitglieder („Textuelle") bekamen eine neue DWZ ausgewiesen, aber keine alte.** Die
  Schnittstelle liefert für sie `ratingNew`/`indexNew`, obwohl die Wertungsordnung (3.4.3) für
  Vereinslose keine DWZ vorsieht — die Turnierauswertung zeigte sie an. Ihre Eingangswertung steht
  dagegen nicht in `ratingOld`, sondern nur im Anzeigetext `ratingOldDisplayString` („1905", bewusst
  ohne Index, meist eine Elo) und fehlte deshalb überall. Jetzt gilt in Turnierauswertung,
  Turnierergebnissen und Spielberichtsbogen: **keine „DWZ neu" und keine Differenz**, dafür die
  **Eingangswertung unter „DWZ alt" bzw. „DWZ"**. Nichtmitglied ist, wer `member = false` trägt (laut
  DSB-Wertungsreferat ausreichend, auch für künftig ausgetretene Mitglieder); fehlt das Feld,
  entscheidet die nuLiga-Personennummer. K, We, Leistung und Niveau bleiben stehen; fehlen die
  Zahlenfelder, springen `factorKDisplayString` und `winsExpectedDisplayString` ein. Die Überschrift
  des Bogens nennt bei Nichtmitgliedern „Eingangswertung" statt „DWZ". Die Regeln stehen an einer Stelle
  (`Helper\Spielerwertung`). Doku: `docs/turnierseiten.md`
* Fix: **Im Spielberichtsbogen ergab die Summe der Einzelerwartungen nie den Wert darunter.** Jede
  Zeile wurde mit der Elo-Formel aus den alten DWZ geschätzt; Gegner ohne DWZ blieben leer (im
  gemeldeten Bogen drei von sieben), und die geschätzten Werte wichen ab (0,379 statt 0,381). Maßgeblich
  ist jetzt das `expected` der Schnittstelle. Nachgemessen: Es gilt **immer aus Sicht von Weiß** — mit
  `1 − expected` für die Schwarzpartien ergibt die Summe genau das gelieferte `winsExpected` (3,890983
  gegen 3,89098), und dieselben Einzelwerte zeigt das Wertungsportal von nu. So bekommt auch die Partie
  gegen einen Teilnehmer ganz ohne Wertung ihren Wert. **Kampflose Partien** bekommen keinen: nu liefert
  für sie ein `expected`, gewertet werden sie nicht (am Bestand geprüft: mit ihnen ginge die Summe bei
  1.001 von 10.927 Spielern nicht mehr auf)
* Change: Fehlt `expected` — nu liefert es nicht für jedes Turnier —, wird die Zeile aus den alten
  Wertungen beider Spieler errechnet, jetzt **nach der Wertungsordnung** (Normalverteilung, Streuung
  200 × √2) statt mit der Elo-Formel. Die wich bei großen Differenzen sichtbar ab (1887 gegen 1318:
  0,964 statt 0,978). Errechnete Zeilen sagen das im Tooltip. `Helper::Gewinnerwartung()` rechnet
  ebenfalls so
* Change: Die Einzelerwartungen im Spielberichtsbogen stehen mit **Dezimalkomma** wie die Summe darunter
  und wie in der Turnierauswertung (vorher „0.379" über „3,891")
* Fix: In den Turnierergebnissen stand bei Spielern ohne Wertung eine **„0"** in der Spalte DWZ (nu
  liefert dort `ratingOld = 0`); die Zelle bleibt jetzt leer. Eine Wertung ohne Index erscheint als
  Zahl statt als „1905 - 0"
* Add: **Spiegeltabelle für den Notbetrieb erweitert:** `member` (dreiwertig: `'1'` Mitglied, `'0'`
  Nichtmitglied, leer = unbekannt — ein Kontrollkästchen könnte „unbekannt" nicht von „Nichtmitglied"
  unterscheiden, ältere Zeilen verlören sonst ihre neue DWZ) und `ratingOldDisplayString`. Fehlen die
  Spalten noch (vor `contao:migrate`), läuft der Abgleich im alten Umfang weiter, statt mit „Unknown
  column" abzubrechen. Geprüft unter Contao 4.13 und 5.7, Batch-INSERT eingeschlossen
* Fix: **Notbetrieb:** Ein nie gelieferter Erwartungswert stand als „0,000" in der Auswertung, und ein
  fehlendes `expected` galt als Erwartung null — beide Spalten sind `NOT NULL` mit Vorgabe 0.
  `Helper\Lokal` lässt die 0 jetzt weg, wie es die Schnittstelle auch tut
* Change: **Backend „Rohdaten":** „Eingerückt ausgeben (lesbar)" ist vorbelegt. Ein entfernter Haken
  bleibt beim Wechsel der Funktion entfernt (`Rohabfrage::lesbar()`)
* Fix: **Backend „Rohdaten" und „Zwischenspeicher": Überschrift, Einleitung, Felder und Knöpfe standen
  auf drei verschiedenen Fluchtlinien** (gemessen in 4.13 bei 1280 px: Überschrift 18 px, Text 15 px,
  Felder und Knopf 30 px vom Rand des Inhaltsbereichs). Das Formular stand in einem
  `tl_listing_container`; dessen 15 px Rand und die 15 px Rand jedes `.widget` addierten sich. Contao
  selbst stellt in System → Systemwartung alles auf 15 px (`.maintenance_inactive h2.sub_headline`,
  `… .tl_tbox`, `… .tl_submit_container`). Das Formular steht jetzt außerhalb des Containers, die
  übrigen Teile ziehen über eigene Klassen (`wp-werkzeug…` in der backend.css) nach. Nachgemessen:
  alles auf 15 px, in 4.13 wie in 5.7 (dort standen die Felder bei 30 px und der Knopf bei 27 px)
* Tests: `tests/Helper/SpielerwertungTest.php` (18 Prüfungen mit den Zahlen des gemeldeten Turniers),
  `RohabfrageTest` um die Vorgabe ergänzt — zusammen 185 Prüfungen. PHPStan Stufe 6 gegen 4.13 und 5.7
  ohne neue Funde
## Version 1.44.1 (2026-09-15)

* Fix: **Unter Contao 5 waren alle Detailseiten unerreichbar (404):** Karteikarte (`spieler/NU…`),
  Vereins- und Verbandsseite, Turnierauswertung, Turnierergebnisse und Spielberichtsbogen. Die Module
  hängen ihre Werte als Glieder an die Adresse; Contao 4.13 übersetzt sie über den Hook
  `getPageIdFromUrl` in die Parameter der Module. Contao 5 kennt den Hook nicht: Das einzelne Glied
  heißt dort `auto_item`, zwei Glieder werden zu Schlüssel und Wert, und ein Parameter, den kein Modul
  liest, führt zur Fehlerseite. Die Module lesen jetzt `auto_item` (`Helper::urlParameter()`) und
  übersetzen die Turnieradressen selbst (`Helper::turnierParameterAusUrl()`); die Adressen bleiben in
  beiden Fassungen dieselben. Doku: `docs/frontend-adressen.md`
* Fix: **Weiterleitungen per `header('Location')` wirkten nicht** — der Sprung zum einzigen
  Vereinstreffer und die alten Verweise `spieler.html?pkz=…`/`?zps=…` aus der DeWIS-Zeit. Symfony setzt
  den Status danach wieder auf 200, ein Browser folgt dem Header nur bei 3xx; die Seite blieb leer bzw.
  zeigte die Trefferliste. Jetzt `Controller::redirect()` (303), in beiden Fassungen
* Fix: **Drei Import-Ansichten brachen unter Contao 5 ab** — Vereine, Spieler und FIDE-Elo meldeten
  „Call to undefined function ampersand()". Die globale Funktion gibt es dort nicht mehr; jetzt
  `StringUtil::ampersand()`
* Fix: **Das Backend-Modul Statistik brach unter Contao 5 ab** („Class Table not found"): Der
  DCA-Treiber steht jetzt als Klassenname (`DC_Table::class`) — auch in `tl_wertungsportal_besucher`
* Fix: **Das URL-Suffix kommt aus der Seiteneinstellung** (`Helper::urlSuffix()`) statt fest als
  „.html" aus dem Code, an rund 40 Stellen. Auf einer Installation ohne Suffix — der Vorgabe seit
  Contao 5 — zeigten sonst alle Verweise und Formularziele ins Leere. Mit „.html" wie auf
  schachbund.de bleibt die Ausgabe byteidentisch
* Fix: Die Spielersuche nennt den Fehler der Schnittstelle, wenn sie nichts liefert und auch der
  örtliche Bestand nichts hat; bisher blieb die Trefferliste wortlos leer, als gäbe es den Namen nicht
* Fix: Die Verbandsseite ohne Verbandsliste (Schnittstelle nicht erreichbar, kein Bestand) meldete
  „Undefined array key"; jetzt ein neutraler Titel
* Fix: Abkündigungen ab PHP 8.1 in der Turniersuche und im Turnierformular (`str_replace()`,
  `strtolower()`, `rtrim()` mit `null` bzw. `0`), dazu zwei falsche Docblocks
  (`Helper::Resultat()`, `Gewinnerwartung()`)
* Add: Wächter `tests/Contao5/EntfernteFunktionenTest.php` — entfernte globale Funktionen,
  DCA-Treiber als Kurzform, Weiterleitung per `header('Location')`

  Geprüft mit 166 Unit-Tests, PHPStan Level 6 gegen Contao 4.13 und 5.7 (keine neuen Meldungen; die
  Restliste sind Docblock-Eigenheiten der Contao-Klassen) und zwei Prüfständen ohne Browser, die den
  Kernel booten: alle Frontend-Adressen (Suche, Karteikarte, Verein, Verband, Rangliste, Turniersuche,
  Auswertung, Ergebnisse, Spielberichtsbogen, alte Verweise) in 4.13.58 und 5.7.7 sowie alle 41
  Backend-Ansichten der elf Module (Listen, Bearbeiten, Kindtabellen, Importe) in beiden Fassungen.
  Unter 4.13 zusätzlich über Apache mit der echten Schnittstelle. Elf Seiten vor und nach der
  Suffix-Umstellung byteweise verglichen — gleich

## Version 1.44.0 (2026-09-15)

* Change: **DOS-Archive wieder im Format des DeWIS-Servers.** `LV-x-dos_JJJJMMTT.zip` enthält jetzt
  wie die Vorlage `LV-0-dos_20240627.zip` die Dateien `SPIELER.TXT`, `VEREINE.TXT`, `VERBAENDE.TXT`
  und `README.TXT`: keine Kopfzeile, Felder durch `|` getrennt, keine Anführungszeichen, Codepage 850,
  Zeilenende CRLF. `SPIELER.TXT` hat 14 Felder mit der nu-ID an Stelle der MIVIS/DeWIS-Kennung; DWZ und
  Index stehen in einem Feld (`1802-45`, ohne DWZ `0-0`). `VEREINE.TXT` führt wie die Vorlage nur
  Vereine — die 181 Verbandseinträge mit einer Kennziffer auf „00", die nu in der vereine.csv
  mitliefert, fallen weg; L0001 und M0001 bleiben, dort sind Mitglieder gemeldet. Die README zählt wie
  die Vorlage die Zeilen der Dateien. Von 1.37.0 bis 1.43.3 war die DOS-Fassung eine Kopie der
  CSV-Dateien in der Codepage 850
* Change: Die Spalten der CSV-Dateien werden für die DOS-Fassung über ihre Überschriften zugeordnet;
  fehlt eine, entsteht für diesen Verband kein DOS-Archiv, und der Lauf nennt die Spalte. Zeichen, die
  CP850 nicht kennt, schreibt eine feste Tabelle um (š → s, ’ → ') statt `iconv(…//TRANSLIT)` — auf
  dem Server kam bisher dasselbe heraus, das Ergebnis hängt jetzt aber nicht mehr von dessen iconv ab.
  Ein DOS-Archiv desselben Tages wird ersetzt statt ergänzt
* Change: **Überschriften der DWZ-Auswertung** in der Turniersuche (Vorlagen
  `wertungsportal_turnierauswertung` und `wertungsportal_turnier`): Die leere Spalte heißt „SC", „ZPS"
  heißt „VKZ-MNr." und „E" heißt „K"; „SC", „VKZ-MNr.", „Erg.", „We", „K", „Lstg.", „Niveau" und
  „DWZ ±" erklären sich per Tooltip. Wer die Vorlagen im Theme überschrieben hat, muß die Änderung dort
  nachziehen

  Geprüft mit 163 Unit-Tests (neu `DosFormatTest`) und einem Durchlauf von `Converter::Packer()` ohne
  Contao über das LV-0-csv vom 09.09.2026: 100.370 Zeilen in `SPIELER.TXT` mit je 14 Feldern, alle mit
  nu-ID und DWZ-Index, die DWZ nirgends steigend, 2.204 Vereine, 218 Verbände, CRLF in jeder Zeile;
  Landesverband 3 entsprechend. Ein vorhandenes Archiv im bisherigen Aufbau wird vollständig ersetzt

## Version 1.43.3 (2026-09-14)

* Fix: **Swiss-Chess übernahm aus den Hintergrunddateien weder Elo noch DWZ noch Geburtsjahr.** Ein
  Anwender bekam mit beiden Fassungen Name und Verein, aber leere Zahlenfelder. Satz 701 der SWX
  trägt neben der Größe der LST die Kennung der Fassung — 0x01000000 für Swiss-Chess ab 10, 0 für
  die alte Fassung —, der Erzeuger schrieb dort die Satzzahl des letzten Eimers. Diese und die
  folgenden Regeln sind an der Datei gemessen, die der Swiss-Chess-Programmierer am 09.09.2026 selbst
  erzeugt hat; in Swiss-Chess selbst ließ sich hier nichts prüfen
* Fix: **Zähler im Index:** Satz 1 bis 700 trägt die Satzzahl des vorigen **belegten** Eimers minus
  eins, leere Eimer tragen (0, 0). Bis 1.43.2 stand der Zähler im Satz direkt dahinter, nach einer
  Lücke also im leeren Satz
* Fix: **Eimer:** Maßgeblich sind die ersten beiden Buchstaben eines Suchschlüssels, in dem Umlaute
  und ß ausgeschrieben sind und é, á, ó, ú und einige andere zum Grundbuchstaben werden. Bis 1.43.2
  zählte das rohe zweite Byte: Von den 100.370 Mitgliedschaften des LV-0-csv vom 09.09.2026 standen
  6.576 im falschen Eimer („Böttcher" in „B + kein Buchstabe" statt in „Bo"), die 150 mit Ö, Ü oder
  Ç am Anfang fehlten ganz. Namen im Eimer „Zz" fielen ebenfalls weg
* Fix: **Reihenfolge im Eimer** nach einem ausgemessenen Sortierschlüssel: SZ zählt wie SS, Ziffern
  und Klammern am Wortanfang schneiden ab, `` ` ``, `?` und `'` am Wortrand stehen vor dem
  Leerzeichen; bei Gleichstand kommen reine FIDE-Sätze vor den Mitgliedschaften. Gegen die Datei des
  Programmierers stehen damit 13 von 1.976.362 Nachbarpaaren anders, keines mit einem DSB-Mitglied —
  mit der Bytesortierung bis 1.43.2 waren es 119.582
* Fix: **Zeichensatz CP437 statt CP850**, mit fester Umschrift für Zeichen außerhalb von CP437
  („Ó" → „O", „š" → „s", „’" und „´" → „'"). Der Akut stand bisher als 0xEF in der Datei, in CP437
  ein „∩". Die Namen reiner FIDE-Spieler kommen aus der Elo-Tabelle in UTF-8 und liefen bisher durch
  die Wandlung für windows-1252
* Fix: **Alte Fassung:** DWZ ohne Wert ist die kodierte „0000" (`nn`), Feld 7 bleibt leer — dort
  stand die nuLiga-ID im Klartext, wo eine kodierte Zahl erwartet wird —, Feld 13 steht im Klartext.
  So hält es die alte Datei des DSB vom 16.08.2023
* Change: Nennt die spieler.csv trotz FIDE-Kennung kein Land, kommt die Nation aus der Föderation in
  `tl_wertungsportal_elo`. Im LV-0-csv vom 09.09.2026 betrifft das 65 Mitgliedschaften; beim
  Programmierer steht bei allen „GER"

  Geprüft mit 152 Unit-Tests und einem Nachbau gegen die Datei des Programmierers: Seine 1.976.362
  Zeilen ergeben durch Eimer, Sortierung und Index eine gleich große LST mit 1.970.030 Zeilen an
  derselben Stelle und 690 von 702 gleichen Indexsätzen (die übrigen zwölf gehen auf 17 Namen aus
  einem einzigen Buchstaben zurück, die er vor ihren Eimer stellt). Aus dem LV-0-csv vom selben Tag
  entstehen 100.370 Mitgliedschaften: Name bei 100.369 gleich, DWZ, Geburtsjahr, Spielerkennung,
  FIDE-Kennung und ZPS bei allen, auch bei allen Namen mit Zeichen außerhalb von CP437. Ob Swiss-Chess
  die Dateien jetzt liest, muß eine Rückmeldung aus der Praxis zeigen. Doku: `docs/swiss-chess.md`

## Version 1.43.2 (2026-09-14)

* Change: **Ersetzungen im Vereinsnamen nur noch an Wortgrenzen.** Bis 1.43.0
  ersetzte `{{verein::…}}` — wie zuvor das Helper-Bundle mit `str_ireplace()` — auch
  mitten im Wort. Im Testbestand (1.152 Vereinsnamen) wurden so acht Namen falsch:
  fünfmal „Schachvereinigung" → „SVigung", dazu „1. Bayerischer FrauenSV",
  „BlindenSK Frankfurt" und „SV Rochadeing 25/64". Die Angabe „6 von 1.158" bei
  1.43.0 war zu niedrig: Die Zählung hatte die Treffer am Wortende übersehen und
  die Testzeilen des Prüfstands mitgezählt. Jetzt trifft ein Suchbegriff, der mit
  einem Buchstaben oder einer Ziffer beginnt oder endet, nur, wenn davor bzw.
  dahinter keiner steht; Leerzeichen, Bindestrich, Klammer und Satzzeichen grenzen
  ab. Umlaute zählen als Buchstaben, Groß- und Kleinschreibung spielt auch bei
  ihnen keine Rolle. Die übrigen 412 Änderungen der Voreinstellung bleiben, wie sie
  waren. Wer „Schachvereinigung" trotzdem kürzen will, trägt eine eigene Zeile ein

  Geprüft mit 138 Unit-Tests und dem Prüfstand in Contao 4.13.58 (53 Prüfungen und
  der Vergleich über alle 1.152 Vereinsnamen) und 5.7.7 (50 Prüfungen)

## Version 1.43.1 (2026-09-14)

* Fix: **Unter Contao 5 scheiterten Abgleiche, Importe und Listen an `Statement::execute()`.**
  An 42 Stellen gingen die Platzhalterwerte als ein einziges Array an `execute()`.
  Contao 4.13 packt ein solches Array selbst aus, Contao 5 bindet es als einen einzigen
  serialisierten Parameter: Mit einem Wert traf die Abfrage nichts — bei einer Zahlenspalte
  sogar die Zeilen mit 0 —, mit mehreren Werten brach sie mit „Invalid parameter number" ab.
  Betroffen waren unter Contao 5 alle Stapel-INSERTs der Abgleiche (Vereine, Personen,
  Mitgliedschaften, Turniere, Auswertungen, Partien, Turnierhistorie, Hochstufungen — neue
  Datensätze kamen nie in den Spiegeltabellen an), die CSV-Importe von Personen,
  Mitgliedschaften und Vereinen, der Elo-XML-Import, beide Altdaten-Übernahmen, das
  Entdoppeln der Mitgliedschaften, die DWZ- und Elo-Ranglisten, die Bestenliste, Elo und Titel
  in den Listen, der Stand des örtlichen Bestands und die Abrufstatistik (Verlauf und
  Wochen-/Monatssummen blieben leer). Die Werte gehen jetzt ausgepackt an `execute()`
  (`...$werte`, bei Stapel-INSERTs `...array_merge(...$zeilen)`). Unter Contao 4.13 ändert
  sich am Ergebnis nichts
* Fix: **Die Konsolenbefehle hatten unter Contao 5 keinen Namen.** Symfony 7 liest
  `protected static $defaultName` nicht mehr: Jeder Aufruf von `contao-console` meldete
  fünfmal „cannot have an empty name", und `wertungsportal:vorladen`, `:token`, `:download`,
  `:converter` und `:swisschess` waren nicht aufrufbar — auch nicht als Cronjob. Der Name
  steht jetzt als `command` am Tag in der `services.yml`, das wirkt in Symfony 5.4 und 7.4
  gleich; `$defaultName` bleibt für Contao 4.13 stehen

  Geprüft mit 137 Unit-Tests, darunter zwei neue Wächter in `tests/Contao5/`: Der eine sucht
  mit dem PHP-Tokenizer nach `execute()` mit einem einzelnen Array und findet im Stand 1.43.0
  genau die 42 Stellen, der andere verlangt für jeden Befehl den Namen am Tag. Dazu ein
  Prüfstand in Contao 4.13.58 und 5.7.7 unter PHP 8.4, der jede Stelle über ihre Methode
  aufruft, mit mehreren Werten und mit einem (46 Prüfungen, Testzeilen in einer Transaktion,
  die zurückgerollt wird). Mit dem Code von 1.43.0 bestand 4.13.58 alle 46 (bei 69
  Abkündigungsmeldungen) und 5.7.7 eine; mit 1.43.1 bestehen beide alle 46, Prüfung für
  Prüfung mit denselben Ergebnissen und ohne Abkündigung. `cache:clear`, `cache:warmup` und
  `list wertungsportal` laufen in beiden Fassungen ohne Fehlermeldung und zeigen die fünf
  Befehle

## Version 1.43.0 (2026-09-14)

* Add: **Insert-Tags mit Wertungsdaten:** `{{dwz::NU…}}` (DWZ als Zahl),
  `{{elo::NU…}}` (Elo als Verweis auf das FIDE-Profil), `{{ftitel::NU…}}` (FIDE-Titel,
  mit `::lang` ausgeschrieben) und `{{verein::NU…}}` (Vereinsname, mit `::30` auf 30
  Zeichen gekürzt), je auch mit dem Präfix `cache_`. Die Tags lagen bis Helper-Bundle
  2.x dort, erwarteten die DeWIS-ID und fragten die abgeschaltete DeWIS-Schnittstelle
  ab; hier erwarten sie die NU-Nummer. **Ein Tag mit einer alten DeWIS-ID bleibt
  leer** — die Seiten müssen umgestellt werden, die Suchabfragen dafür stehen in
  `docs/insert-tags.md`
* Add: Die Werte kommen aus den Spiegeltabellen (DWZ, Verein) und der Elo-Tabelle
  (Elo, Titel), nicht von der Schnittstelle: kein Abruf bei nu, keine Zählung in
  Abrufstatistik, Zugriffs-Log und Besucherbremse. Jede Person wird je Seitenaufruf
  einmal gelesen; 40 Personen mit je vier Tags brauchten 22 bis 27 ms
* Add: Gesperrte, unbekannte und unveröffentlichte Personen, Werte ohne NU-Nummer und
  Fehler ergeben eine leere Ausgabe; fremde Tags gehen unverändert an die übrigen
  Hooks weiter. Vereinsname und Titel werden für HTML maskiert
* Add: Einstellung **Ersetzungen im Vereinsnamen** in der neuen Gruppe „Insert-Tags"
  (deutsch und englisch). Schlüssel und Voreinstellung stammen aus dem Helper-Bundle
  2.x — ein dort gespeicherter Wert gilt ohne Übernahme weiter. `+` steht für ein
  Leerzeichen, ersetzt wird ohne Rücksicht auf Groß- und Kleinschreibung, gekürzt erst
  danach und nach Zeichen. Im Testbestand macht die Voreinstellung 6 von 1.158
  Vereinsnamen falsch („Schachvereinigung" → „SVigung", „Rochade Eving" →
  „Rochadeing"); die Doku zeigt, was sich über die Einstellung abfangen lässt
* Change: Der Hook der Tags steht vor allen anderen `replaceInsertTags`-Hooks, damit
  ein noch installiertes Helper-Bundle 2.x die Tags nicht mit einer leeren Ausgabe
  abfängt. Die `composer.json` erlaubt jetzt auch das Helper-Bundle 3.x
* Change: `Lokal::karteikarte()` ist öffentlich — die Tags lesen die Person darüber;
  die Methode hat keine Seiteneffekte
* Fix: **Unter Contao 5 war niemand gesperrt.** `Helper::getBlacklist()` übergab die
  Nummern als Array an `Statement::execute()`. Contao 4.13 packt ein solches Array
  aus, Contao 5 macht daraus einen einzigen serialisierten Parameter: Eine Nummer
  traf nichts, mehrere Nummern ließen die Abfrage mit „Invalid parameter number"
  scheitern (in Contao 5.7.7 nachgestellt). Das betraf alle Ausgaben mit
  Sperrprüfung, nicht nur die neuen Tags. Unter Contao 4.13 ändert sich nichts

  Geprüft mit 27 neuen Unit-Tests (108 insgesamt) und einem Prüfstand in Contao
  4.13.58 und 5.7.7 unter PHP 8.4: alle Tags über den Insert-Tag-Parser des Kerns
  gegen Testzeilen und den echten Bestand, Hook-Reihenfolge, Voreinstellung, eigene
  Ersetzungen, Besucherbremse und das Einstellungsformular in beiden Sprachen

## Version 1.42.1 (2026-09-14)

* Fix: **Layout des Rohdaten-Moduls.** Der Formularkasten endete über den Feldern,
  die Eingabefelder samt Hilfetexten ragten unten heraus, und die rechte Spalte
  klebte ohne Abstand an der linken. Die Vorlage folgt jetzt dem Markup, das Contao
  selbst für Formularfelder ausgibt: Jedes Feld trägt `widget` zusätzlich zu `w50`
  — erst `.widget` gibt die 15 px Rand, mit denen `.w50` rechnet —, der Kasten
  trägt `cf` und hält damit die fließenden Felder, und die Checkbox neben dem
  Auswahlfeld sitzt wie im Kern in `widget w50 m12 cbx`
* Fix: Dasselbe im **Zwischenspeicher**-Modul, das die gleiche Formularstruktur
  hatte und denselben Fehler zeigte

  Gemessen auf statischen Prüfseiten mit der echten Ausgabe beider Module und der
  Backend-CSS von Contao 4.13 und 5.7. Vorher war der Kasten 37 px hoch, die Felder
  ragten bis zu 295 px heraus (auf der Standardseite 19 px über die Box `content`
  hinaus), die Spaltenlücke betrug 0 px. Nachher liegt alles im Kasten, die Lücke
  beträgt 30 px, der Rand je 15 px — in beiden Contao-Fassungen gleich, auch bei
  einem Fenster unter 768 px, wo die Felder untereinander stehen

## Version 1.42.0 (2026-09-14)

* Add: **Backend-Modul „Rohdaten"** (WP | Rohdaten). Es ruft eine der zwölf
  Schnittstellenfunktionen auf und liefert die Antwort als JSON-Datei — so, wie
  nu sie schickt: ohne Zwischenspeicher, ohne Abgleich mit den Spiegeltabellen,
  ohne die Ergänzungen des Frontends und ohne Zählung in der Abrufstatistik.
  Anlass: Die Auswertung des 22. Rostocker Schach-Opens und der
  Spielberichtsbogen eines Teilnehmers wurden in genau der Form gebraucht, in der
  nu sie ausliefert. Beschrieben in `docs/rohdaten.md`
* Add: Wahlweise eingerückt (lesbar). Ohne Häkchen kommen die Bytes unverändert —
  nur diese Fassung ist mit der Antwort von nu identisch. Eingerückt bleiben
  Struktur und Werte erhalten: `{}` bleibt ein Objekt, `1.0` eine Kommazahl,
  große Ganzzahlen werden nicht gerundet
* Add: Antwortet nu nicht mit HTTP 200, erscheinen Status, Adresse, Meldung, ein
  Hinweis zur wahrscheinlichen Ursache und der Anfang des Antworttexts auf der
  Seite — statt eine Fehlerseite als „Rohdaten" herunterzuladen. Die Hinweise
  kennen die Fälle aus dem Betrieb: erschöpftes Tokenkontingent,
  Spielberichtsbogen mit falscher Kennung, UUID in Großbuchstaben
* Add: Jeder Abruf steht im Systemprotokoll. Die Datei geht mit
  `Cache-Control: no-store` an den Browser, weil sie Personendaten enthält
* Change: **`API::adresse()` baut die Adressen aller zwölf Funktionen** — die
  einzige Stelle, an der sie entstehen. `getAPI()` ist darauf umgestellt; für das
  Frontend sind die Adressen unverändert, bis hin zum abschließenden `&`, und mit
  Tests festgehalten. Neu ist nur, dass Pfadteile kodiert werden: Eine Eingabe wie
  `../tournaments` bricht nicht mehr aus dem Pfad aus und spricht keinen anderen
  Endpunkt mit dem Zugangstoken des DSB an
* Change: `OAuth2Client` liefert den Antworttext auf Anforderung unverändert mit
  (`$rohantwort`, Schlüssel `roh`). Für die gewöhnlichen Abrufe bleibt er aus,
  sonst hielte jeder Abruf zwei Fassungen im Speicher
* Fix: **Fünf Vorlagen waren unter Contao 5 nicht lauffähig** — im Backend
  Zwischenspeicher, Elo-, Personen- und Vereine-Import, im Frontend das
  Antragsformular für Zugangsschlüssel der Vereinslisten-Schnittstelle. Sie
  benutzten die Konstante `REQUEST_TOKEN`, die nur Contao 4.13 noch definiert;
  unter Contao 5 bricht PHP an dieser Stelle mit einem Fehler ab. Der Token kommt
  jetzt über `contao.csrf.token_manager->getDefaultTokenValue()`, das es in beiden
  Generationen gibt und das in 4.13 nachweislich denselben Wert liefert
* Add: 27 weitere Unit-Tests (81 gesamt) — alle zwölf Adressen, die Kodierung der
  Pfadteile, ein Abgleich gegen `API::endpunkte()`, Eingabeprüfung, Dateiname und
  Aufbereitung

  Geprüft in Contao 4.13 mit echten Antworten von nu, ausschließlich über
  öffentliche Endpunkte und damit ohne Token: 32 Zusicherungen — Formular,
  Funktionswechsel ohne Abruf, Eingabeprüfung, fehlende Zugangsdaten,
  abgeschaltete Schnittstelle, Download der Karteikarte **Byte für Byte gleich**
  mit einem direkten cURL-Abruf, eingerückte Fassung mit denselben Daten, 404 mit
  Hinweis auf der Seite, kein Tokenabruf, Protokollzeilen, echter Token in beiden
  Formularen. Gegenprobe zum Frontend-Weg an der Vereinsliste: nu liefert 2.385
  Einträge, `getAPI()` 2.399 — die 14 Landesverbände aus `BugfixVerbaende()`. In
  der Rohdatei steht davon keiner. Statisch außerdem PHPStan Stufe 5 gegen die
  Klassen von Contao 5.7: die beiden neuen Klassen ohne Befund

## Version 1.41.0 (2026-09-10)

* Fix: **Jeder auffällige Wert steht jetzt genau einmal im Protokoll.** Der
  Vorlader läuft jede Nacht über dieselben Turniere, und die Dublettenliste galt
  nur je Seitenaufruf — im August 2026 standen 21 Fälle als 45 Zeilen in
  `wertungsportal-auffaellig-2026-08.log`. Die Monatsdatei ist jetzt ihr eigener
  Merkzettel: Sie wird beim ersten Befund eines Abrufs gelesen, es braucht weder
  Tabelle noch zweite Datei, und mit dem Monatswechsel fängt die Zählung von
  selbst neu an. Zum Schlüssel gehört der Wert, damit ein **geänderter** Wert am
  selben Spieler wieder auffällt
* Fix: Die Zusammenfassung im Systemprotokoll zählt nur noch **neue** Befunde —
  vorher meldete sie Nacht für Nacht dieselbe Zahl
* Fix: **`{{flagge::}}` ohne Länderkürzel** (Verbandsranglisten). Ein Spieler
  ohne FIDE-Eintrag hat keine Nation; das ergab ein Insert-Tag mit leerem
  Argument, und Contao schrieb für jede solche Zeile ein „Unknown insert tag"
  ins Systemprotokoll — auf Verbandsseiten mit hunderten Spielern der häufigste
  Eintrag überhaupt. Neue Methode `Verbandsrangliste::flagge()` erzeugt das Tag
  nur für ein echtes dreistelliges Kürzel, sonst bleibt die Zelle leer
* Fix: **`Undefined array key "gender"`** in `Helper/Verbandsrangliste.php`. Die
  nu-Schnittstelle läßt das Feld bei einzelnen Spielern weg; es steht jetzt in
  demselben Guard-Block wie `fideId`, `rating` und `index`
* Change: Typografische Zeichen aus den Protokollmeldungen genommen (Gedankenstrich,
  deutsche Anführungszeichen). Sie erschienen im Log als `â€"` — ein
  Protokoll wird von vielen Werkzeugen gelesen, und Typografie ist dort ein
  Risiko ohne Nutzen. Umlaute bleiben
* Change: `Helper\Auffaellig` ruft `datei()` über `static::` auf, damit sich das
  Ziel im Prüfstand umlenken läßt
* Add: 13 neue Unit-Tests (54 Tests gesamt) — Dublettenprüfung über mehrere
  Abrufe, geänderter Wert, Spieler ohne nuLiga-Kennung, Flaggenausgabe

  Geprüft: Ein Prüfstand mit den **echten 21 Fällen** des August-Protokolls über
  fünf simulierte Nächte — 21 Zeilen statt 105, Zähler bei null, Umlautnamen
  unversehrt, Rika Scholz mit beiden Turnieren

## Version 1.40.0 (2026-09-10)

* Fix: **`wertungsportal:swisschess` brach auf dem Livesystem ab.** nu hat der
  `spieler.csv` am 10.09.2026 drei Spalten angehängt; der Erzeuger verglich die
  Kopfzeile bis dahin Zeichen für Zeichen und brach mitten im Cronjob mit
  „unerwartete Kopfzeile" ab. Die Spalten werden jetzt über ihre **Namen**
  zugeordnet — angehängte oder umgestellte Spalten sind damit gleichgültig
* Change: Die Prüfung wird dadurch nicht schwächer, sondern schärfer: Jede
  gebrauchte Spalte muß namentlich dastehen, sonst bricht der Lauf ab und nennt
  die fehlende beim Namen. Eine stillschweigend verrutschte Zuordnung — die DWZ
  im Elo-Feld — fiele erst im Turniersaal auf
* Add: **Die drei neuen Spalten werden genutzt.** `FIDE-Frauentitel`,
  `FIDE-Elozahl-Schnellschach` und `FIDE-Elozahl-Blitz` füllen die Felder 15, 22
  und 25, wenn zu einem Spieler kein Satz in `tl_wertungsportal_elo` steht —
  etwa bei einer FIDE-Kennung, die seit dem letzten XML-Import vergeben wurde.
  Liegt ein Elo-Satz vor, kommt der ganze Block weiterhin von dort; er ist der
  vollständige FIDE-Datensatz, die CSV führt nur einen Ausschnitt
* Add: 5 weitere Unit-Tests für die Spaltenzuordnung (41 Tests gesamt) — beide
  Kopfzeilen, vertauschte Spalten, fehlende Pflichtspalte, BOM, Frauentitel

  Geprüft: Läufe über beide Fassungen der `spieler.csv` (17 und 20 Spalten), mit
  vertauschter DWZ- und Elo-Spalte und mit fehlender FIDE-ID — 10 Zusicherungen.
  Dazu die 17 Formatprüfungen gegen die Originaldatei des DSB, jetzt mit
  gefülltem Frauentitel (99.969 von 99.970 Sätzen stimmen überein), und zwei
  vollständige Läufe des Befehls über die Konsole der 4.13-Installation

## Version 1.39.0 (2026-09-09)

* Add: **Die Swiss-Chess-Dateien enthalten jetzt alle FIDE-Spieler.**
  `Classes\SwissChess` reichert die DSB-Mitglieder aus `tl_wertungsportal_elo`
  um ihre FIDE-Angaben an (Schnell- und Blitzwertung, Partienzahlen, Frauen-,
  Amts- und Arena-Titel, Kennzeichen) und nimmt alle übrigen weltweit von der
  FIDE geführten Spieler als eigene Sätze auf. Aus rund 100.000 Zeilen werden
  damit knapp zwei Millionen — genau wie in den Originaldateien des DSB. Ist
  die Elo-Tabelle leer, entstehen die Dateien wie bisher nur mit den
  DSB-Mitgliedern
* Add: Kopien beider Archive unter festem Namen in
  `export/swiss10/dsb-swiss10.zip` und `export/swiss/dsb-swiss.zip`, analog zu
  `export/csv/` und `export/dos/` — der Downloadlink auf der Website bleibt
  damit gleich. Beim Überschreiben wird der bestehende Dbafs-Eintrag samt
  Prüfsumme aufgefrischt statt ein zweiter angelegt
* Add: 7 weitere Unit-Tests für die neu belegten Formatregeln (36 Tests
  gesamt)
* Fix: **Feld 16 und Feld 18 der LST sind zwei verschiedene Felder.** In 16
  steht der Schiedsrichter-/Trainertitel, in 18 der Arena-Titel der FIDE
  Online Arena (AGM, AIM, AFM, ACM); bisher rückte der Arena-Titel ersatzweise
  in Feld 16 nach. Betroffen waren 18.352 Sätze
* Fix: Feld 27 ist **kein** Blitz-K-Faktor, sondern eine Wiederholung von Feld
  26 (Blitzpartien) — so steht es in allen 1.973.816 Sätzen der Originaldatei
* Fix: Die K-Faktor-Felder 21 und 24 tragen ohne zugehörige Wertung eine „0",
  wie im Original; ohne FIDE-Kennung bleiben alle Felder 15 bis 27 leer
* Change: Die knapp zwei Millionen Sätze werden über **Eimerdateien** sortiert
  statt im Speicher, und die Elo-Tabelle wird über `iterateAssociative()`
  gelesen — anders wäre der Lauf nicht durchzubringen
* Change: `docs/swiss-chess.md` um die neuen Quellen, die Feldtabelle 15–27
  und die Nachweise erweitert

  Nachweis: Die Elo-Tabelle einer Prüfinstallation wurde mit allen 1.913.201
  FIDE-Kennungen der Originaldatei vom 02.09.2026 befüllt und die erzeugte
  Datei danach Feld für Feld dagegen gehalten: **1.916.405 von 1.916.407
  Sätzen** stimmen in den Feldern 15–27 überein (die beiden Ausreißer sind die
  einzigen vierstelligen Arena-Titel, die `foa_title` als `varchar(3)` kürzt).
  Der Index belegt genau dieselben 616 der 702 Eimer wie das Original.
  Offen bleibt allein der K-Faktor selbst — siehe `TODO.md`

## Version 1.38.0 (2026-09-09)

* Add: **Hintergrunddateien für Swiss-Chess** — der neue Befehl
  `wertungsportal:swisschess` erzeugt aus der Deutschland-Datei (LV-0-csv) das
  Dateipaar LST/SWX, und zwar in beiden Fassungen: für **Swiss-Chess ab 10.0**
  (alle Felder im Klartext, Spielerkennung ist die nuLiga-ID) und für **ältere
  Fassungen** (Zahlenfelder binär kodiert). Abgelegt wird gepackt im
  Jahresarchiv neben den CSV- und DOS-Paketen:
  `JJJJ/swiss10/dsb-swiss10_JJJJMMTT.zip` und `JJJJ/swiss/dsb-swiss_JJJJMMTT.zip`.
  Beschrieben in `docs/swiss-chess.md`
* Add: `Classes\SwissChess` mit der Formatkenntnis — Zahlenkodierung,
  Indexformel, Feldaufbau, Codepage. Das Format ist nirgends dokumentiert und
  wurde aus den beiden Originaldateien des DSB abgeleitet (16.08.2023 und
  02.09.2026, zusammen 3,2 Millionen Datensätze)
* Add: 12 Unit-Tests für die beiden tragenden Regeln — die Zahlenkodierung mit
  echten Beispielen aus der Originaldatei und die Indexformel an allen
  Grenzfällen
* Change: Der Ordner `SwissChess-Dateien/` mit den Referenzdateien des DSB
  steht jetzt in der `.gitignore`. Er ist mehrere hundert MB groß und dient nur
  zum Nachschlagen

## Version 1.37.0 (2026-09-02)

* Add: **Die Verbandsarchive gibt es jetzt zusätzlich im DOS-Format.** Neben
  `LV-x-csv_JJJJMMTT.zip` legt der Converter ein `LV-x-dos_JJJJMMTT.zip` ab —
  gleicher Inhalt, gleicher Spaltenaufbau, gleiche Dateinamen im Archiv, aber
  in die Codepage 850 umgewandelt. Ältere Schachprogramme unter DOS lesen die
  Dateien direkt ein und erwarten dort diesen Zeichensatz; in der Kodierung der
  nu-Dateien stünde bei ihnen statt „Müller" ein „MĂźller"
* Add: Die aktuellen Fassungen landen unter `export/dos/LV-x-dos.zip` neben
  `export/csv/` — genau die Aufteilung, die der frühere DeWIS-Server hatte.
  Im Jahresarchiv liegt die DOS-Fassung eines Landesverbands im selben Ordner
  wie die CSV-Fassung, die des DSB in einem eigenen Ordner `dos/`
* Change: Umgewandelt wird mit `iconv` und `//TRANSLIT`, nicht mit
  `mb_convert_encoding`: Für ein Zeichen, das die Codepage 850 nicht kennt,
  schreibt es eine lesbare Entsprechung statt eines Fragezeichens
* Change: **Das Sterbedatum erscheint erst, wenn die Person als verstorben
  gekennzeichnet ist.** „Verstorben an" ist aus der Hauptpalette in eine
  Unterpalette gewandert; die Checkbox schickt beim Umschalten ab, das Feld
  taucht also sofort auf. Bisher stand bei jeder Person ein leeres Datumsfeld
  im Formular
* Fix: Die Zwischenfassungen der DOS-Umwandlung werden über `try/finally`
  weggeräumt. Ohne das bliebe bei einem Fehler im Packen oder beim Eintrag in
  die Dateiverwaltung Müll im Packverzeichnis liegen — und der nächste Lauf
  packte ihn womöglich mit ein

## Version 1.36.0 (2026-09-02)

**Das Bundle läuft jetzt unter Contao 4.13 UND Contao 5, mit PHP 7.4 bis 8.4.**
Bisher stand in der `composer.json` `contao/core-bundle: ^4`, und an Dutzenden
Stellen wurde Code benutzt, den Contao 5 nicht mehr kennt.

> **ACHTUNG beim Deploy: Der Cronjob für die DWZ-Dateien muß umgestellt werden.**
> Die beiden Skripte `Wertungsportal_Download.php` und
> `Wertungsportal_Converter.php` sind ersatzlos entfallen; an ihre Stelle treten
> die Konsolenbefehle `wertungsportal:download` und `wertungsportal:converter`.
> Bleibt der alte Curl-Aufruf stehen, holt er nur noch eine 404-Seite — und das
> fällt niemandem auf. Einzelheiten in `docs/dwz-dateien.md`.

* Change: **Die kurzen Klassennamen sind weg** — 290 Stellen in 38 Dateien
  benutzen jetzt `\Contao\Database`, `\Contao\Input`, `\Contao\System` und so
  fort. Contao 5 meldet die kurzen Namen (`\Database`, `\Input`) nicht mehr an;
  jeder Aufruf wäre dort ein schwerer Fehler gewesen
* Change: `TL_MODE` ist in Contao 5 entfallen. Die sieben Frontend-Module und
  die `config.php` fragen jetzt `Helper::istBackend()`, das über den
  ScopeMatcher arbeitet
* Change: `\System::log()` und `log_message()` gibt es in Contao 5 nicht mehr,
  ebensowenig die Konstanten `TL_GENERAL`/`TL_ERROR`/`TL_CRON`. An ihre Stelle
  treten `Helper::systemlog()` (Monolog-Kanal `contao`, schreibt nach `tl_log`)
  und `Helper::protokoll()` (eigene Datei unter `var/logs`)
* Change: `TL_ROOT` und `$_SERVER['DOCUMENT_ROOT']` sind durch
  `Helper::projektpfad()` ersetzt. Der alte Weg schnitt drei Zeichen („web")
  vom Dokumentenverzeichnis ab — in Contao 5 heißt der Ordner „public", und auf
  der Kommandozeile gibt es gar keinen DOCUMENT_ROOT
* Fix: `Controller::generateFrontendUrl()`, die Konstante `FE_USER_LOGGED_IN`
  und `ContaoFrameworkInterface` sind in Contao 5 gestrichen. Ersetzt durch
  `PageModel::getFrontendUrl()`, den Token-Prüfer und `ContaoFramework`
* Fix: `Connection::getSchemaManager()` gibt es in DBAL 4 (Contao 5.7) nicht
  mehr — die Alias-Migration benutzt jetzt `createSchemaManager()`
* Fix: Der `_instanceof`-Block in der `services.yml` nannte
  `ContainerAwareInterface`. Die Schnittstelle ist in Symfony 7 gestrichen, und
  ein Verweis darauf läßt den Container gar nicht mehr bauen. Der Block war
  ohnehin wirkungslos: Keine Klasse dieses Bundles setzt eine der beiden
  Schnittstellen um
* Fix: `utf8_encode()`/`utf8_decode()` sind seit PHP 8.2 abgekündigt und fallen
  in PHP 9 weg. `Helper::Turnierkurzname()` kürzt jetzt direkt mit `mb_substr()`
  — nebenbei richtig für Namen mit Zeichen außerhalb von Latin-1, die der alte
  Umweg zerstört hätte
* Fix: **Die Turniersuche „Letzte x Monate" arbeitete mit einer nie gesetzten
  Variablen** (`$aktzeit`). PHP las sie als `null`, `date()` machte daraus die
  Jetzt-Zeit und schrieb eine Warnung. Seit PHP 8.1 ist die Übergabe von `null`
  zusätzlich abgekündigt; in PHP 9 hätte die Suche stillgelegen
* Fix: `Helper::Punkte()` rechnete `$points * 1`. Bei einem leeren Punktfeld —
  die Schnittstelle liefert das bei nicht ausgewerteten Turnieren — war das in
  PHP 7 harmlos, seit PHP 8 wirft es einen TypeError und legt die ganze
  Turnierausgabe lahm
* Fix: In `Verband.php` wurde die Zeilenzahl aus den Moduleinstellungen ohne
  Umwandlung addiert; ein nicht numerischer Wert hätte in PHP 8 einen TypeError
  geworfen
* Change: Die Abhängigkeit `codefog/contao-haste` ist gestrichen — sie wurde
  nirgends benutzt und hätte Contao 5 blockiert. `contao/core-bundle` steht
  jetzt auf `^4.13 || ^5.0`, MultiColumnWizard auf `^3.6 || ^4.0`; das
  abgekündigte `doctrine/doctrine-cache-bundle` ist raus
* Change: Die Einstellung „Cron-Token" ist entfallen. Sie sicherte den
  öffentlichen Aufruf der beiden Skripte ab, den es nicht mehr gibt
* Change: Neun alte Kommentarblöcke in `Helper.php` und `API.php` sind auf die
  Hausform gebracht — einige nannten Parameter, die es gar nicht gibt
* Add: `docs/dwz-dateien.md` beschreibt die beiden neuen Befehle und die
  Umstellung des Cronjobs

## Version 1.35.2 (2026-09-02)

* Change: **Die Föderation kommt jetzt ausschließlich aus `tl_wertungsportal_elo`**,
  nachgeschlagen über `persons.fideId`. `persons.fideNation` wird nicht mehr
  herangezogen: Das Feld stammt wie `nation` aus dem CSV-Import und wird kaum
  gepflegt — von den Angaben der Person ist allein die FIDE-ID verläßlich
* Fix: Damit kann ein vereinzelt gefüllter, womöglich veralteter `fideNation`-Wert
  den monatlich frisch importierten Elo-Bestand nicht mehr schlagen. Genau das
  wäre in 1.35.1 möglich gewesen und hätte einen Spieler in der falschen Liste
  gehalten
* Change: `personendaten()` liest eine Spalte weniger und schlägt die Föderation
  für jede Person mit FIDE-ID nach, statt die Abfrage von einem leeren
  `fideNation` abhängig zu machen

## Version 1.35.1 (2026-09-02)

* Fix: **Der Nationenfilter fragt jetzt zuerst die FIDE-Föderation und erst
  danach die Nation der Mitgliederdatei.** In 1.35.0 war es umgekehrt, und damit
  blieb ein ganzer Fall falsch: Georg Meier ist deutscher Staatsangehöriger,
  tritt bei der FIDE aber für Uruguay an und darf für Deutschland nicht spielen.
  Die Mitgliederdatei führte ihn als deutsch, also stand er weiterhin in der
  deutschen Rangliste — Leser, die ihn dort finden, wundern sich zu Recht
* Change: Eine Rangliste beantwortet die Frage „wer spielt für Deutschland?",
  nicht „wer hat einen deutschen Paß?". Die neue Reihenfolge stellt das her und
  bringt die DWZ-Liste außerdem mit der Elo-Liste in Einklang, die schon immer
  nach `country` der Elo-Tabelle filtert. Die Mitgliederdatei bleibt als zweite
  Stufe: Ohne FIDE-Eintrag gibt es keine Föderation, und dann ist sie die beste
  vorhandene Auskunft
* Fix: Die Föderation wird jetzt auch dann aus der Elo-Tabelle nachgeschlagen,
  wenn die Nation der Mitgliederdatei bekannt ist. In 1.35.0 unterblieb der
  Nachschlag in diesem Fall — und da `fideNation` im Bestand fast immer leer ist,
  wäre die erste Stufe sonst gar nicht zum Tragen gekommen
* Change: Das Ausgabefeld `nation` folgt derselben Staffel und nennt jetzt die
  Föderation, sonst die Nation der Mitgliederdatei. Dasselbe in `elo()`

## Version 1.35.0 (2026-09-01)

* Fix: **Der Nationenfilter der Ranglisten ließ Ausländer durch.** Im Livebetrieb
  standen in den Top-10-Listen des Topwertungszahlen-Bundles Spieler fremder
  Föderationen — bei den Männern, den Frauen und in den Jugendlisten. Ursache
  war, daß `Ranglisten::dwz()` nur `tl_wertungsportal_persons.nation` prüfte und
  einen leeren Wert als deutsch durchgehen ließ. Da das Feld allein aus dem
  Import der Vereinsmitglieder-CSV stammt und im Livebestand kaum gepflegt ist,
  fiel praktisch jede Prüfung auf „unbekannt, also behalten"
* Change: Der Filter fragt jetzt **in drei Stufen**, und die erste bekannte
  Antwort entscheidet: (1) die Nation der Mitgliederdatei, (2) die
  FIDE-Föderation — `persons.fideNation`, ersatzweise `country` der Elo-Tabelle
  über die FIDE-ID, (3) ist beides unbekannt, bleibt die Person in der Liste.
  Die zweite Stufe greift fast immer: Von den 200 bestbewerteten Spielern der
  Testinstallation haben **alle** eine FIDE-ID, von den ersten 1000 sind es 99 %
* Change: Die Reihenfolge der Stufen ist wesentlich und kein Zufall. Wer in der
  Mitgliederdatei ausdrücklich als deutsch geführt wird, bleibt deutsch — auch
  wenn er bei der FIDE für einen anderen Verband antritt. Ein „und" statt der
  Staffel würde genau diese Spieler aus der deutschen Rangliste werfen
* Change: Das Ausgabefeld `nation` folgt derselben Staffel und ist damit
  deutlich häufiger gefüllt als bisher. Ausgabe und Filter sagen dadurch
  dasselbe; vorher blieb das Feld bewußt leer, weil es dem Filter sonst
  widersprochen hätte
* Change: `elo()` bleibt unverändert — dort kam die Nation schon immer aus
  `country` der Elo-Tabelle, der Fehler betraf nur `dwz()`
* Change: Das Topwertungszahlen-Bundle hat sich seit seiner 1.7.1 mit einer
  eigenen Nachprüfung beholfen. Sie kann jetzt entfallen; die Prüfung steht da,
  wo sie hingehört, und niemand muß mehr in die Spiegeltabellen greifen

## Version 1.34.0 (2026-09-01)

* Add: **Fertige Ranglisten für andere Bundles** — die neue Klasse
  `Helper\Ranglisten` beantwortet die Frage „wer sind die besten deutschen
  Spieler dieser Altersklasse?" vollständig: `Ranglisten::dwz()` liefert die
  DWZ-Liste, `Ranglisten::elo()` die Elo-Liste, `Ranglisten::listentypen()` die
  zehn benannten Standardlisten (alle, w, u20, u20w, 50+, 50w+, 65+, 65w+, 75+,
  75w+). Der Aufrufer bekommt geteilte Platzziffern, keine Doppelten, Verein und
  Verbandskürzel — und muß weder die Schnittstelle noch die Spiegeltabellen
  kennen. Ausführlich beschrieben in `docs/ranglisten.md`
* Add: Das Bundle `contao-topwertungszahlen-bundle` kann damit seine eigene
  Beschaffung über die abgeschaltete DeWIS-SOAP-Schnittstelle aufgeben. Dort
  wurde für JEDEN Spieler der Trefferliste zusätzlich `tournamentCardForId()`
  aufgerufen — nur, um dessen Nation zu erfahren
* Change: `Ranglisten::dwz()` läuft über `API::autoQuery` und erbt damit die
  dreistufige Auslieferung. Die Liste kommt also auch dann, wenn nu gerade nicht
  antwortet; das Feld `quelle` sagt, ob sie von der Schnittstelle oder aus dem
  örtlichen Bestand stammt, `stand` nennt den Zeitpunkt der Daten
* Change: Der Nationenfilter läßt LEERE Werte durch. Die Nation steht allein in
  `tl_wertungsportal_persons.nation` und stammt aus dem Import der
  Vereinsmitglieder-CSV; die Schnittstelle liefert das Feld gar nicht. Wer
  Leerwerte ausschlösse, verlöre jeden Spieler, dessen Datensatz allein über die
  Schnittstelle entstanden ist
* Change: Angefordert wird das Vierfache des Bedarfs, weil die Schnittstelle
  keinen Nationenfilter kennt; reicht es nicht, wird einmal mit der Obergrenze
  von 1000 nachgefordert. Der alte Weg über DeWIS brauchte den Faktor 20 — dort
  wurde gegen die FIDE-Nation geprüft
* Change: Die fertigen Listen bekommen einen eigenen Zwischenspeicher
  (`wp_Rangliste`), der mit „Cache leeren" und nach jedem FIDE-Elo-Import
  mit weggeräumt wird. Cachezeit und Schalter kommen von der Funktion
  `Verbandsliste`
* Add: Erste Unit-Tests des Bundles (`tests/`, 17 Prüfungen) für die Regeln, die
  ohne Datenbank gelten: geteilte Platzziffern, Altersfilter mit beiden
  `birthyear`-Formaten, Entdoppeln, Nationenfilter, Mitgliedschaftsauswahl,
  Verbandskürzel
* Fix: In `Helper.php` stand der Kommentarblock von `leererFIDESatz()` seit
  1.32.1 über der falschen Funktion — `datensaetze()` war dazwischengerutscht

## Version 1.33.0 (2026-08-16)

* Change: **Die Vereinsliste im Backend zeigt jetzt vier Spalten** — VKZ, Vereinsname, Status
  und das Vereinslogo (auf 16 Pixel gerechnet). „Verband (VKZ)" und „Übergeordneter Verband
  (VKZ)" sind raus: Sie wiederholten nur die ersten Stellen der Kennziffer und machten die
  Liste breit, ohne etwas zu zeigen
* Change: **Abgemeldete Vereine stehen grau** (Löschkennzeichen `DELETE_STATE_TRUE`), passend
  zur Statusspalte daneben. Wie bei den unveröffentlichten Datensätzen über `:has()` im
  Backend-CSS — eine Zeilenklasse gibt Contao im Spaltenmodus nicht her
* Change: **Die Suche greift nur noch auf Vereinsname und VKZ.** Bisher durchsuchte sie
  dreizehn Felder mit, darunter Anschriften, Sportstätten und Bemerkungen
* Change: **Drei Filter entfernt** — „Ohne Spielbetrieb", „Reiner Schachverein" und
  „Verband/Bezirk/Kreis". Status, Verband und Veröffentlicht bleiben
* Change: Die Feldbeschriftung „Vereinskennziffer (VKZ)" heißt jetzt kurz **„VKZ"**,
  „Logodatei" heißt **„Logo"**
* Change: **„Personen" heißt in den sichtbaren Texten „Spieler"** — CSV-Import, Importmaske,
  Detailansicht und Modulbeschreibungen. Nicht angetastet bleibt „nuLiga-Personen-ID": Sie
  benennt das Feld der Schnittstelle, und eine abweichende Beschriftung verwirrt mehr, als sie
  hilft
* Fix: Der Hilfetext des nächtlichen Vorladens nannte noch 180 Sekunden — seit 1.31.0 sind es
  300

## Version 1.32.1 (2026-08-16)

**Behebt einen HTTP 500 auf den Vereins- und Verbandsseiten, während nu nicht erreichbar war.**

* Fix: **`TypeError: Cannot access offset of type string on string`** in `Classes/Verein.php`.
  nu antwortete mit **HTTP 503 und einer HTML-Seite**; die landete als Zeichenkette in
  `$result['body']`, und der Zugriff `$result['body']['data'][0]['clubName']` darauf ist in
  PHP 8 fatal. Statt der Vereinsliste aus dem örtlichen Bestand bekam jeder Besucher eine
  Fehlerseite. `Classes/Verband.php` hatte dieselbe Stelle — die Prüfung dort stand *hinter*
  dem Zugriff und griff deshalb nicht
* Fix: **502, 503 und 504 wecken jetzt die Notreserve.** Bisher tat das nur HTTP-Code 0
  („keine Antwort"). Diese drei Codes sagen aber „der Dienst ist gerade nicht da" und nicht
  „diesen Datensatz gibt es nicht" — also genau der Fall, für den der Notbetrieb gebaut wurde.
  Besucher bekommen damit Zwischenspeicher oder örtlichen Bestand samt Altershinweis. Ein 500
  bleibt bewusst außen vor: Der kann auch an der Anfrage liegen
* Add: **`Helper::datensaetze()`** liefert die Datensätze einer Antwort immer als Array — auch
  wenn `body` eine Zeichenkette, `null` oder gar nicht vorhanden ist. Die beiden Modulstellen
  gehen jetzt darüber
* Der Vereinsname fällt gestaffelt zurück: Backend-Alternativname → Antwort der Schnittstelle →
  Name aus dem örtlichen Vereinsbestand → „Verein <Kennziffer>". Vorher gab es nur die ersten
  beiden — und ohne Antwort einen Fatal

## Version 1.32.0 (2026-08-16)

* Change: **Der Menüpunkt im Frontend heißt wieder „Spieler"** (statt „Personen"), ebenso die
  Überschrift der Seite und das Backend-Modul
* Add: **Eigenes Backend-Modul „Einstellungen"** in der Wertungsportal-Gruppe. Die 41
  Einstellungen des Bundles stehen dort in **elf aufklappbaren Gruppen** (Anzeige, Seiten,
  Zugang, Live-Abruf, Zwischenspeicher, Vorladen, E-Mail, Vereinslisten-Schnittstelle, Bremse,
  Protokolle, Bilder) statt in einem einzigen Block. Unter System → Einstellungen erscheinen
  sie nicht mehr — dort sind wieder nur die 107 Felder von Contao und den übrigen Bundles
* **Keine Datenübernahme nötig:** Gespeichert wird weiterhin in `tl_settings`, also in der
  `localconfig.php`. Es hat sich nur der Ort geändert, an dem man die Werte bearbeitet — jeder
  Lesezugriff im Code bleibt gültig, und die eigenständigen Download-Skripte finden ihren Token
  wie bisher
* Die Palette wird über den **`loadDataContainer`-Hook** gesetzt, nicht in der DCA-Datei: DCAs
  laden alphabetisch nach Paketnamen, und jedes Bundle hängt seine Felder mit `.=` an. In der
  DCA-Datei gesetzt, kamen anschließend **80 fremde Felder** wieder dazu

## Version 1.31.0 (2026-08-16)

* Change: **Zeitbudget des Vorladers auf 300 Sekunden** (vorher 180). Bei 13 Terminen je Nacht
  sind das bis zu 65 Minuten Abrufzeit; zwischen zwei Läufen bleiben im Zehn-Minuten-Takt noch
  fünf Minuten Ruhe. Gemessen: **1202 Abrufe in einem Lauf**
* Fix: **Abgerissene Verbindungen werden einmal wiederholt.** Auf dem Livesystem scheiterte
  rund jeder 200. Abruf mit „HTTP/2 stream 1 was not closed cleanly: CANCEL (err 8)" — der
  Server bricht dabei einen einzelnen Strom der gemeinsam genutzten Verbindung ab. Betroffen
  sind vor allem sehr große Turniere: „DWZ-Restpartien Juli 2024 bis Juni 2026" hat **6000
  Partien** und kostet allein 60 Abrufe in Folge. Ein zweiter Versuch nach 0,2 Sekunden geht in
  aller Regel durch — 60 Seiten am Stück ohne einen einzigen Fehlschlag nachgemessen
* Wiederholt wird nur bei einem Abriss der **Verbindung** (cURL 16, 18, 52, 55, 56, 92),
  ausdrücklich **nicht** bei Zeitüberschreitung (28): Dort ist die Wartezeit schon voll
  verbraucht, ein zweiter Versuch verdoppelte sie nur

## Version 1.30.0 (2026-08-14)

**Der Grund für „Too much access tokens" steht fest — er stand im eigenen Tokenprotokoll.**

* Fix: **Wettlauf bei der Tokenerneuerung.** Läuft das Token ab, während mehrere Seitenaufrufe
  gleichzeitig arbeiten, erneuerten sie **alle**. nu verbraucht ein Refresh-Token beim Einlösen
  (Rotation): Der erste bekommt ein neues, die übrigen „HTTP 400: Refresh Token already used or
  invalid" — und weichen auf `client_credentials` aus. **Jedes Ausweichen erzeugt eine neue
  Token-Familie.** Im Protokoll des Livesystems standen an einer einzigen Sekunde bis zu drei
  davon; über den Tag summierte es sich, bis nu abwies
* Eine **Dateisperre** zieht die Erneuerung jetzt auf einen Vorgang zusammen. Wer sie hält,
  erneuert; die anderen warten kurz und finden danach das frische Token vor, ohne selbst
  anzufragen. Nach dem Erhalt der Sperre wird erneut in der Datei nachgesehen — ohne diese
  zweite Prüfung würden die Wartenden der Reihe nach doch alle anfragen
* Läßt sich die Sperre nicht setzen (kein `flock`, keine Schreibrechte), wird ohne sie
  gearbeitet: lieber ein möglicher Wettlauf als gar kein Token
* Add: **`wertungsportal:token --auswertung`** wertet das Tokenprotokoll aus: Anfragen je
  Stunde, neue Token-Familien, erkannte Wettläufe und wie viele Familien daraus entstanden.
  Das sind die Zahlen für ein Gespräch mit dem Betreiber der Schnittstelle über das Kontingent

## Version 1.29.2 (2026-08-13)

* Fix: **Die Vereinssuche fand keine Namen mit Sonderzeichen.** „baden-baden" wurde mit
  „Der Suchbegriff darf nur Buchstaben, Zahlen und Leerzeichen enthalten!" abgewiesen —
  ebenso alles mit Punkt (`e.V.`), Schrägstrich (`Ludwigshafen/Rhein`), Komma oder
  Kaufmanns-Und. Betroffen waren **966 von 2401 Vereinsnamen**, also 40 % des Bestands
* Die Zeichenliste hat dabei nichts geschützt: Contao wandelt `< > " ' ( ) = \ #` schon in
  `Input::get()` in Entities um, und verglichen wird ohnehin über `Helper::alias()`, dessen
  Ausgabe nur `[a-z0-9-]` enthält — ein Angriffsversuch wird damit zu einem harmlosen
  Suchbegriff, der schlicht nichts findet
* Geprüft wird jetzt die Frage, auf die es ankommt: Bleibt nach der Umwandlung überhaupt
  etwas übrig? Bei „---" oder „..." nicht — dann kommt weiterhin ein Hinweis, statt den
  gesamten Bestand auszugeben
* Spieler- und Turniersuche hatten diese Hürde nicht

## Version 1.29.1 (2026-08-13)

* Fix: **Ein fehlendes Refresh-Token in der Antwort wurde als „es gibt keins" gedeutet.** Nach
  RFC 6749 §6 *kann* der Server bei einer Erneuerung ein neues ausstellen — muss aber nicht;
  dann gilt das bisherige weiter. Das Bundle setzte es in diesem Fall auf null und musste beim
  nächsten Ablauf über `client_credentials` gehen. Das erzeugt eine **neue Token-Familie**, und
  bei 300 Sekunden Lebensdauer wäre das alle zehn Minuten eine — genau das, woran das
  Kontingent von nu vollläuft. Jetzt bleibt ein vorhandenes Refresh-Token erhalten
* Add: **Jede Tokenanfrage wird aufgezeichnet** (`var/logs/wertungsportal-token-JJJJ-MM.log`):
  Zeitpunkt, Art (`client_credentials`/`refresh_token`), ausgestellt oder abgelehnt, Grund und
  Herkunft (cli/web). Eine Zeile je Anfrage, nicht je Abruf. `wertungsportal:token` zählt die
  des laufenden Tages zusammen — die Zahl, die fehlt, wenn man mit nu über das Kontingent
  sprechen will
* `wertungsportal:token --pruefen` zieht jetzt ein Fazit: Antwortet der öffentliche Endpunkt
  und der geschützte nicht, sagt der Befehl ausdrücklich, dass es nicht an dieser Anlage liegt

## Version 1.29.0 (2026-08-13)

* Add: **Befehl `wertungsportal:token`** — zeigt, ob das Zugangstoken richtig zwischengespeichert
  wird. Er fragt von sich aus **nichts** bei nu an und kostet damit auch kein Token. Ausgegeben
  werden Ablageort, Schreibbarkeit, Gültigkeit des hinterlegten Tokens und eine laufende
  Wartezeit. Mit `--pruefen` zusätzlich je ein Abruf auf einen öffentlichen und einen
  geschützten Endpunkt
* Die entscheidende Zeile ist **„Schreibbar"**: Steht dort NEIN, holt sich jeder Seitenaufruf
  und jeder Cronlauf ein eigenes Token — dann ist das Kontingent bei nu binnen Stunden
  erschöpft, und daran ändert Abwarten nichts. Bisher ließ sich das von außen nicht feststellen
* Add: **Ein HTTP 401 mitten im Betrieb wird jetzt protokolliert.** Weist die Schnittstelle
  einen Abruf ab, obwohl ein gültiges Token vorlag, erneuert das Bundle das Token — und
  verbraucht damit ausgerechnet das Kontingent, an dem es womöglich gerade scheitert. Ohne
  diese Zeile war das nicht zu erkennen. Einmal je Aufruf, nicht je Abruf
* Fix: Scheitert die Erneuerung nach einem 401, greift jetzt dieselbe Wartezeit wie bei jedem
  anderen abgelehnten Tokenabruf — vorher lief dieser Zweig daran vorbei
* Gemessen: **Ein Token der Produktivschnittstelle lebt 300 Sekunden.** Innerhalb eines
  Vorladelaufs reicht also eines; jede Pause von mehr als fünf Minuten kostet ein neues

## Version 1.28.1 (2026-08-13)

* Fix: **Im Systemprotokoll stand nur die allererste Störung eines Aufrufs**, alle weiteren
  fielen weg — auch dann, wenn sie eine ganz andere Ursache hatten. Für einen Seitenaufruf war
  das richtig (dieselbe Störung trifft alle Abfragen), für einen Vorladelauf über Minuten mit
  Hunderten Abrufen nicht. Jetzt kommt **jeder verschiedene Grund einmal** ins Protokoll,
  höchstens zehn je Lauf. Gilt ebenso für gescheiterte Abgleiche
* Add: **`--protokoll=DATEI` beim Befehl `wertungsportal:vorladen`** schreibt alle Fehlschläge
  zusätzlich mit Uhrzeit in eine Datei. Bei einem langen Lauf scrollen die ersten Meldungen
  sonst aus dem Fenster — und gerade der Anfang ist oft der aufschlussreichste Teil. Die Datei
  wird zu Beginn angelegt: Läßt sie sich nicht schreiben, sagt der Befehl das sofort, statt
  nach zwei Minuten Lauf

## Version 1.28.0 (2026-08-13)

* Add: **Befehl `wertungsportal:vorladen`** — stößt das Vorladen sofort an und zeigt dabei zu.
  `contao:cron` taugt dafür nicht: Es führt nur aus, was nach Zeitplan fällig ist, und der
  Vorlader steht auf „alle 10 Minuten zwischen 1 und 3 Uhr". Ein Erzwingen oder das gezielte
  Auslösen eines einzelnen Cronjobs kennt Contao 4.13 nicht
* **Jeder Fehlschlag erscheint sofort mit Grund.** Der Cronjob schweigt bis zur Zusammenfassung
  — er fängt jeden Fehler ab, damit ein einzelnes Turnier den Lauf nicht beendet, und ein
  abgefangener Fehler erreicht die Ausgabe nie. Genau diese Lücke schließt der Befehl
* `--budget=600` für eine längere Laufzeit, `--alle` zeigt auch die erfolgreichen Abrufe.
  Rückgabewert 0 fertig, 1 abgebrochen, 2 gar nicht gelaufen (mit Angabe, welche Einstellung
  im Weg steht)
* Die Ruhezeit nach dem Abschlusslauf gilt beim Aufruf von Hand nicht; die Einstellungen im
  Backend gelten weiter
* Dafür neu am Vorlader: `setMelder()`, `setBudget()`, `setAufAbruf()` und `abgebrochen()`.
  Der Cronjob nutzt keine davon und verhält sich unverändert
* Fix: Wurde ein Abruf ohne Fehler beantwortet, aber trotzdem nichts abgelegt (Cachezeit 0),
  blieb im Protokoll die Meldung des vorigen Fehlschlags stehen und zeigte auf die falsche
  Ursache
* Doku: `docs/vorladen.md`, Abschnitt „Von Hand anstoßen"

## Version 1.27.0 (2026-08-13)

* Add: **Unmögliche Werte der Schnittstelle werden protokolliert** — mit Spieler, Turnier und
  den Zahlen, aus denen sie sich errechnen. Anlass ist die negative Turnierleistung vom
  13.08.2026: Nach der Wertungsordnung kann die Leistung nicht unter null fallen, der Wert ist
  also ein Fehler bei nu. Meldbar war er bisher nicht — übrig blieb eine SQL-Meldung ohne Namen
* Geprüft werden alle Ganzzahlfelder der Spielerdaten, die nicht negativ sein können:
  Turnierleistung, DWZ alt/neu, Index alt/neu, Gegnerschnitt, Partienzahl und Geburtsjahr
* Die Befunde stehen in `var/logs/wertungsportal-auffaellig-JJJJ-MM.log`, semikolongetrennt mit
  Kopfzeile — die Datei lässt sich unverändert an nu weiterreichen. **Partien, Gegnerschnitt und
  Punkte stehen mit dabei**, sonst müsste die Gegenseite den Fall selbst zusammensuchen
* Eine Zusammenfassung geht ins Systemprotokoll, damit die Datei nicht unbemerkt liegenbleibt.
  Ohne Befunde wird nichts geschrieben — weder Datei noch Protokollzeile
* Der beanstandete Wert wird trotzdem übernommen und angezeigt. Ihn stillschweigend auf 0 zu
  setzen wäre schlechter: Dann wäre die Ausgabe falsch, ohne dass es jemandem auffiele
* Doku: `docs/auffaellige-werte.md`

## Version 1.26.2 (2026-08-13)

**Spaltenänderung — beim Deployment `contao:migrate` ausführen.**

* Fix: **Die Turnierleistung darf negativ sein.** `tournamentPerformance` stand in
  `tl_wertungsportal_tournaments_evaluation` und `tl_wertungsportal_persons_tournaments` als
  `int(10) unsigned`. Sie errechnet sich aber aus dem Schnitt der Gegner und dem erzielten
  Anteil — wer in einem schwachen Feld ohne Punkt bleibt, kommt rechnerisch unter null. Auf
  einem Server im Strict-Modus brach damit der ganze Abgleich ab („Out of range value for
  column 'tournamentPerformance'"), auf einem ohne wurde der Wert lautlos zu 0 gekappt. Jetzt
  `int(11)`
* Fix: **Ein gescheiterter Abgleich reißt die Antwort nicht mehr mit.** Das Spiegeln in die
  örtlichen Tabellen läuft in jedem Zweig NACH dem Abruf; steht die Antwort schon, wird sie
  jetzt ausgeliefert und abgelegt, auch wenn das Wegschreiben scheitert. Der Grund kommt ins
  Systemprotokoll. Bisher riß ein einziger Datensatz, der nicht in seine Spalte paßte, den
  ganzen Aufruf mit: Der Besucher bekam einen Fehler, nichts landete im Zwischenspeicher, und
  der Vorlader lief Nacht für Nacht gegen dasselbe Turnier
* **Nach dem Update:** Turniere, deren Auswertung bisher an dieser Stelle scheiterte, werden
  beim nächsten Abruf normal übernommen. Wo eine negative Leistung zuvor als 0 gespeichert
  wurde (Server ohne Strict-Modus), berichtigt sich das mit dem nächsten Abgleich des Turniers

## Version 1.26.1 (2026-08-12)

**Behebt einen Ausfall der geschützten Endpunkte seit 11.08.2026.**

* Fix: **Die Tokendatei liegt jetzt in `system/tmp/wertungsportal-token.json`** statt in
  `sys_get_temp_dir()`. Das Systemverzeichnis gehört nicht der Anwendung: Webserver und
  Kommandozeile laufen dort je nach Hoster unter verschiedenen Benutzern oder in getrennten
  Namensräumen (systemd `PrivateTmp`), und ein Aufräumdienst kann dazwischenfahren. Ließ sich
  die Datei nicht schreiben, holte sich **jeder einzelne Abruf ein eigenes Zugangstoken** —
  bei einem Vorladelauf Hunderte in Minuten, bis nu mit „Too much access tokens for the
  requested client-id" abwies
* Fix: **Nach einem abgelehnten Tokenabruf wird 300 Sekunden gewartet.** Bisher hinterließ ein
  Fehlschlag nichts, also fragte der nächste Abruf sofort wieder von vorn an — bei einem
  Kontingentfehler fütterte das genau die Ursache, und die Anlage kam aus dem Zustand nicht
  mehr heraus. Ein Verbindungsausfall (kein HTTP-Code) ist ausgenommen, der belastet die
  Schnittstelle nicht
* Fix: **Innerhalb eines Laufs reicht ein Token**, auch wenn die Datei nicht beschreibbar ist —
  das Token liegt zusätzlich im Arbeitsspeicher des Prozesses. Ein gescheiterter Schreibversuch
  wird einmalig im Systemprotokoll gemeldet, statt lautlos zu bleiben
* Fix: **Ein Tokenausfall zeigt Besuchern keine Fehlermeldung mehr**, sondern die Daten aus dem
  Zwischenspeicher oder dem örtlichen Bestand samt Hinweis auf deren Alter. Ein verweigerter
  Zugang sagt nichts über die angefragten Daten aus — er gehört zu den Störungen, nicht zu den
  Fehlantworten
* Fix: **Die Protokollzeile des Vorladers nennt den Grund** („zuletzt: Turnierauswertung —
  Token-Anfrage fehlgeschlagen (HTTP 403): Too much access tokens …"). Bisher stand dort nur
  „5 Fehlschläge, Lauf abgebrochen" — anderthalb Tage lang, ohne dass daraus hervorging, woran
  es lag
* Doku: `docs/vorladen.md` bekommt den Abschnitt „Wenn die Schnittstelle das Zugangstoken
  verweigert" mit Erkennungsmerkmalen und Abhilfe

## Version 1.26.0 (2026-08-10)

* Add: **Die Vereinslisten-Schnittstelle liefert die FIDE-Wertungen für Schnell- und
  Blitzschach mit** — zwei neue Felder `eloSchnell` und `eloBlitz` je Spieler. Sie stammen
  aus dem XML-Import der FIDE in die eigene Tabelle; nu kennt nur die Standard-Elo. Die drei
  Wertungen sind voneinander unabhängig: Wer nur Blitz spielt, bekommt nur dort eine Zahl.
  Fehlt eine Wertung, steht `null` da — nie eine 0, die bei FIDE „keine Wertung" heißt und in
  einer Tabelle wie eine echte Zahl aussähe
* Change: **Die FIDE-Werte werden bei jeder Anfrage frisch nachgeschlagen.** Bisher kamen sie
  aus der zwischengespeicherten nu-Antwort und waren damit so alt wie der Eintrag — nach einem
  Elo-Import standen bis zu 24 Stunden lang die alten Zahlen in der Schnittstelle. Kostenpunkt
  ist eine einzige Sammelabfrage je Anfrage. Nebeneffekt: Die neuen Felder sind **sofort nach
  dem Deployment** da, ohne dass der Zwischenspeicher geleert werden muss
* Change: **Das PHP-Beispiel in der Schlüssel-E-Mail** gibt die beiden neuen Spalten mit aus
* Die Felder kommen **zusätzlich** — bestehende Auswertungen laufen unverändert weiter
* Intern: `Helper::leererFIDESatz()` als einzige Stelle für die leere Feldform; die drei
  Module, die sie von Hand nachgebaut hatten (Bestenliste, Turnierauswertung,
  Verbandsrangliste), nutzen sie jetzt. Sonst fehlt dort beim nächsten neuen Feld die Angabe
* Doku: `docs/vereinslisten-api.md` beschreibt die drei Wertungen und ihre Herkunft

## Version 1.25.0 (2026-08-10)

**Der Vorlader braucht ab jetzt deutlich mehr Plattenplatz — siehe unten.**

* Change: **Der Vorlader lädt jetzt auch die Karteikarten vor** — `/dwz/dwzliste/persons/{id}`
  und `/dwz/persons/{id}/history` für alle veröffentlichten Personen. Ein Lauf arbeitet damit
  fünf Durchgänge ab: Turnierauswertungen, Turnierergebnisse, Karteikarten, Turnierhistorien
  und zuletzt die Spielberichtsbögen
* Change: **Alle Turniere statt der letzten 30 Tage.** Die 30 Tage gelten weiterhin für den
  einmaligen Abruf der Turnierliste je Nacht (neue Turniere entstehen nun einmal in den letzten
  Wochen), begrenzen aber nicht mehr, was vorgeladen wird — vorgeladen wird der gesamte örtliche
  Bestand
* Change: **180 Sekunden je Lauf statt 120**, dafür alle **10 Minuten** zwischen 1 und 3 Uhr
  statt alle 5. Das sind 13 Läufe je Nacht mit gut sieben Minuten Ruhe dazwischen, zusammen
  39 Minuten Abrufzeit. Gemessen in der Testinstallation: **714 Abrufe in einem Lauf**
* **Gesperrte Personen werden nicht vorgeladen** (Blacklist): Ihre Karteikarte zeigt das
  Frontend ohnehin nicht — und die Daten von jemandem, der der Veröffentlichung widersprochen
  hat, haben im Zwischenspeicher nichts zu suchen. Die übrigen kommen nach DWZ absteigend dran:
  Ein vollständiger Durchgang dauert bei 95.000 Personen mehrere Nächte, und in dieser Zeit soll
  da sein, was am häufigsten nachgeschlagen wird
* Change: Die Prüfung „liegt schon vor?" schaut nur noch nach, **ob die Cache-Datei existiert**,
  statt sie zu lesen und zu entpacken — **0,014 ms statt 0,19 ms** je Eintrag, auf 200.000
  Einträge hochgerechnet 2,8 Sekunden statt 38. Der Vorlader prüft dabei einmal je Funktion, ob
  seine eigene Pfadberechnung mit der des Helper-Bundles übereinstimmt, und fällt sonst auf den
  langsamen Weg zurück; ohne diese Absicherung hielte er nach einer Änderung dort jeden Eintrag
  für fehlend und holte jede Nacht alles neu
* **Plattenplatz:** Eine Karteikarte belegt im Zwischenspeicher rund 4 KB, eine Turnierhistorie
  rund 32 KB. Bei 95.000 Personen summiert sich das auf etwa **3,4 GB**, dazu kommen die
  Turnierdaten. Wer knapp bei Speicherplatz ist, schaltet das Vorladen ab oder verkleinert das
  Zeitfenster
* Doku: `docs/vorladen.md` beschreibt den neuen Umfang, die Reihenfolge der fünf Durchgänge und
  den Platzbedarf

## Version 1.24.0 (2026-08-09)

* Add: **Frontend-Modul „Wertungsreferenten"** — gibt die im Backend gepflegten Referenten
  als Gliederung aus: DSB, darunter die Landesverbände, darunter deren Bezirke, jeweils mit
  Name, Anschrift, Telefon und E-Mail. Aufgeführt werden nur Verbände, unter denen jemand
  steht, samt ihrer übergeordneten Ebenen — sonst stünden dort 197 leere Zeilen
* Add: **Unter der Verbandsrangliste steht der zuständige Referent.** Ist für den Verband
  selbst niemand eingetragen, geht die Suche die Gliederung hinauf (Bezirk → Landesverband →
  DSB) und sagt dazu, wessen Zuständigkeit greift: „Für diesen Verband ist niemand gesondert
  eingetragen; zuständig ist der Badische Schachverband e.V."
* **Die E-Mail-Adressen sind geschützt:** Sie stehen als HTML-Entities im Quelltext
  (`StringUtil::encodeEmail`), nicht im Klartext — auch das „mailto" selbst ist verschleiert.
  Im Browser bleibt der Link normal anklickbar, ein Sammler, der nach „@" sucht, geht leer aus
* Beide Ausgaben kosten **keinen Schnittstellenabruf**: Die Daten stehen vollständig in der
  eigenen Tabelle
* Fix: Die Kennziffern der Gliederung kamen als Ganzzahlen aus `array_keys()` zurück — bei
  Vergleichen und führenden Nullen wäre das früher oder später schiefgegangen

## Version 1.23.0 (2026-08-09)

**Neue Tabelle — beim Deployment `contao:migrate` ausführen.**

* Add: **Backend-Modul „Referenten"** (`tl_wertungsportal_referenten`) für die
  Wertungsreferenten der Verbände: Nachname, Vorname, nu-ID, E-Mail, Telefon, Anschrift
  (Straße, PLZ, Ort) und eine Mehrfachauswahl der Verbände, für die der Referent zuständig ist
* Die Verbandsauswahl wird **nicht gepflegt, sondern gelesen**: Sie kommt aus dem örtlichen
  Vereinsbestand (Kennziffer endet auf `00`, also Landesverbände wie Bezirke) und zeigt
  „30000 Berliner Schachverband". Eine Umgliederung bei nu wandert damit von selbst in die
  Liste. Gelesen wird aus der Datenbank, nicht über die Schnittstelle — das Backend bleibt
  auch dann bedienbar, wenn nu nicht antwortet
* Die Übersicht nennt neben dem Namen die Zuständigkeiten (ab vier Verbänden gekürzt);
  `WertungsportalReferentenModel::findByVerband()` findet die Referenten eines Verbandes
* Fix: **Der Vorlader bekam sein Zeitbudget nicht.** `ZEITBUDGET` stand zwar auf 120 Sekunden,
  eine `max_execution_time` von 30 in der php-cli.ini deckelte den Lauf aber auf 13 Sekunden.
  Er hebt die Grenze jetzt selbst an, soweit er sie braucht; verbietet der Hoster das, greift
  weiterhin die automatische Deckelung
* Change: Der Menüpunkt **„Spieler" heißt jetzt „Personen"** — passend zum Backend-Modul und
  zum Inhalt (die Seite zeigt Personen, nicht nur aktive Spieler). Die Überschrift der Seite
  wurde mitgezogen
* Change: Veraltete Modulnamen mit dem Vorsatz „WP |" aus Hilfetexten und Kommentaren
  entfernt — die Backend-Module heißen längst schlicht „Zugangsschlüssel", „Sperren" oder
  „Personen"

## Version 1.22.0 (2026-08-09)

**Neue Tabellen — beim Deployment `contao:migrate` ausführen.**

* Add: **Bremse gegen Massenabfragen.** Drei neue Einstellungen im Bereich Wertungsportal
  begrenzen die Abrufe je Besucher (IP-Adresse) auf Höchstwerte **je Minute, Stunde und Tag**.
  Leer oder 0 schaltet die jeweilige Grenze ab; ohne Einstellungen ist die Bremse aus und es
  wird auch nichts gezählt oder gespeichert
* **Gezählt wird je Seitenaufruf, nicht je Schnittstellenabfrage.** Eine Turnierseite löst
  mehrere Abfragen aus — würde jede zählen, träfe die Bremse ausgerechnet die aufwendigen
  Seiten zuerst, und die eingestellten Zahlen wären nicht mehr abschätzbar. Der nächtliche
  Vorlade-Cronjob ist ausgenommen
* Wer eine Grenze reißt, bekommt bis zum Ende des Fensters einen Hinweis statt Daten. In
  dieser Zeit wird weder die Schnittstelle noch der Zwischenspeicher noch die örtliche
  Datenbank bemüht — die Bremse sitzt vor allem anderen
* Add: **Backend-Modul „WP | Sperren"** mit Zeitpunkt, überschrittenem Fenster, IP-Adresse,
  Browserkennung und — sofern angemeldet — **Anmeldename UND Kennung des Mitglieds**
  (`tl_member.id`). Manche Bots rufen angemeldet ab; die Kennung steht neben dem Namen, weil
  Namen doppelt vorkommen und sich ändern
* Ein Vorfall ergibt **einen** Eintrag, nicht tausend: Solange dasselbe Fenster läuft, wächst
  nur der Zähler des vorhandenen Eintrags. „Alte Einträge löschen" entfernt, was älter als
  90 Tage ist
* Die Zählung speichert **keine Zugriffshistorie**: je Adresse eine Zeile mit den Ständen der
  laufenden Fenster, mehr nicht. Ein neuer Cronjob (4 Uhr) entfernt Adressen, die seit einem
  Tag nichts mehr abgerufen haben
* Die IP-Adresse wird so gespeichert, wie Contao sie führt — ist dort die Anonymisierung
  eingeschaltet, gilt sie auch hier
* Doku: `docs/besucherbremse.md`

## Version 1.21.0 (2026-08-09)

* **Fix: Die nächtlichen CSV-Exporte enthielten gesperrte Spieler.** Wer auf der Blacklist
  steht (`tl_wertungsportal_persons.blocked`), hat der Veröffentlichung widersprochen — im
  Frontend lassen die Listen solche Zeilen weg, in den Exportdateien standen sie weiter drin.
  `Wertungsportal_Converter.php` entfernt sie jetzt, bevor irgendetwas geschrieben wird
* Gefiltert wird über Spalte 0 der spieler.csv („ID", z. B. NU4073762) — sie entspricht eins
  zu eins der Spalte `nuLigaPersonId`, unter der die Sperre geführt wird. Ein Spieler mit
  mehreren Mitgliedschaften hat mehrere Zeilen; **alle** fallen weg. Die Spielerzahlen in den
  README-Dateien der Pakete stimmen automatisch, weil der Packer die verbliebenen Zeilen zählt
* Der Filter läuft **vor** dem FIDE-Abgleich, damit gesperrte Spieler auch nicht im
  Abgleichprotokoll auftauchen
* Add: `Helper::alleGesperrten()` — liefert die gesamte Sperrliste als Nachschlagewerk. Für
  100.000 Zeilen ist das eine Abfrage statt der blockweisen Nachfragen von `getBlacklist()`
* Geprüft mit der echten Datei von nu (100.061 Zeilen): Ein Testspieler mit sieben
  Mitgliedschaften verlor alle sieben Zeilen, ein zweiter seine eine — 8 von 8, keine weitere
  Zeile angetastet

## Version 1.20.0 (2026-08-09)

* **Fix: Eine Vereinsseite mit einer Verbands-Kennziffer zeigte Unsinn.** VKZ 300 brachte die
  Mitglieder ALLER 50 Berliner Vereine, überschrieben mit dem Namen des ersten Treffers
  („BSG 1827 Eckbauer"); VKZ 100 eine leere Rangliste unter dem Namen des Badischen
  Schachverbands. Ursache: Der Parameter `vkz` der Schnittstelle ist eine **Präfixsuche** —
  nur eine fünfstellige Vereins-VKZ trifft genau einen Verein. Das Modul nahm den ersten
  Datensatz der Antwort, ohne zu prüfen, ob er überhaupt der angefragte ist
* Add: **Eine Verbands-Kennziffer zeigt jetzt die Vereine dieses Verbandes** — mit Links auf
  deren Mitgliederlisten und, sofern vorhanden, den Untergliederungen (Bezirken) darüber.
  Ein Klick auf einen Bezirk führt eine Ebene tiefer. Gemessen: VKZ 300 listet die 50
  Berliner Vereine, VKZ 100 den Badischen Schachverband samt seiner Bezirke
* Die Unterscheidung Verband/Verein steht jetzt zentral in `Helper::istVerband()`: Die VKZ ist
  gegliedert (erste Stelle Landesverband, Stelle 2–3 Bezirk, Stelle 4–5 Verein), eine
  Organisationseinheit endet deshalb auf `00`. `API::Verbandsliste()` nutzt dieselbe Methode,
  damit Aufteilung und Anzeige nicht auseinanderlaufen
* Unbekannte Kennziffern melden das sauber („Zu der Kennziffer 99000 ist kein Verband
  bekannt.") statt eine leere Seite zu zeigen

## Version 1.19.0 (2026-08-09)

* Change: **Cache-Hinweis kürzer und deutlicher.** Statt „Diese Daten stammen aus dem
  Zwischenspeicher vom 08.08.2026 13:53 Uhr und werden am 15.08.2026 13:53 Uhr erneuert."
  steht jetzt **„Stand: 08.08.2026 13:53** (Nächstes Update: 15.08.2026 13:53)"
* **Der Hinweis erscheint jetzt auch bei frisch abgerufenen Daten** — mit dem Zeitpunkt des
  Abrufs. Bisher stand er nur auf Seiten, die aus dem Zwischenspeicher kamen; damit sah seine
  Abwesenheit aus wie ein Mangel, statt zu bedeuten „diese Daten sind gerade eben geholt"
* Change: **Zeitbudget des Vorladers auf 120 Sekunden** (vorher 20). Bei begrenzter
  Skriptlaufzeit greift weiterhin die automatische Deckelung — bei 30 Sekunden Grenze bleiben
  13 Sekunden, bei 60 Sekunden 43. Voll wirkt der Wert also auf der Kommandozeile, wo keine
  Grenze gilt
* **Fix: Der Vorlader zählte Versuche statt Erfolge.** Antwortete die Schnittstelle mit einem
  Fehler (etwa HTTP 403 bei erschöpftem Token-Kontingent), meldete er trotzdem „x Turnierabrufe
  vorgeladen" — obwohl nichts im Zwischenspeicher landete, denn fehlgeschlagene Abrufe werden
  bewusst nicht abgelegt. Gezählt wird jetzt, was danach wirklich gespeichert ist
* Nach **fünf Fehlschlägen hintereinander** bricht ein Lauf ab, statt sein Budget gegen eine
  klemmende Schnittstelle zu fahren. Fehlschläge stehen in der Protokollzeile, und ein Lauf mit
  Fehlschlägen protokolliert auch dann, wenn er nichts holen konnte
* Add: **Kennzahl „Belastung der Schnittstelle"** über dem Statistik-Diagramm — Anteil aller
  Abrufe, die tatsächlich bei nu gelandet sind (api + vorlader), und wie viel davon auf das
  Vorladen entfällt. Ein Vorlade-Abruf belastet den Server des DSB genauso wie der eines
  Besuchers; die Spalten „gesamt" und „ohne API" bleiben davon unberührt und messen weiter,
  wie gut die Besucher bedient werden
* Add: Erklärung unter der Legende, was das nächtliche Vorladen ist und warum es bei der
  Belastung mitzählt, bei der Besucherquote aber nicht

## Version 1.18.0 (2026-08-07)

* Add: **Der Vorlader zählt in der Statistik jetzt als eigene Quelle.** Bisher landeten seine
  Abrufe im selben Topf wie die eines Besuchers — bei rund 2.000 Abrufen je Nacht hätte das
  die Kennzahl unbrauchbar gemacht, die den Vorlader überhaupt veranlasst hat („nur 4, 5 und
  3 Prozent aus dem Zwischenspeicher"). Der Anteil hätte nach dem Deployment schlechter
  ausgesehen als vorher, obwohl die Besucher schneller bedient werden
* Neben `api`, `cache` und `lokal` gibt es deshalb die Quelle **`vorlader`**. Die Spalten
  „gesamt" und „ohne API" zählen weiterhin **nur die Besucherabrufe**; das Vorladen steht
  abgesetzt in einer eigenen Spalte und im Diagramm als grauer Abschnitt außerhalb der blauen
  Reihe
* Umgeschaltet wird über `API::vorladen(true|false)`, gesetzt vom Cronjob in einem
  `try`/`finally` — bliebe der Schalter stehen, würden im Web-Betrieb die Abrufe des
  restlichen Seitenaufrufs falsch verbucht
* Keine Datenbankänderung nötig: `vorlader` ist genau 8 Zeichen lang und passt in die
  vorhandene Spalte. Abrufe, die VOR dieser Fassung vorgeladen wurden, stehen weiterhin als
  `api` in der Tabelle und lassen sich nur anhand des Systemprotokolls zuordnen

## Version 1.17.0 (2026-08-07)

* Change: **Der Vorlader arbeitet jetzt eine ganze Nacht durch statt einmal täglich.** Termin
  ist alle fünf Minuten zwischen 1 und 3 Uhr (`*/5 1-3 * * *`); jeder Lauf macht dort weiter,
  wo der vorige aufgehört hat, und der Lauf um 3:00 ist der letzte — die Termine bis 3:55
  bestehen zwar, arbeiten aber nicht mehr. In der nächsten Nacht beginnt alles von vorn.
  Statt rund 80 Abrufen je Tag sind so etwa 2.000 je Nacht möglich
* Add: **Die Turnierliste der letzten 30 Tage wird einmal je Nacht frisch abgerufen.** Bisher
  konnte nur vorgeladen werden, was zufällig schon im örtlichen Bestand stand — der füllt sich
  ja nur durch die Suchen der Besucher. Beim ersten Lauf mit Nachtliste kamen in der
  Testinstallation auf einen Schlag 13 Turniere hinzu, die dort fehlten
* Der Abruf kostet genau **einen** Aufruf je Nacht, ohne eigene Buchführung: Der
  Cache-Schlüssel enthält das Datum (`vorlader-JJJJ-MM-TT`), also holt ihn der erste Lauf und
  die 24 folgenden lesen ihn aus dem Zwischenspeicher. Am nächsten Tag lautet er anders
* Fortgesetzt wird **ohne gespeicherte Position** — jeder Lauf geht die Liste von vorn durch
  und überspringt, was schon da ist. Das ist ohne Buchführung immer richtig, auch wenn ein
  Lauf mittendrin abbricht oder ein Eintrag von Hand gelöscht wurde; gemessen kostet ein
  übersprungener Eintrag 0,19 ms, bei 6.000 Spielberichtsbögen also gut eine Sekunde
* **Wichtig für den Betrieb:** Der Fünf-Minuten-Takt setzt einen echten Cronjob beim Hoster
  voraus (`contao:cron`). Im Web-Betrieb löst ein Seitenaufruf den Termin aus, nicht die Uhr —
  ohne nächtlichen Verkehr bleibt es bei einem Lauf. Damit ein verspäteter Lauf trotzdem
  arbeitet, weist die Klasse nur die Termine nach dem Abschlusslauf ab (3:05 bis 3:55) und
  nicht alles außerhalb des Fensters
* Change: Die Einstellung heißt jetzt „Nächtliches Vorladen abschalten" (vorher „Tägliches")
* Doku: `docs/vorladen.md` mit Ablaufplan der Nacht und Einrichtung des Hoster-Cronjobs

## Version 1.16.1 (2026-08-07)

* **Fix: Der Verteiler der Schnittstelle las Parameter ungeschützt.** In `API::getAPI()` griff
  der Fall „Turnierliste" ohne Absicherung auf `zps`, `suche`, `von` und `bis` zu — fehlte einer
  davon, gab PHP 8 eine „Undefined array key"-Meldung aus. Es ist dieselbe Bauart, die 1.15.0
  schon an sieben Stellen bei den Einstellungen abgestellt hat; aufgefallen ist sie bei einem
  Aufruf ohne `suche`
* Im laufenden Betrieb blieb das unsichtbar, weil das Turniermodul stets alle vier Angaben
  füllt. Ein Aufruf aus einem Cronjob, einem Prüfstand oder künftigem Code tut das nicht
  zwingend — und dann steht die Meldung mitten in der Ausgabe
* Mitgenommen: **derselbe Fehler in allen übrigen Fällen des Verteilers** — `vorname` und
  `nachname` (Spielerliste), `id` (Karteikarte, Turnierhistorie), `turnier` (Turnierinfo,
  Turnierauswertung, Turnierergebnisse, Spielberichtsbogen), `zps` (Vereinsliste, Vereinsname,
  Verbandsliste) sowie `limit`, `geschlecht`, `alter_von` und `alter_bis` (Verbandsliste).
  Zusammen sind es 22 abgesicherte Zugriffe, die Auswahl der Funktion selbst eingeschlossen
* Ebenfalls abgestellt: Bei **unbekannter oder fehlender Funktion** blieb die Antwortvariable
  unbelegt, der Aufrufer bekam „Undefined variable $result" samt Folgefehlern. Jetzt kommt eine
  Fehlerantwort im Format der Schnittstelle mit HTTP-Code 400 — bewusst nicht 0, denn die 0
  steht für „keine Antwort" und löste den Notbetrieb samt irreführender Störmeldung im
  Systemlog aus
* Für vollständige Aufrufe ändert sich nichts: Die gebauten Abfrage-URLs sind Zeichen für
  Zeichen dieselben. Reine Vorsorge, kein Verhalten, das jemand nachstellen müsste
* Verifiziert mit 754 Prüfpunkten der Testreihen, davon 62 neue (`test_apiparams.php`): jeder
  Fall des Verteilers einmal vollständig (URL unverändert) und einmal mit fehlenden Angaben,
  wobei jede PHP-Meldung als Fehlschlag zählt. Gegenprobe mit demselben Test gegen den Stand
  1.16.0: dort 23 Beanstandungen, hier keine

## Version 1.16.0 (2026-08-06)

* Add: **Täglicher Cronjob, der Turnierdaten vorlädt.** Turnierauswertungen, -ergebnisse und
  Spielberichtsbögen kamen nur zu 4, 5 und 3 Prozent aus dem Zwischenspeicher — bei frischen
  Turnieren wartete also praktisch jeder erste Besucher auf die Schnittstelle. Der Lauf holt
  die Turniere der **letzten 30 Tage**, von denen noch nichts im Zwischenspeicher liegt.
  Vorhandene Einträge bleiben unangetastet, auch abgelaufene: Die sind die Notreserve, und der
  nächste Seitenaufruf frischt sie ohnehin auf
* Gearbeitet wird in **drei Durchgängen nach Wichtigkeit** — erst die Auswertungen aller
  Turniere, dann die Ergebnisse, zuletzt die Spielberichtsbögen (die sind je Spieler ein
  eigener Abruf und würden das Budget sonst für ein einziges Turnier verbrauchen). Reicht die
  Zeit nicht, haben so mehr Turniere wenigstens ihre Auswertung. Zuerst die gewerteten
  Turniere, darin die jüngsten
* **Die Laufzeitgrenze wird eingehalten:** Der Lauf endet nach 20 Sekunden und macht am
  nächsten Tag weiter. Ist die Skriptlaufzeit begrenzt (im Web-Betrieb üblich 30 Sekunden),
  fällt das Budget entsprechend kleiner aus — nach dem letzten Budgettest läuft ein begonnener
  Abruf noch bis zu seiner Wartezeit weiter. Aus demselben Grund setzt der Lauf die Wartezeit
  der Schnittstelle für sich auf 8 Sekunden herunter (eine kürzere Einstellung bleibt)
* Neue Einstellung **„Tägliches Vorladen abschalten"** im Bereich Wertungsportal. Der Lauf
  unterbleibt ohnehin, wenn der Live-Abruf aus ist, keine Zugangsdaten hinterlegt sind oder
  der Zwischenspeicher für Turnierauswertungen auf „aus" steht
* Hat ein Lauf etwas geholt, steht das im Systemlog („79 Turnierabrufe vorgeladen …"); ein
  Lauf ohne Abrufe schreibt nichts, sonst stünde dort jeden Tag eine Nullmeldung
* Doku: `docs/vorladen.md`. Beim Deployment nur Cache-Rebuild nötig (neuer Dienst), keine
  Datenbankänderung

## Version 1.15.0 (2026-08-03)

* Add: **Der Cache-Hinweis nennt jetzt auch, von wann die Daten sind** — „Diese Daten stammen
  aus dem Zwischenspeicher vom 31.07.2026 09:15 Uhr und werden am 01.08.2026 14:30 Uhr
  erneuert." Bei einer Cachezeit von einer Woche sagt „gültig bis" wenig darüber, wie alt der
  angezeigte Stand tatsächlich ist. Kamen mehrere Abfragen einer Seite aus dem
  Zwischenspeicher, gilt der **älteste** Zeitpunkt: Der Hinweis soll die Seite nicht jünger
  darstellen, als ihr ältester Bestandteil ist
* **Fix: DWZ-Umstufungen standen in der Karteikarte an der falschen Stelle.** Bei gleichem
  Datum entschied bisher die Art des Eintrags — jetzt entscheidet der **DWZ-Index**, der die
  Auswertungen durchzählt und damit die eigentliche Chronologie abbildet. Gemeldeter Fall
  NU4342718 (beides am 07.06.2026): Der 16. RLP-Open ergibt 1389-20 → 1366-21, darauf setzt
  die „Umstufung 2026" mit 1366-21 → 1634-22 auf. Die Umstufung gehört also darüber
* Damit sitzt auch **AKT** wieder richtig: Es markierte die Zeile mit 1366-21, während die
  Kopfzeile der Karteikarte 1634-22 zeigte. Die Index-Spalte lief entsprechend 21, 22, 20
  statt lückenlos abwärts
* Fix: Sieben weitere ungeschützte Zugriffe auf Wertungsportal-Einstellungen
  (`wertungsportal_seite_spieler|_turnier|_verein|_verband`, `karteisperre_gaeste`,
  `historie`) lösten in einer Installation ohne gespeicherte Einstellungen jeweils eine
  „Undefined array key"-Warnung aus
* Verifiziert mit 537 Tests, davon 11 neue zur Reihenfolge (der gemeldete Fall mit echten
  Daten, der umgekehrte Fall mit der Umstufung VOR dem Turnier, verschiedene Tage, fehlender
  Index, reine Turnierliste) und 7 zum Cache-Hinweis. Der gemeldete Fall wurde zusätzlich
  gegen die echte Schnittstelle nachgestellt: Kopfzeile 1634-22, oberste Zeile AKT mit
  1634-22, darunter 21, 20, 19

## Version 1.14.2 (2026-08-03)

* Change: **Die Zugriffe eines gelöschten Zugangsschlüssels bleiben doch erhalten** und
  erscheinen in der Auswertung als **„gelöschter Schlüssel"** — mit VKZ und Zugriffszahl, aber
  ohne Inhaber und ohne Verweis auf den Datensatz (der Klick liefe ins Leere). So bekommen die
  Nutzungszahlen der Schnittstelle durch eine Löschung keine Lücke. Damit ist das
  `ondelete_callback` aus 1.14.1 wieder entfallen
* Erkannt wird der Fall am LEFT JOIN, der für einen gelöschten Schlüssel `NULL` liefert — nicht
  am leeren Token, denn ein Token könnte theoretisch auch leer sein
* Endgültig weg sind die Zeilen mit „Alte Zugriffe löschen" nach 90 Tagen. Wer sie sofort
  loswerden will (sie enthalten IP-Adressen), löscht sie **vor** dem Schlüssel über dessen
  Zugriffsliste
* Verifiziert mit 16 Tests gegen die echte Contao-4.13-Installation samt echtem
  `DC_Table::delete()`: Zugriffe bleiben vollzählig, tragen den Vermerk, der vorhandene
  Schlüssel trägt ihn nicht, und für den gelöschten baut das Statistik-Modul keinen Verweis.
  Dazu vier Tests, die das gerenderte Template prüfen

## Version 1.14.1 (2026-08-03)

* **Fix: Beim Löschen eines Zugangsschlüssels blieben dessen Zugriffe liegen.** Nicht
  beabsichtigt, sondern eine Nebenwirkung von 1.12.1: Dort bekam die Zugriffstabelle
  `doNotDeleteRecords`, damit die Anfragen OHNE gültigen Schlüssel (pid = 0) beim Öffnen des
  Backend-Moduls nicht als verwaist weggeräumt werden. Dieselbe Angabe fragt Contao aber auch
  in `DC_Table::deleteChilds()` ab — der Schalter schaltet also beides zugleich ab, und über
  die Konfiguration lässt sich das nicht trennen
* Die Zugriffe eines gelöschten Schlüssels werden jetzt über ein `ondelete_callback` gezielt
  mit entfernt. Damit verhält sich das Modul wieder wie in Contao üblich, ohne den Schutz für
  die Anfragen ohne Schlüssel aufzugeben
* Warum löschen und nicht behalten: Die Zeilen enthalten IP-Adressen, und ihr Zweck — Zugriffe
  einem Schlüssel zuzuordnen — endet mit dem Schlüssel. Zurückgeblieben wären sie ohnehin
  unbrauchbar gewesen: im Backend unsichtbar (die Elternansicht braucht einen vorhandenen
  Schlüssel) und in der Auswertung eine Zeile ohne Inhaber
* Verifiziert mit 10 Tests gegen die echte Contao-4.13-Installation, die ein
  `DC_Table::delete()` wie im Backend ausführen: Schlüssel weg, seine Zugriffe weg, die
  Zugriffe eines zweiten Schlüssels unberührt, die abgewiesene Anfrage ohne Schlüssel weiterhin
  vorhanden und in der Auswertung sichtbar

## Version 1.14.0 (2026-08-03)

* Add: **Backend-Modul „WP | Zwischenspeicher"** — löscht die Cache-Einträge zu *einem*
  Datensatz, wahlweise zu einem **Turnier (UUID)**, einem **Spieler (nu-Nummer)** oder einem
  **Verein (VKZ)**. Bisher blieb nur das Leeren des gesamten Zwischenspeichers über die
  Systemwartung; danach ist jede Seite einmal langsam, weil alles neu geholt wird. Gedacht ist
  das Modul für den Fall, dass nu einen einzelnen Datensatz nachträglich korrigiert
* Zwei getrennte Schaltflächen: **Suchen** zeigt, was vorhanden ist — mit Speicherzeitpunkt,
  Gültigkeit (abgelaufene sind als solche gekennzeichnet) und Größe —, **Löschen** wirft es
  weg. Wer nur nachsehen will, kann dabei nichts kaputtmachen. Jede Löschung landet im
  Systemlog
* Betroffen sind je Suchart: Turnier → Kopfdaten, Auswertung, Ergebnisse und **alle**
  Spielberichtsbögen dieses Turniers; Spieler → Karteikarte, Turnierhistorie und seine
  Spielberichtsbögen; Verein → Mitgliederliste (auch die der Vereinslisten-Schnittstelle) und
  Vereinsname. Für einen Verband die dreistellige Nummer mit zwei Nullen eingeben (`40000`)
* **Nicht betroffen sind die Suchen** (Spielerliste, Turnierliste, Verbandsrangliste): Deren
  Schlüssel bestehen aus Suchbegriffen, Zeiträumen und Filtern, nicht aus der Kennung eines
  Datensatzes
* Der Dateiname eines Cache-Eintrags ist der SHA1-Wert des Schlüssels, der Schlüssel lässt
  sich daraus also nicht zurückrechnen. Wo der gesuchte Wert der ganze Schlüssel ist, wird die
  Datei unmittelbar angesteuert; nur bei den Spielberichtsbögen (Schlüssel
  `<turnier>-<spieler>`) muss das Verzeichnis durchgesehen werden — beim Turnier über den
  Präfix, beim Spieler über den Suffix
* Doc: `docs/zwischenspeicher.md`, verlinkt in der README
* Verifiziert mit 30 Tests gegen echte Cache-Dateien (Aufbau eines Zwischenspeichers wie im
  Betrieb, Suchen, Löschen, Unberührtheit der Nachbareinträge, unbegrenzte Einträge) sowie in
  der echten Contao-4.13-Installation: Modul gerendert, gesucht, gelöscht, Zwischenspeicher
  danach leer. Dabei gefunden und behoben: `Cache::getExpiration()` liefert den **Zeitpunkt**
  des Verfalls, nicht die Dauer — die Gültigkeitsspalte hätte sonst ein Datum weit in der
  Zukunft angezeigt

## Version 1.13.4 (2026-08-03)

* Change: **Das PHP-Beispielskript gibt jetzt eine Rangliste aus.** Sortiert wird absteigend
  nach DWZ, bei Gleichstand nach dem DWZ-Index (je höher, desto mehr ausgewertete Partien
  stecken darin), zuletzt nach Namen. Spieler ohne DWZ stehen am Ende
* Add: Spalte **„Pl."** ganz vorn — nur Spieler mit DWZ bekommen eine Nummer
* Add: Spalte **„Index"** — der DWZ-Index war in der Tabelle bisher gar nicht enthalten,
  obwohl die Schnittstelle ihn als `dwzIndex` mitliefert
* Verifiziert mit 12 neuen Tests: Der cURL-Teil des erzeugten Skripts wird durch einen festen
  Datensatz ersetzt, Sortierung und Ausgabe laufen unverändert. Geprüft werden Spaltenbestand
  und -reihenfolge, die Sortierung samt Gleichstand über den Index, die Platznummern und dass
  ein fehlender Index leer bleibt statt als 0 zu erscheinen

## Version 1.13.3 (2026-08-03)

* Doc: Der Fall ist aufgeklärt — auf schachbund.de war es der **Under-Attack-Modus von
  Hetzner** (`auto_prepend_file "under-attack.phar"` im HETZNER-Block der `.htaccess`).
  Die Dokumentation nennt ihn jetzt beim Namen und zeigt die richtige Abhilfe: den Pfad in
  `UNDER_ATTACK_IGNORE_URLS` eintragen, statt den Block auszukommentieren — Letzteres
  schaltet den DDoS-Schutz der gesamten Website ab. Der Weg über
  `UNDER_ATTACK_IGNORE_USER_AGENTS` ist die schlechtere Wahl: Eine Kennung läßt sich
  beliebig fälschen, und die Ausnahme gälte für die ganze Website

## Version 1.13.2 (2026-08-03)

* Doc: Der Abschnitt „Wenn statt JSON etwas anderes kommt" sagt jetzt auch, **wie man
  herausfindet, wo die Sperre sitzt**: statische Dateien gegen PHP-Adressen abrufen und
  vergleichen. Kommen alle statischen Dateien durch, wird aber jede Adresse abgewiesen, die
  durch PHP läuft — Backend und nicht vorhandene Seiten eingeschlossen —, dann steht die
  Sperre nicht im Webserver, sondern vor der Anwendung (häufig `auto_prepend_file` des
  Hosters). Mit dabei: der Einzeiler zum Nachsehen und das Erkennungsmerkmal, daß jede
  PHP-Adresse zusätzlich `?create_challenge` beantwortet

## Version 1.13.1 (2026-08-03)

* Change: **Das Beispielskript sagt jetzt, wenn gar nicht die Schnittstelle geantwortet hat.**
  Bisher gab es in diesem Fall nur „Fehler 401: unbekannt" — der Aufrufer stand damit im
  Dunkeln. Kommt kein JSON zurück, nennt das Skript den HTTP-Status, erklärt den häufigsten
  Grund (eine Bot-Sperre oder ein Zugriffsschutz des Webservers fängt den Aufruf ab, bevor er
  die Schnittstelle erreicht) und gibt die ersten 400 Zeichen der Antwort aus — dort steht
  dann zum Beispiel „Bot check"
* Das Skript schickt außerdem eine erkennbare Kennung mit (`Vereinsliste/1.0 (VKZ 30052)`),
  folgt Weiterleitungen und gibt bei einem Verbindungsfehler den cURL-Text aus statt nur
  „nicht erreichbar"
* Doc: Neuer Abschnitt „Wenn statt JSON etwas anderes kommt" in `docs/vereinslisten-api.md`.
  Wichtigstes Erkennungsmerkmal: **Steht im Backend unter WP | Zugangsschlüssel → Zugriffe
  nichts zu den Fehlversuchen, ist die Anfrage nie bei Contao angekommen** — dann liegt es am
  Webserver davor, und der Pfad `/wertungsportal-api/` muss dort ausgenommen werden

## Version 1.13.0 (2026-08-03)

**Beim Aktualisieren:** Die Schlüssel-E-Mail geht ab jetzt als HTML-Post mit Textteil hinaus.
Wer das nicht möchte, wählt in den Einstellungen bei „Vorlage der Schlüssel-E-Mail" die leere
Option — dann bleibt es beim reinen Text. **Bitte außerdem die neue Einstellung „Erlaubte
Abrufe je Tag" ansehen:** Ohne Eintrag gelten 24 Abrufe je Schlüssel und Tag; eine `0` hebt
die Grenze auf.

* Add: **Absenderadresse und Absendername** für die E-Mails des Bundles (Einstellungen,
  Bereich Wertungsportal). Ohne Eintrag gilt wie bisher die Adresse des Administrators und
  der Name der Website. Die Adresse sollte zur Domain der Website passen, sonst stufen viele
  Postfächer die Nachricht als Fälschung ein
* Add: **HTML-Vorlage für die Schlüssel-E-Mail**, auswählbar in den Einstellungen. Mitgeliefert
  wird `wp_mail_token.html5`; eigene Fassungen legt man als Kopie unter `templates/` an, der
  Dateiname muss mit `wp_mail_token` beginnen. Die Nachricht geht zweiteilig hinaus — HTML aus
  der Vorlage plus Textteil als Rückfallebene. Der Textteil bleibt wichtig: Manche Postfächer
  zeigen nur Text, und zum Herauskopieren des Beispielskripts ist er die verlässlichere Fassung
* Platzhalter der Vorlage: `token`, `vkz`, `verein`, `adresse`, `aufruf`, `email`, `vorname`,
  `nachname`, `name`, `abrufe`, `abrufetext`, `beispiel`, `freigabe`, `absender`. Sie sind
  im Kopf der Vorlage und in `docs/vereinslisten-api.md` beschrieben. Alle Werte sind roh und
  gehören im HTML durch `StringUtil::specialchars()` — sie stammen aus einem Formular, das im
  offenen Internet steht
* Add: Einstellung **„Erlaubte Abrufe je Tag"**. Sie ist nicht nur Text in der E-Mail, sondern
  wird auch durchgesetzt: je Zugangsschlüssel und Tag, gezählt werden dabei nur erfolgreiche
  Abrufe — wer eine Abfuhr bekommt, soll dafür nicht auch noch sein Kontingent verlieren.
  Anders als die bestehende Stundenbremse hängt die Grenze am Schlüssel und nicht an der
  IP-Adresse; sie greift also auch bei wechselnden Adressen. Ohne Eintrag 24, `0` = unbegrenzt
* Text- und HTML-Fassung der E-Mail beziehen ihre Werte aus derselben Stelle
  (`mailwerte()`), damit sie nicht auseinanderlaufen. Der Textteil nennt jetzt zusätzlich die
  Empfängeradresse und die erlaubten Abrufe je Tag
* Verifiziert mit 450 Tests (30 neue): Tagesgrenze samt Zählweise, Tageswechsel und
  Protokollierung, Absender-Rückgriffe, die Werte in der verschickten Nachricht sowie die
  HTML-Vorlage gegen das echte Contao gerendert — alle Platzhalter kommen an, der Vereinsname
  wird maskiert, das Beispielskript steht maskiert in einem `<pre>`-Block und wird nicht
  ausgeführt. Zusätzlich in der echten Installation geprüft, dass die vier neuen Felder in
  der Palette stehen und die Vorlage in der Auswahlliste erscheint

## Version 1.12.5 (2026-08-03)

**Beim Aktualisieren:** `assets:install` (geändertes Stylesheet).

* **Fix: Das Registrierungsformular war vollständig ungestylt.** Die Ursache war schlicht: Das
  Template band weder `default.css` ein noch trug es die Klasse `dewis` am Rahmen — sämtliche
  Formularregeln des Bundles hängen aber daran. Beides ist ergänzt, damit greift dieselbe
  Gestaltung wie bei den Suchformularen
* Change: Die Felder stehen jetzt in **zwei Spalten** — links die Beschriftungen, rechts die
  Eingabefelder, beide jeweils bündig untereinander. Die linke Spalte wächst mit der längsten
  Beschriftung mit, hat aber eine Mindestbreite, damit die Felder nicht springen. Unter 620 px
  Fensterbreite klappt alles untereinander, die Beschriftung über ihr Feld
* Change: Die Hilfetexte sind als `tl_help tl_tip` ausgezeichnet und übernehmen die Werte aus
  dem Contao-Backend (0,75 rem, Zeilenhöhe 1,2, Farbe #808080). Die dortige Regel
  `height:15px; overflow:hidden` von `.tl_tip` bleibt bewusst außen vor — sie gilt im Backend
  einem einzeiligen Hinweis und würde die mehrzeiligen Texte hier abschneiden. Die eigenen
  Hilfetexte der Suchformulare (`wp-hilfe`) sehen genauso aus, damit im Bundle nicht zwei
  Stile nebeneinanderstehen
* Kleinigkeiten: Das Feld für die Vereinskennziffer läuft nicht mehr über die volle Breite
  (fünf Zeichen brauchen keine 600 px), Schaltfläche und Fehlermeldung stehen unter der
  Feldspalte statt unter den Beschriftungen, und die Beispieladresse bricht in schmalen
  Fenstern um, statt die Seite waagerecht scrollen zu lassen

## Version 1.12.4 (2026-08-03)

**Beim Aktualisieren:** `assets:install` — es kommen zwei neue Bilddateien dazu.

* Add: **Das Bundle bringt jetzt eigene Platzhalterbilder mit** (`standard-verein.svg` und
  `standard-spieler.svg`). Ist in den Einstellungen kein Standardlogo bzw. Standardbild
  ausgewählt, zeigt die Vereinsseite bzw. die Karteikarte diese SVG-Dateien statt gar
  nichts. Damit sieht eine frische Installation auf Anhieb vernünftig aus — bisher musste
  man erst eine Datei in die Dateiverwaltung hochladen und in den Einstellungen auswählen
* Die Dateien liegen im Bundle und damit außerhalb der Dateiverwaltung. Sie laufen deshalb
  bewusst an der Bilderzeugung vorbei und werden im Template unmittelbar als `<img>`
  eingebunden. Die Adresse wird absolut gebildet (`Environment::get('path')`): Die
  Vereinsseite wird unter `/vereine/30066.html` ausgeliefert, ein relativer Pfad landete
  dort im Unterverzeichnis. Dass die Contao-Layouts ein `<base>` mitgeben, ist kein
  Verlass — es lässt sich abschalten
* **Fix: „Undefined array key wertungsportal_clubDefaultImage"** auf der Vereinsseite und
  dieselbe Warnung für `wertungsportal_playerDefaultImage` auf der Karteikarte, solange die
  Einstellung nie gespeichert wurde
* Fix: Die Bildgrößen-Einstellungen wurden mit `unserialize()` ohne Prüfung gelesen. Ohne
  gespeicherten Wert ergab das eine weitere Warnung und ein `false`, mit dem der
  Bild-Erzeuger nichts anfangen kann. Neue `Helper::bildgroesse()` liefert entweder eine
  gültige Größenangabe oder `null`
* Verifiziert mit 420 Tests (15 neue) und in der echten Contao-4.13-Installation: Vereins-
  und Karteikartenseite ohne Warnung, Platzhalter mit absoluter Adresse im Quelltext, beide
  SVG-Dateien werden mit HTTP 200 als `image/svg+xml` ausgeliefert

## Version 1.12.3 (2026-08-03)

* **Fix: Die Vereinsseite brach mit einem SQL-Fehler ab, wenn das alte DeWIS-Bundle nicht
  installiert ist** („Base table or view not found: tl_dwz_ver doesn't exist"). Das Modul las
  Logo, Homepage, Info und Alternativname zuerst aus `tl_wertungsportal_clubs` und fiel dann
  auf die Alttabelle zurück — und zwar bedingungslos, also auch dort, wo es sie gar nicht
  gibt. Dieselbe Falle steckte in der Karteikarte (`tl_dwz_spi` für das Spielerbild)
* Die Rückgriffe auf `tl_dwz_ver` und `tl_dwz_spi` sind aus dem Frontend **entfernt**. Das
  Wertungsportal hat DeWIS abgelöst und setzt dessen Tabellen nicht mehr voraus; die Daten
  stehen in den eigenen Tabellen, und wo sie fehlen, greift das Standardbild. Bestandsdaten
  holt man weiterhin einmalig über „Altdaten übernehmen" (WP | Vereine) und „Bilder
  übernehmen" (WP | Personen) herüber. **Wer diese beiden Übernahmen noch nicht ausgeführt
  hat, sollte das vor dem Update tun** — sonst verschwinden Vereinslogos und Spielerbilder,
  die bisher nur in den DeWIS-Tabellen lagen
* Die beiden Übernahmen selbst melden jetzt sauber „Die Tabelle … ist in dieser Installation
  nicht vorhanden", statt mit einem SQL-Fehler abzubrechen
* Entfernt: `Helper::Karteizuweisung()` — las ebenfalls `tl_dwz_spi` und wurde von nirgendwo
  aufgerufen
* Change: Kann der Zugangsschlüssel nicht per E-Mail zugestellt werden, sagt das Formular
  jetzt, dass der Schlüssel **angelegt wurde** und eine erneute Anforderung nichts ändert.
  Bisher stand dort nur „konnte nicht verschickt werden … später noch einmal versuchen" —
  das las sich, als sei gar nichts passiert, während im Backend sehr wohl ein Datensatz lag
* Verifiziert mit 405 Tests sowie in der echten Contao-4.13-Installation gegen die
  Live-Schnittstelle: Vereinsseite mit 112 Spielern, Karteikarte samt DWZ-Diagramm,
  Verbands- und Turnierseite — alle ohne DeWIS-Tabellen im System

## Version 1.12.2 (2026-08-03)

* Add: **Scheitert die Verbindung zur Schnittstelle, steht der Grund jetzt im Systemprotokoll**
  (System → Systemlog). Im Frontend erscheint weiterhin nur „Der Abruf von Live-Daten ist
  z.Z. nicht möglich" — richtig für Besucher, für den Betreiber aber wertlos: Ob die
  Schnittstelle streikt, die eingestellte Wartezeit zu knapp ist oder dem Server schlicht die
  Wurzelzertifikate fehlen, macht einen erheblichen Unterschied. Protokolliert wird der
  cURL-Fehlertext, und zwar höchstens einmal je Seitenaufruf — eine Seite setzt mehrere
  Abfragen ab, bei einer Störung scheitern sie alle, und das Protokoll soll den Grund nennen
  statt zuzulaufen
* Anlass war ein Fall aus der Praxis: Zugangsdaten korrekt eingetragen, Live-Abruf
  eingeschaltet, trotzdem kamen keine Daten. Ursache war ein PHP ohne konfigurierte
  Wurzelzertifikate (`curl.cainfo`), das jede HTTPS-Verbindung mit „self-signed certificate in
  certificate chain" abwies. Das Bundle verhielt sich korrekt — es war nur nicht erkennbar,
  woran es lag
* Verifiziert mit 403 Tests (drei neue: der cURL-Text landet im Protokoll, genau eine Zeile
  je Seitenaufruf, weitere Fehlschläge schreiben nicht noch einmal)

## Version 1.12.1 (2026-08-03)

Beim Einrichten des Bundles in einer frischen Contao-4.13-Installation gefunden.

* **Fix: Eine noch nicht eingerichtete Installation lieferte HTTP 500.** Sobald die
  Zugangsdaten der Schnittstelle in den Einstellungen fehlten, bekamen die getypten
  Eigenschaften des OAuth2-Clients `null` und PHP brach mit einem TypeError ab
  (`Cannot assign null to property … $apiBaseUrl of type string`). Betroffen war jede Seite,
  die ein Modul einbindet, das beim Aufbau Daten braucht — Verbands- und Turnierseite fielen
  sofort aus, noch bevor jemand etwas eingegeben hatte. Die Werte werden jetzt ausdrücklich
  in Zeichenketten gewandelt
* Zusätzlich prüft `autoQuery()` vor jedem Abruf, ob Basisadresse, Kennung, Geheimnis und
  Token-Adresse überhaupt gepflegt sind. Fehlt eine davon, wird gar nicht erst verbunden,
  sondern derselbe Weg wie bei abgeschalteter Schnittstelle genommen: örtlicher Bestand plus
  Hinweis. Eine frisch installierte Erweiterung verhält sich damit wie eine mit gestörter
  Schnittstelle statt wie eine kaputte
* Fix: 25 Abfragen der Einstellung `wertungsportal_debuglog` im OAuth2-Client lösten in einer
  Installation ohne gespeicherte Einstellungen jeweils eine „Undefined array key"-Warnung aus
* **Fix: Contao löschte die Aufzeichnung abgewiesener Anfragen.** Anfragen ohne gültigen
  Zugangsschlüssel werden mit `pid = 0` festgehalten; `DC_Table::reviseTable()` hält solche
  Zeilen für verwaiste Kinddatensätze und räumt sie beim Öffnen des Backend-Moduls weg — also
  ausgerechnet die Zeilen, wegen denen die Aufzeichnung existiert. Die Auswertung „Abgewiesene
  Anfragen je IP-Adresse" wäre damit nach jedem Blick ins Backend leer gewesen. Behoben mit
  `doNotDeleteRecords` in der Konfiguration der Zugriffstabelle
* Verifiziert mit 393 Tests, davon 4 neue gegen die echte Contao-4.13-Installation: Sie legen
  Zeilen ohne Schlüssel an, rufen `reviseTable()` über Reflexion genauso auf wie das
  Backend und weisen nach, dass die Zeilen stehen bleiben — samt Gegenprobe, dass Contao sie
  ohne den Schalter für verwaist hielte. Dazu sieben Tests für den nicht eingerichteten Fall
  (keine Verbindung, Hinweis statt Fehler, Client ohne Absturz erzeugbar, ein leeres Geheimnis
  genügt nicht). Die älteren Prüfstände setzen jetzt Zugangsdaten, weil sie sonst im neuen
  Notbetrieb landen statt im gemessenen Fall

## Version 1.12.0 (2026-08-03)

**Beim Aktualisieren:** `contao:migrate` (zwei neue Tabellen), `assets:install`
(geänderte backend.css) und ein Neuaufbau des Produktions-Caches — es kommt eine neue
Route hinzu, die sonst nicht bekannt wird.

* Add: **Vereinslisten-Schnittstelle.** Unter `/wertungsportal-api/vereinsliste?token=…&vkz=…`
  liefert die Website die Mitgliederliste eines Vereins als JSON. Gedacht ist sie für
  Vereinswebsites, die ihre Spielerliste selbst ausgeben wollen. Gegenüber dem unmittelbaren
  Zugriff auf nu hat sie zwei Vorteile: Die FIDE-Daten (Elo, Titel, Nation) sind hier
  aktuell, weil sie beim Abruf aus der eigenen Elo-Tabelle ergänzt werden, und die Antworten
  laufen über denselben Zwischenspeicher wie das Frontend — die nu-Schnittstelle wird also
  nicht bei jedem Aufruf belastet. Vollständige Beschreibung in `docs/vereinslisten-api.md`
* Ausgegeben werden je Spieler nur die Angaben zur Person; der Ballast der nu-Antwort
  entfällt. Der Mitgliedsstatus (A/P) und die Mitgliedsnummer stammen ausschließlich aus der
  Mitgliedschaft **im angefragten Verein** — welchen anderen Vereinen jemand angehört, geht
  den Abrufer nichts an. Gesperrte Personen (Blacklist) fehlen wie im Frontend; sortiert wird
  umlautsicher nach derselben Regel wie die Aliasfelder
* Add: **Frontend-Modul „Schnittstellen-Registrierung"**. Formular mit Vereinskennziffer,
  Vor- und Nachname sowie E-Mail-Adresse; der Schlüssel geht sofort an diese Adresse — mit
  einem vollständigen PHP-Beispielskript, in dem Schlüssel, Vereinskennziffer und Adresse
  bereits eingesetzt sind. Die Vereinskennziffer wird gegen den örtlichen Vereinsbestand
  geprüft, sonst bekäme der Antragsteller einen Schlüssel, der ihm dauerhaft nur Fehler
  liefert. Eine zweite Anforderung derselben Person für denselben Verein verschickt den
  vorhandenen Schlüssel erneut, statt einen weiteren anzulegen
* Add: **Backend-Modul „WP | Zugangsschlüssel"** mit der Schlüsseltabelle und den Zugriffen
  als Kindtabelle (ein Datensatz je Anfrage mit Zeitpunkt, Quelle, Trefferzahl, Dauer und
  IP-Adresse). Schlüssel lassen sich am Datensatz sperren (mit Begründung) oder über das
  Auge-Symbol unveröffentlichen; gesperrte Schlüssel stehen in der Liste durchgestrichen.
  Die globale Operation „Alte Zugriffe löschen" entfernt alles, was älter als 90 Tage ist
* Add: Das Statistik-Modul zeigt für den gewählten Zeitraum zusätzlich die Zugriffe je
  Schlüssel und Verein (Anfragen insgesamt und davon erfolgreich) sowie die abgewiesenen
  Anfragen je IP-Adresse samt Grund — daraus lässt sich die Sperrliste befüllen
* Add: Zwei Einstellungen im Bereich Wertungsportal. **Gesperrte IP-Adressen** (eine je
  Zeile, `#` leitet einen Kommentar ein) weist Anfragen von dort ab. **Neue Schlüssel erst
  nach Freigabe** legt angeforderte Schlüssel unveröffentlicht an; sie liefern erst nach
  Freischaltung Daten, und die Bestätigungsmail sagt das auch. Ohne diesen Haken bekommt
  jeder, der eine Vereinskennziffer kennt, sofort Zugriff auf die Mitgliederliste dieses
  Vereins — das ist so gewollt, sollte aber eine bewusste Entscheidung sein
* Bremsen gegen Missbrauch: 120 Anfragen je Stunde und IP-Adresse an die Schnittstelle,
  fünf Schlüsselanforderungen am Tag je E-Mail-Adresse und je IP, dazu ein für Besucher
  unsichtbares Feld im Formular (Honigtopf). Die Prüfung der IP-Sperre und die Bremse stehen
  bewusst **vor** der Parameterprüfung — sonst ließe sich beides mit fehlerhaften Aufrufen
  umgehen. Abgewiesene Anfragen werden mitgeschrieben, auch die ohne gültigen Schlüssel:
  sonst bliebe systematisches Raten unsichtbar
* **Datenschutz:** Die Zugriffstabelle speichert IP-Adressen (Aufbewahrung 90 Tage), der
  Schlüssel merkt sich die Adresse, von der er angefordert wurde. Beides dient allein der
  Missbrauchserkennung und gehört in die Datenschutzerklärung
* Geprüft: Punkt 1 der Aufgabenliste erforderte keine Änderung — die FIDE-Anreicherung läuft
  in `API::autoQueryIntern()` bereits vor `$cache->store()`, im Zwischenspeicher liegen also
  angereicherte Antworten
* Verifiziert mit 147 Tests. 105 davon gegen echtes MySQL (Zugangsprüfung mit allen fünf
  Abweisungsgründen, Sperre von Schlüssel und IP, Bremse mit 120 Vorbelegungen, Aufbereitung
  der Spielerliste einschließlich Feldbestand, Statusumsetzung und Sortierung, Protokoll und
  Zähler, Schlüsselverwaltung, Auswertung, Registrierungsformular mit Honigtopf,
  Wiederanforderung, Freigabepflicht und gescheitertem Versand); 42 gegen die echte
  Contao-4.13-Installation (Routenladung, Controller-Antwort, DCA-Struktur, Sprachdateien,
  Templates). Dabei gefunden: Das ContaoManager-Plugin hatte `LoaderInterface` statt
  `LoaderResolverInterface` in der Signatur — PHP hätte die Klasse gar nicht erst geladen,
  und weil das Plugin bei jedem Aufruf geladen wird, hätte das die ganze Seite lahmgelegt.
  Ebenfalls gefunden: Dem Feld `published` der Schlüsseltabelle fehlte `toggle => true`,
  ohne das DC_Table den Schalter in der Liste abweist

## Version 1.11.3 (2026-08-03)

**Wichtig beim Aktualisieren:** Das Standardbild für Spieler und das für Vereine müssen in
den Einstellungen einmal neu ausgewählt und gespeichert werden. Die bisher gespeicherten
Werte sind beschädigt und werden durch das Update nicht repariert.

* Fix: Die beiden Standardbilder (Einstellungen, Bereich Wertungsportal) blieben in der
  Karteikarte und auf der Vereinsseite wirkungslos. Der Dateibaum liefert die Kennung der
  Datei als 16 Byte langen Binärwert; die Einstellungen landen aber in
  `system/config/localconfig.php`, also in einer PHP-Datei mit einfach gequoteten
  Zeichenketten. Nullbytes und Backslashes überleben das nicht — aus 16 Byte wurden beim
  Zurücklesen 19, und `FilesModel::findByUuid()` fand die Datei nie. Ein `save_callback`
  legt die Kennung jetzt in der lesbaren Schreibweise ab, die dieselbe Methode ebenso
  versteht. Der Fehler fiel nicht auf, weil im Backend weiterhin ein Bild ausgewählt aussah.

## Version 1.11.2 (2026-08-02)

* Change: Die beiden Auswahllisten der Bildgrößen in den Einstellungen (Spieler- und
  Vereinsbild) holen den Dienst jetzt unter seinem aktuellen Namen `contao.image.sizes`.
  Der bisher benutzte Name `contao.image.image_sizes` ist unter Contao 4.13 nur ein
  veralteter Alias auf denselben Dienst und in Contao 5 entfernt — dort bräche die
  Einstellungsseite mit „You have requested a non-existent service“ ab.

## Version 1.11.1 (2026-08-02)

* **Fix: Das Bundle ließ sich neben dem Helper-Bundle 2.0.0 nicht mehr installieren — mit der Folge, dass Composer stillschweigend auf Version 1.0.9 zurückfiel.** Die Anforderung lautete `^1.8.10` und schließt damit alles ab 2.0 aus. Weil 1.0.9 die letzte Fassung ist, die das Helper-Bundle noch als `*` fordert, war sie nach dem Erscheinen der 2.0.0 plötzlich die einzige installierbare — ein Update wurde so zum Downgrade über 30 Versionen hinweg, ohne Fehlermeldung
* Erkennbar war das an `contao:migrate`: Es schlug vor, die Tabelle tl_wertungsportal_stats sowie die Felder clubNameAlias, firstnameAlias, lastnameAlias und labelAlias zu löschen — genau der Schemastand, der in 1.3.0 und 1.6.0 dazugekommen war. Im Backend fehlte entsprechend das Modul „Statistik". **Wer diese Vorschläge ausgeführt hat, verliert die gesamte Abrufhistorie und muss die Aliase anschließend über contao:migrate neu erzeugen lassen**
* Die Anforderung lautet jetzt `^1.8.10 || ^2.0`. Aus dem Helper-Bundle nutzt das Wertungsportal ausschließlich die Cache-Klasse; deren Methoden sind in 2.0.0 unverändert vorhanden (isCached und retrieve mit dem Schalter für abgelaufene Einträge, store, getExpiration, getStoreTime). Der Cache-Pfad wird dort über kernel.project_dir statt über DOCUMENT_ROOT ermittelt und zeigt auf dasselbe Verzeichnis
* Lehre für die übrigen Bundles: Eine Anforderung wie `^1.8.10` verhindert nicht, dass installiert wird — sie sorgt dafür, dass eine ALTE Version installiert wird, sobald die Abhängigkeit einen Hauptversionssprung macht. Sichtbar wird das nur an dem, was danach fehlt

## Version 1.11.0 (2026-08-02)

* **Add: „Gibt es nicht"-Antworten (HTTP 404) werden 10 Minuten gemerkt.** Bisher holte JEDER Besucher dieselbe Fehlanzeige einzeln bei der Schnittstelle ab — im Zugriffs-Log vom 30.07.2026 fragten sechs verschiedene Besucher binnen drei Minuten dasselbe Turnier ohne Auswertung ab (85 solcher Abrufe an dem Tag). Bewusst kurz, denn eine Auswertung kann jederzeit nachgereicht werden; nach Ablauf der Frist wird sofort wieder nachgefragt
* Nur 404 wird gemerkt: Ein 401/403 ist ein Zugangsproblem und ein 5xx eine Störung — beides darf sich nicht festsetzen. Die gemerkte Fehlanzeige taugt außerdem NICHT als Notreserve: Fällt die Schnittstelle später aus, wird sie übersprungen und stattdessen im örtlichen Bestand gesucht, denn eine Fehlanzeige als „zwischengespeicherte Daten" auszugeben wäre irreführend. Über der Ausgabe erscheint deshalb auch kein Cache-Hinweis, sondern nur die Meldung der Schnittstelle
* **Change: Die Trefferliste der Spielersuche sortiert jetzt nach derselben Regel wie die Aliasfelder der Datenbank** (ä → ae, ö → oe, ü → ue, ß → ss). Vorher folgte sie der anderen deutschen Sortiernorm (ä wie a), sodass die angezeigte Reihenfolge von der Reihenfolge abweichen konnte, in der die örtliche Suche ihre Treffer liefert (ORDER BY lastnameAlias, firstnameAlias). Beide stimmen jetzt überein. Das Aliasfeld selbst lässt sich dafür nicht verwenden: Es gibt es nur in den örtlichen Spiegeltabellen, die Treffer der Schnittstelle bringen keines mit, und beide stehen in derselben Liste
* Verifiziert mit 22 Tests: Merken und Ablauf der Fehlanzeige, keine Anfrage solange sie gilt, nachgereichte Auswertung kommt an, 500 und 403 werden weiterhin bei jedem Aufruf versucht, abgelaufene Fehlanzeige wird nicht als Notreserve wiederbelebt, und der Sortierschlüssel erzeugt für zwölf Beispielnamen dieselbe Reihenfolge wie eine Sortierung über die Aliasfelder

## Version 1.10.0 (2026-07-30)

* **Fix: Die Spielersuche durchsucht jetzt IMMER auch den örtlichen Datenbestand**, nicht mehr nur dann, wenn die Schnittstelle gar nichts liefert. Der gemeldete Fall zeigt, warum: Eine Suche nach „Eschen" fand dort „Eschen, Alexander", aber nicht „Eschenauer, Frank" — und „Esch" fand wiederum drei ganz andere Spieler, ohne die beiden. Sobald die Schnittstelle irgendetwas zurückgab, unterblieb die örtliche Suche und die Trefferliste blieb unvollständig. Beide Ergebnisse werden nun zusammengeführt
* Add: Neue Spalte **„Quelle"** hinter „Verein" mit dem Wert „API" oder „Lokal". Bei Dubletten gewinnt der Datensatz der Schnittstelle — er ist der aktuellere; erkannt werden sie über die nuLigaPersonId. Datensätze ohne diese Nummer werden nicht zusammengelegt, sonst fielen sie alle auf einen zusammen
* Add: **Die Trefferliste der Spielersuche lässt sich über die Spaltenköpfe sortieren**, wie die übrigen Listen (Kalenderwoche, DWZ, Elo und FIDE-Titel mit den passenden Sortierregeln)
* Der Hinweis über der Liste erklärt jetzt den Regelfall statt eines Ausnahmefalls: Er erscheint, sobald örtliche Treffer dabei sind, und weist darauf hin, dass deren DWZ und letzte Auswertung dem zuletzt übernommenen Stand entsprechen
* Fix (Nebenbefund): Die Trefferliste sortierte Namen mit Umlauten ans Ende, wenn auf dem Server das Locale de_DE.UTF-8 fehlt. `setlocale` fällt in dem Fall stillschweigend auf „C" zurück, und `strcoll` vergleicht dann Bytes — „Ärmel" landete hinter „Zander". Sortiert wird jetzt über einen eigenen Schlüssel nach deutscher Namensregel (Ä wie A, Ö wie O, Ü wie U, ß wie ss), unabhängig von der Ausstattung des Servers
* Zum Aufwand: Die örtliche Suche kostet eine indizierte Abfrage über die Aliasfelder plus das Nachladen der Mitgliedschaften — gemessen 8,5 ms bei 300 Treffern. Sie läuft jetzt bei jeder Namenssuche mit
* Verifiziert mit 16 Tests: Quellenkennzeichnung, Zusammenführung samt Dubletten (Schnittstelle gewinnt, mit ihren Werten), Datensätze ohne nu-Nummer, Sortierung mit Umlauten, leere Fälle sowie der gemeldete Fall selbst — die örtliche Suche nach „Eschen" und nach „Esch" findet beide Spieler
* ACHTUNG: assets:install (geänderte CSS)

## Version 1.9.0 (2026-07-30)

* **Add: Cachezeit der Turnierdaten nach Alter des Turniers gestaffelt.** Daten, die sich auf genau EIN Turnier beziehen, ändern sich nach der Erstauswertung im Wesentlichen nur im ersten Jahr. Es gibt deshalb zwei Einstellungen: „Cachezeit Turnierdaten (bis zu 1 Jahr alt)" — die bisherige, nur umbenannt — und neu „Cachezeit Turnierdaten (über 1 Jahr alt)", die bis „Unbegrenzt" reichen kann. Ohne eigene Auswahl gilt für alte Turniere dieselbe Zeit wie für junge, das bisherige Verhalten bleibt also unverändert
* Die Entscheidung fällt beim SPEICHERN, nicht beim Lesen: Das Turnierende geht erst aus der Antwort hervor. Turnier-Kopfdaten und Spielberichtsbogen führen es flach unter body, die DWZ-Auswertung im tournament-Knoten; die Ergebnisliste enthält nur Partien — dort kommt das Datum aus dem örtlichen Turnierbestand, den der Abgleich kurz zuvor gefüllt hat. Ist das Turnierende nirgends zu ermitteln, bleibt es bei der normalen Cachezeit
* Change: **Turnier-Kopfdaten (Turnierinfo) zählen jetzt zu den Turnierdaten** statt zur Turniersuche. Es sind die Kopfdaten eines einzelnen Turniers und damit genauso stabil wie Auswertung, Ergebnisse und Spielberichtsbogen. Wer für beide Gruppen unterschiedliche Zeiten eingestellt hat, sollte die Einstellungen einmal durchsehen
* **Add: Längere Cachezeiten überall wählbar** — 2, 3, 4 und 6 Monate, 1 Jahr sowie „Unbegrenzt". Für „Unbegrenzt" war ein eigener Wert nötig: Die 0 bedeutet in diesen Einstellungen seit jeher „gar nicht cachen" und stand deshalb nicht zur Verfügung. Ein unbegrenzter Eintrag läuft nie ab, der Hinweis über der Ausgabe nennt dann folgerichtig keinen Erneuerungszeitpunkt
* ACHTUNG bei „Unbegrenzt": Sollte nu ein altes Turnier doch noch einmal nachberechnen, bleibt der gespeicherte Stand stehen, bis der Cache über die Systemwartung geleert wird. Der Hilfetext in den Einstellungen weist darauf hin
* **Add: Die Karteikarte nennt das Datum einer DWZ-Umstufung.** Der Name führt oft nur das Jahr („Umstufung 2026"), das Stichdatum steht im referenceDate — es erscheint jetzt in Klammern dahinter (TT.MM.JJJJ). Fehlt das Datum, bleibt der Name für sich stehen, es entsteht keine leere Klammer
* Verifiziert mit 26 Tests gegen echte Cache-Dateien: alle neuen Stufen, „Unbegrenzt" als eigener Wert und seine Abgrenzung zu „kein Cache", die Staffelung für alle vier Turnierfunktionen samt Grenzfall (11 Monate gilt als jung, 13 als alt), das Nachschlagen des Turnierendes im örtlichen Bestand, der Sonderfall „junge Turniere nicht cachen, alte schon", sowie ein unbegrenzter Eintrag, der nach 400 Tagen weiterhin ausgeliefert wird

## Version 1.8.1 (2026-07-30)

* **Fix: HTTP 500 auf den Turnierergebnissen (Kreuztabelle), sobald der Notbetrieb griff.** Die örtliche Partienabfrage aus 1.8.0 las die Felder whitePlayerName und blackPlayerName mit — die sind aber **keine Datenbankspalten**, sondern reine Anzeigefelder des DCA (input_field_callback, der den Namen zur Laufzeit aus der Auswertungstabelle holt). Bei der Messung auf schachbund.de am 30.07.2026 fiel das auf: Die Schnittstelle antwortete für ein Turnier nicht (der bekannte CANCEL-Fehler von nu), der Notbetrieb sprang ein und lief in „Unknown column 'whitePlayerName'". Die Spalten stehen nicht mehr im SELECT; fehlt ein Spieler in der Auswertungstabelle, bleibt ein Datensatz mit UUID und leeren Namen
* **Fix (die eigentliche Lehre): Der Notbetrieb kann keinen Fehler mehr durchlassen.** Lokal::abfrage() fängt jetzt jeden Fehler der örtlichen Abfrage ab und behandelt ihn wie „örtlich nichts gefunden" — die Ausgabe zeigt dann die Meldung, dass keine Live-Daten verfügbar sind. Der Notbetrieb springt ein, wenn die Schnittstelle schon versagt hat; er darf die Lage nicht verschlimmern. Vorher wurde aus einer sauber behandelten Fehlermeldung ein HTTP 500. Dieselbe Absicherung hatte die Statistikzählung von Anfang an — bei der örtlichen Abfrage fehlte sie
* Verifiziert mit 51 Tests (zwei neue): Ein Prüfer vergleicht die DCA-Felder ohne sql-Definition gegen den Code von Lokal.php und schlägt an, sobald ein Anzeigefeld als Spalte gelesen wird; ein zweiter benennt die Partientabelle um und erwartet die Meldung statt eines Absturzes. Das Testschema führte dieselben Phantomspalten wie der Code und konnte den Fehler deshalb nicht finden — es entspricht jetzt der echten Tabelle

## Version 1.8.0 (2026-07-29)

* **Add: Örtlicher Datenbestand als dritte Auslieferungsstufe.** Steht die Schnittstelle nicht zur Verfügung (abgeschaltet oder ohne Antwort) und liegt auch im Zwischenspeicher nichts vor, werden die eigenen Tabellen abgefragt. Umgesetzt für ALLE zwölf Funktionen: Spielersuche, Karteikarte, Turnierhistorie samt DWZ-Umstufungen, Vereins- und Verbandsliste, Vereinsname, Verbändeliste, Turniersuche, Turnier-Kopfdaten, DWZ-Auswertung, Turnierergebnisse und Spielberichtsbogen. Jede Antwort wird in der Form der Schnittstelle gebaut, die Aufbereitung im Frontend bleibt dadurch unverändert
* Bemerkenswert dabei: Die Partien liegen örtlich redundanzfrei (nur mit den Spieler-UUIDs des Turniers), die Spielerdaten in der Auswertungstabelle. Für Turnierergebnisse und Spielberichtsbogen werden beide wieder zusammengeführt; fehlt ein Spieler in der Auswertung, bleibt wenigstens der in der Partie gespeicherte Name stehen, und eine Partie ohne Gegner (kampflos) bleibt eine Partie ohne Gegner
* **Add: Hinweis mit Stand der Daten.** „Der Abruf von Live-Daten ist z.Z. nicht möglich. Angezeigt werden Daten aus dem örtlichen Datenbestand (letzte Aktualisierung am TT.MM.JJJJ HH:MM Uhr)." Kommen auf einer Seite beide Rückfallebenen vor, nennt der Hinweis sie in einem Satz
* **Add: Örtliche Abfragen in der Statistik** als dritte Quelle neben API und Cache — eigene Spalte in der Übersicht, eigene Farbe im gestapelten Diagramm, eigener Legendeneintrag. Die frühere Spalte „Cache-Anteil" heißt jetzt „ohne API" und zählt Cache und örtlichen Bestand zusammen
* **Add: Zugriffs-Log** (System → Einstellungen → Wertungsportal, „Zugriffs-Log"). Schreibt je Abfrage eine Zeile nach `var/logs`: Zeitpunkt, Quelle, Funktion, Endpunkt, Cacheschlüssel, Gesamtdauer in ms, Dauer des reinen Schnittstellenaufrufs, HTTP-Code, Trefferzahl, IP-Adresse, Browser, Seite, Herkunft und ob ein Mitglied angemeldet ist. Semikolon-getrennt mit Kopfzeile, also sowohl lesbar als auch direkt in einer Tabellenkalkulation zu öffnen. **Eine Datei je Tag** — eine einzige, endlos wachsende Datei wäre auf einer besuchten Website unbrauchbar. **DATENSCHUTZ:** Die IP-Adresse ist ein personenbezogenes Datum; dauerhafter Betrieb gehört in die Datenschutzerklärung, und die Dateien sollten regelmäßig gelöscht werden. Der Name eines angemeldeten Mitglieds wird bewusst NICHT protokolliert
* **Fix (Laufzeit): Die Verbandsrangliste aus dem örtlichen Bestand brauchte 410 ms für einen Landesverband und 972 ms für die DSB-Topliste.** Zwei Ursachen: Der Verbund über die Mitgliedschaften mit DISTINCT zwang MySQL in eine Zwischentabelle, und der zweite Sortierschlüssel (Wertungsindex) machte die Indexordnung unbrauchbar, sodass 95.000 Zeilen nachsortiert wurden. Jetzt prüft die Abfrage die Mitgliedschaft per EXISTS und sortiert nur nach DWZ — bei gleicher DWZ entscheidet die Nachsortierung in PHP, was bei wenigen hundert Zeilen nichts kostet. Dazu ein neuer Index (published, rating). **Gemessen an 95.000 Personen: 12,8 ms statt 410 ms (Landesverband mit 8.000 Mitgliedern) und 72 ms statt 972 ms (ganzer DSB).** Der Wertungsindex kann NICHT in den Index aufgenommen werden — `index` ist ein reserviertes MySQL-Wort
* **ACHTUNG contao:migrate nötig** (neuer Index auf tl_wertungsportal_persons). Ohne ihn läuft die Rangliste im Notbetrieb in die alten Laufzeiten
* **Zur Frage, ob die örtlichen Abfragen zusätzlich gecacht werden sollten (Vorschlag Präfix „lokal_"): nein, das lohnt nicht.** Gemessen an 95.000 Personen, 8.000 Mitgliedschaften im Landesverband: Verbändeliste 0,2 ms, Karteikarte 0,5 ms, Turnierauswertung 0,4 ms, Turnierergebnisse 0,5 ms, Vereinsliste (160 Mitglieder) 3,1 ms, Spielersuche (300 Treffer) 8,5 ms, Verbandsrangliste 12,8 ms, DSB-Topliste 72 ms — je Abfrage zwei bis drei Datenbankzugriffe. Ein eigener Zwischenspeicher würde dem ohnehin veralteten Spiegel eine zweite Veralterungsschicht aufsetzen: Nach einem CSV-Import wäre der gecachte Stand falsch, während die direkte Abfrage immer den aktuellen Bestand zeigt. Das Trennen per Präfix wäre richtig gedacht, aber der Nutzen rechtfertigt die zusätzliche Fehlerquelle nicht
* Zur Reihenfolge: gültiger Zwischenspeicher → abgelaufener Zwischenspeicher (Notreserve) → örtlicher Bestand → Meldung. Der Zwischenspeicher geht vor, weil er die letzte echte Antwort der Schnittstelle enthält; der örtliche Bestand ist ein Spiegel und kann Lücken haben
* Fix: Zwei Stellen lasen die erste Zeile eines Ergebnisses über row(), ohne next() aufzurufen. Contao lädt sie zwar von selbst nach, aber auf solche Feinheiten soll sich der Code nicht verlassen
* Verifiziert mit 48 Tests gegen echtes MySQL (alle zwölf Funktionen inhaltlich, Reihenfolge der Auslieferungsstufen, Hinweistext mit Stand, Statistikzählung, Zugriffs-Log samt Semikolon im Browserkennzeichen) sowie den Laufzeitmessungen oben. Dabei gefunden und behoben: In der Verbandsrangliste standen die Werte für Geschlechts- und Altersfilter an der falschen Platzhalterstelle, weil das Vergleichsdatum der Mitgliedschaftsprüfung vorangestellt statt angehängt wurde — der Altersfilter wirkte dadurch nicht

## Version 1.7.0 (2026-07-29)

* **Add: Live-Abruf abschaltbar** (System → Einstellungen → Wertungsportal, „Live-Abruf abschalten"). Es wird dann keine Verbindung zur Schnittstelle mehr aufgebaut; ausgeliefert wird nur noch, was im Zwischenspeicher liegt — **und zwar ohne Rücksicht auf dessen Ablaufzeit**, sonst stünde nach kurzer Zeit überhaupt nichts mehr zur Verfügung. Über der Ausgabe steht: „Der Abruf von Live-Daten ist z.Z. nicht möglich. Angezeigt werden zwischengespeicherte Daten vom TT.MM.JJJJ HH:MM Uhr." Liegt zu einer Abfrage gar nichts im Zwischenspeicher, erscheint die Meldung allein. Gedacht für angekündigte Wartungen von nu
* **Add: Wartezeit der Schnittstelle einstellbar** (5 bis 60 Sekunden, Voreinstellung 30). Kommt in dieser Zeit keine Antwort, wird der Abruf abgebrochen und wie oben auf den Zwischenspeicher zurückgegriffen — ebenfalls ohne Rücksicht auf die Ablaufzeit. Zusätzlich gilt die Wartezeit jetzt auch für den Verbindungsaufbau (bisher hing der Seitenaufbau an einem nicht erreichbaren Server erheblich länger fest, und der Token-Abruf hatte eine eigene, fest verdrahtete Grenze von 15 Sekunden)
* **Notfrist gegen wiederholtes Warten:** Nach einem gescheiterten Abruf gilt der ausgelieferte Eintrag für 5 Minuten wieder als gültig. Ohne das liefe JEDER Seitenaufruf erneut in die volle Wartezeit — bei 30 Sekunden wäre die Website unbenutzbar, solange die Schnittstelle klemmt. Nach Ablauf der Frist wird die Schnittstelle wieder versucht. Der ursprüngliche Speicherzeitpunkt wandert dabei mit, der Hinweis nennt also weiterhin das echte Alter der Daten und nicht den Zeitpunkt der Notfrist
* **Wichtig zur Abgrenzung:** Nur Abrufe ganz ohne Antwort (Zeitüberschreitung, gescheiterte Verbindung, fehlgeschlagene Namensauflösung) lösen den Notbetrieb aus. Eine inhaltliche Fehlermeldung der Schnittstelle bleibt unberührt — ein „Person not found" ist eine gültige Antwort und darf keine veralteten Daten wecken
* Change: Der Zwischenspeicher wird beim Lesen nicht mehr von abgelaufenen Einträgen bereinigt — genau die sind die Notreserve. Nötig war das Aufräumen ohnehin nicht mehr (die Ablaufprüfung sitzt seit Helper-Bundle 1.8.8 im Lesezugriff selbst), und je Schlüssel liegt genau ein Eintrag in genau einer Datei; der Zwischenspeicher wächst dadurch nicht an. Aufgeräumt wird weiterhin über „Cache leeren" im Backend. Nebeneffekt: ein Schreibvorgang weniger je Seitenaufruf
* Change: Die Fehlerausgabe der Module läuft über eine gemeinsame Stelle (Helper::apiFehler). Bei nicht verfügbarer Schnittstelle erscheint dort die schlichte Meldung statt „Die Wertungsportal-API meldet einen Fehler (HTTP-Code 0): cURL-Fehler …"
* Fix: Zwei Stellen brachen bei einer Fehlerantwort ohne body mit PHP-Warnungen ab (API::Verbandsliste lief mit foreach auf null, die Turniersuche griff ungeprüft auf body.data zu). Vorher fiel das kaum auf, mit abschaltbarer Schnittstelle wäre es der Regelfall geworden
* Setzt Helper-Bundle **1.8.10** voraus (Cache::isCached/retrieve mit Schalter für abgelaufene Einträge, Cache::getStoreTime) — muss mit hochgeladen werden
* Verifiziert mit 40 Tests: Normalbetrieb unverändert; abgeschaltete Schnittstelle liefert abgelaufene Daten samt Hinweis und verbindet sich nachweislich nicht; Timeout-Fall mit Notfrist, erhaltenem Datenalter und erneutem Versuch nach Fristablauf; Fehlerantwort ohne jede Reserve; 404 weckt keine Notdaten; die eingestellte Wartezeit mit echtem cURL-Aufruf gemessen (5,0 s und 10,0 s bei einer nicht erreichbaren Adresse)

## Version 1.6.0 (2026-07-29)

* **Add: Suche unabhängig von der Umlautschreibweise.** Eine Turniersuche nach „büchenbach" fand bisher nichts, wenn das Turnier bei nu als „Buechenbach" geführt wird. Dafür haben die Tabellen jetzt Aliasfelder (tl_wertungsportal_persons: firstnameAlias/lastnameAlias, tl_wertungsportal_clubs: clubNameAlias, tl_wertungsportal_tournaments: labelAlias). Sie enthalten den Namen kleingeschrieben und ohne Umlaute, erzeugt vom Slug-Generator mit deutschem Sprachraum — der schreibt ü als ue und ß als ss, also genauso, wie es von Hand geschrieben wird. Suchbegriff und gespeicherter Name laufen beide durch dieselbe Umwandlung, damit ist die Schreibweise gleichgültig: „büchenbach"/„buechenbach", „Königsspringer"/„Koenigsspringer", „Groß-Gerau"/„Gross-Gerau" finden sich gegenseitig. Akzente werden mit abgelegt („Café" findet „Cafe"). Umgestellt sind Spielersuche, Vereinssuche und Turniersuche
* **Add: Lokale Turniersuche als Fallback.** Liefert die Schnittstelle keinen Treffer, wird in tl_wertungsportal_tournaments weitergesucht — mit Zeitraum- und Verbandsfilter wie an der Schnittstelle. Das hilft doppelt: bei abweichender Umlautschreibweise und bei Suchbegriffen mitten in der Bezeichnung (die label-Abfrage von nu vergleicht nur den Anfang, ein bekannter Mangel der Schnittstelle). Über der Trefferliste steht ein Hinweis, denn die lokale Tabelle spiegelt nur Turniere, die über frühere Abfragen bereits erfasst wurden, und ist damit nicht vollständig
* **ACHTUNG contao:migrate nötig** (vier neue Spalten und zwei Indizes). Die mitgelieferte Migration füllt anschließend die Aliase des vorhandenen Bestands — sie arbeitet blockweise mit 20 Sekunden Zeitbudget und meldet, wenn sie nicht fertig wurde; dann bringt ein weiterer Aufruf von contao:migrate den Rest. Gemessen: 95.000 Personen (zwei Aliasfelder) in 14,9 Sekunden. Ohne diesen Lauf findet die lokale Suche die Altbestände nicht
* Die Aliase werden ab sofort auf allen Schreibwegen mitgeführt (API-Sync, CSV-Importe, Einzel-Upserts) und beim nächsten Abgleich auch für Datensätze nachgezogen, deren Alias noch fehlt. Neu erzeugt wird ein Alias nur bei geändertem Namen — der Abgleich unveränderter Datensätze bleibt dadurch unbelastet (gemessen: 800 unveränderte Vereine in 2,1 ms; die Alias-Erzeugung allein würde 29 ms kosten)
* Die Spielersuche nutzt einen eigenen Index (published, lastnameAlias, firstnameAlias); der Klarnamen-Index bleibt für Backend-Liste und -Sortierung erhalten. Nachgemessen an 95.000 Personen: Index greift (range scan, kein Nachsortieren), 2,2 ms bei einem häufigen Namen, 0,1 ms ohne Treffer — der Stand von Version 1.1.1 bleibt damit erhalten
* Fix: Der Hinweis über der Trefferliste einer Ersatzsuche („Das Wertungsportal lieferte keine Treffer …") war seit Einführung der lokalen Spielersuche in 1.0.7 überhaupt nicht gestaltet und ging als gewöhnlicher Absatz unter. Er ist jetzt als abgesetzter Hinweis erkennbar
* Verifiziert mit 74 Tests gegen echtes MySQL (54 zur Suche und Alias-Pflege, 20 zur Migration): Umwandlung von Umlauten, ß, Akzenten und Sonderfällen; Spielersuche über beide Schreibweisen inkl. Ausschluss Abgemeldeter; Turniersuche mit Zeitraum, Verbandsfilter, Sortierung und Veröffentlichungsstatus; Vereins- und Verbandssuche; Alias-Pflege beim Anlegen, Ändern und Nachziehen; Idempotenz der Syncs; Migration mit fehlenden Spalten, Wiederholung, blockweisem Arbeiten und Volllauf über 95.000 Personen

## Version 1.5.0 (2026-07-29)

* **Add: Hinweis auf zwischengespeicherte Daten.** Wurde eine Ausgabe ganz oder teilweise aus dem Cache bedient, steht über der Seite eine dezente Zeile: „Diese Daten stammen aus dem Zwischenspeicher und werden am TT.MM.JJJJ HH:MM Uhr erneuert." Kamen mehrere Antworten aus dem Cache, nennt der Hinweis den frühesten Ablauf — also den Zeitpunkt, ab dem die Seite wieder frische Daten zeigt. Bei frisch geholten Daten erscheint nichts. Eingebaut in alle acht Frontend-Ausgaben (Spieler, Karteikarte, Verein, Verband, Verbandsliste, Turniersuche, Turnierauswertung, Turnierergebnisse, Spielberichtsbogen)
* Dafür nötig: Das Helper-Bundle liefert als **1.8.9** die neue Methode Cache::getExpiration() — bisher ließ sich der Ablaufzeitpunkt eines Cache-Eintrags gar nicht auslesen (retrieve($key, true) gibt den Speicherzeitpunkt durch unserialize() zurück, obwohl er als blanke Zahl abgelegt ist, und liefert deshalb immer false). Die composer.json fordert jetzt ^1.8.9
* **Fix: Die fehlenden Verbände werden jetzt sofort ergänzt**, direkt nach der Antwort von /dwz/dwzliste/clubs und noch VOR dem Abgleich mit der Datenbank. Bisher lief die Ergänzung erst danach in der Aufbereitung für die Anzeige — die 14 Verbände, die nu auf oberster Ebene nicht mitliefert, fehlten deshalb im lokalen Datenbestand und im Cache; sie standen nur in der gerade gerenderten Seite. Damit sind sie ab sofort überall verfügbar: im Cache, in tl_wertungsportal_clubs und im Frontend. Bei der Abfrage eines einzelnen Verbands wird nur dieser eine ergänzt statt aller 14
* Fix: Das Diagramm der Abrufstatistik konnte sich neben die Legende schieben statt darunter zu bleiben. Ursache: Ein SVG ist von Haus aus ein Zeilenelement (display:inline) und ordnet sich damit wie Text neben umflossenen Inhalt ein. Das Diagramm ist jetzt ein Blockelement, Legende und Scrollbereich beginnen ausdrücklich unterhalb des Vorherigen, und die Mindestbreite des Diagramms richtet sich nach seiner tatsächlichen Breite statt pauschal 640 px zu fordern
* Verifiziert mit 14 Tests (Hinweistext mit und ohne Ablaufzeit, frühester Ablauf bei mehreren Cache-Treffern, kein Hinweis bei frischen Daten; Verbandsergänzung vollständig, gefiltert, ohne Dubletten und bei Fehlerantworten)

## Version 1.4.2 (2026-07-29)

* Change: Beschreibung, Keywords und Homepage in der composer.json ergänzt, damit Packagist das Paket verständlich darstellt und über die Suche auffindbar macht

## Version 1.4.1 (2026-07-28)

* Fix: Die Tabelle der Abrufstatistik ließ sich nicht waagerecht scrollen — sie stand als einzige außerhalb des Scrollbereichs, den das Diagramm schon hatte. Im schmalen Backend-Fenster quetschte sie sich stattdessen zusammen und die langen Schnittstellenpfade brachen unleserlich um. Sie liegt jetzt im selben Scrollbereich, hat eine Mindestbreite und lässt die Pfade nicht mehr umbrechen; die Seite selbst scrollt dabei nicht mit
* Fix: Auch das Diagramm staucht sich nicht mehr auf schmalen Fenstern, sondern scrollt ab einer Mindestbreite in seinem Bereich
* Verifiziert bei 753 px Fensterbreite: Tabelle scrollt in ihrem Bereich (Inhalt 760 px, Bereich 679 px), die Seite bleibt ohne waagerechte Scrollleiste

## Version 1.4.0 (2026-07-28)

* **Add: Statistik mit verschiebbarem Zeitraum.** Neben 30 Tagen bis 1 Jahr gibt es jetzt auch **1 Tag** und **1 Woche**, und der Zeitraum lässt sich mit „◀ zurück" und „vor ▶" um jeweils seine eigene Länge verschieben (bei 1 Tag also tageweise, bei 1 Woche wochenweise, bei 30 Tagen um 30 Tage). „bis heute" springt zurück auf den aktuellen Rand; über das heutige Datum hinaus geht es nicht — dort ist die Schaltfläche gesperrt statt ins Leere zu führen
* Add: Drittes Diagrammraster **nach Tag** (neben Woche und Monat) mit durchgehender Achse — Tage ohne Abrufe erscheinen als Lücke statt zu fehlen. Ohne ausdrückliche Wahl passt sich das Raster der Länge des Zeitraums an (bis 31 Tage: Tag, bis 180: Woche, darüber: Monat)
* Fix: Die Sortierpfeile rutschten bei schmalen Spalten mit zweizeiliger Überschrift („Mgl-/Nr.", „Letzte/Ausw.") nach unten bis in die erste Datenzeile. Ursache: Das Zeichen war zwar absolut positioniert, aber ohne senkrechte Verankerung — es saß dadurch auf der Grundlinie der letzten Kopfzeile. Jetzt ist es mittig in der Kopfzelle verankert; das gilt für die Pfeile beim Überfahren wie für den dauerhaften Pfeil der aktiven Spalte
* Fix: Der Fokusrahmen der Suchfelder erschien als hellblauer Schein um das Feld herum (nach außen versetzter Fokusring). Er ist durch einen sauber anliegenden Rahmen in der Akzentfarbe ersetzt — gleich gut erkennbar, ohne Leuchtrand. Kontrollkästchen und Radios behalten ihren nativen Ring, weil ein Rahmen an so kleinen Bedienelementen kaum sichtbar wäre
* Change: Hilfetext der Spielersuche nennt „mann" statt „müll" als Beispiel für den Namensanfang
* Verifiziert: Navigation mit 20 Tests (Zeitraumgrenzen, Sprünge vorwärts/rückwärts, Sperre gegen Zukunftsdaten, automatische Rasterwahl, ungültige Eingaben); Pfeilposition und Fokusrahmen im Browser an schmalen, zweizeiligen Spaltenköpfen bzw. am echten Eingabefeld geprüft

## Version 1.3.0 (2026-07-28)

* **Add: Abrufstatistik der Schnittstelle.** Jeder Zugriff auf eine Wertungsportal-Funktion wird gezählt — getrennt danach, ob die Antwort aus dem lokalen Cache kam oder tatsächlich bei der Schnittstelle geholt wurde. Gespeichert wird tagesweise in der neuen Tabelle tl_wertungsportal_stats: je Tag, Funktion und Quelle genau ein Datensatz mit Zähler (INSERT … ON DUPLICATE KEY UPDATE). Die Zählung kostet damit eine Abfrage je Seitenaufruf und geht auch bei gleichzeitigen Zugriffen nicht verloren
* Add: Alle zwölf internen Funktionen sind den Pfaden der Schnittstelle zugeordnet (API::endpunkte) — /dwz/tournaments mit seinen fünf Funktionen, /dwz/persons/{id}/history sowie /dwz/dwzliste/persons, /persons/{id} und /clubs
* **Add: Backend-Modul „Statistik"** (Wertungsportal → Statistik): Übersichtstabelle aller Funktionen mit Abrufen von der API, aus dem Cache, Gesamtzahl und Cache-Anteil je Funktion sowie Gesamtsumme. Der Verlauf wird als gestapeltes Balkendiagramm dargestellt (unten Cache, oben API), umschaltbar **nach Woche oder nach Monat**, Zeitraum wählbar von 30 Tagen bis einem Jahr. Ein Klick auf eine Funktion zeigt deren Verlauf allein
* Die Diagramme sind serverseitig erzeugtes SVG (wie das DWZ-Diagramm der Karteikarte) — ohne zusätzliche Javascript-Bibliothek, mit Werten in den Tooltips und mitwachsender Balkenbreite
* Die Zählung ist gegen Fehler abgeschottet: Fehlt die Tabelle (vor contao:migrate), läuft das Frontend unverändert weiter, statt mit einem Fehler abzubrechen
* ACHTUNG: contao:migrate bzw. Install-Tool nötig (neue Tabelle tl_wertungsportal_stats) sowie assets:install (Backend-CSS)
* Verifiziert mit echtem MySQL (19 Tests): Hochzählen statt Neuanlage, getrennte Zählung von Cache und API, Auswertung je Funktion und Zeitraum, Bündelung nach ISO-Kalenderwoche und Monat, Filter je Funktion, Verhalten bei fehlender Tabelle. Backend-Ansicht mit dem echten Template gerendert und geprüft (Diagramm, Tabelle mit Summenzeile, Funktionsauswahl, Hinweis bei noch leerer Statistik)

## Version 1.2.1 (2026-07-28)

* **Fix: Die Sortierpfeile blieben unsichtbar — jetzt behoben.** Ursache: Es sind zwei tablesorter-Fassungen im Spiel. Die im Bundle mitgelieferte schreibt die Klassen `header` / `headerSortUp` / `headerSortDown` an die Spaltenköpfe, Contaos eigene Fassung unter assets/tablesorter (2.31) dagegen `tablesorter-header` / `tablesorter-headerAsc` / `tablesorter-headerDesc`. Im Livesystem gewinnt Contaos Fassung, weil das Layout sie zuletzt lädt — das CSS sprach aber nur den Namenssatz der mitgelieferten Fassung an und fasste damit ins Leere. Alle Regeln nennen jetzt BEIDE Namenssätze
* Fix: Hintergrundbilder der Fremdfassung werden unterdrückt, damit deren (im Bundle nicht vorhandene) Pfeilgrafiken nicht neben den Zeichen stehen; als nicht sortierbar markierte Spalten (sorter-false) bekommen keinen Pfeil
* Verifiziert mit Contaos echter tablesorter-Fassung 2.31 (vom Livesystem geladen, in der Live-Reihenfolge eingebunden): Ruhezustand ⇅ unsichtbar, nach dem ersten Klick ▲, nach dem zweiten ▼, Symbolspalte ohne Pfeil, Sortierung numerisch korrekt

## Version 1.2.0 (2026-07-27)

* **Add: Die Suchformulare stehen jetzt auch auf den Ergebnisseiten** — bei der Turniersuche und der Verbandsrangliste. Sie sind dort mit den Werten der laufenden Suche vorbelegt und eingeklappt („Suche ändern" bzw. „Liste anpassen"), damit die Trefferliste im Vordergrund bleibt. Eine Suche lässt sich damit direkt nachjustieren, statt über den Zurück-Weg zur Suchseite
* **Change: Turnier- und Verbandsformular neu aufgebaut.** Bisher waren es Contao-Backend-Bausteine im Frontend (`fieldset.tl_box` mit Legende, feste w50-Spalten, gestapelte Monat/Jahr-Felder, Layout per Tabelle). Jetzt: ein mitwachsendes Raster ohne Breakpoints, Monat und Jahr nebeneinander, sprechende Beschriftungen, Platzhaltertexte und Hilfetexte unter dem jeweiligen Feld. Die Eingabefelder behalten ihre tl_*-Klassen, damit die Grundstile des Themes weiter greifen
* Change: Beide Formulare liegen als eigene Templates vor (wertungsportal_form_turniersuche, wertungsportal_form_verbandsliste) und werden von Such- und Ergebnisseite gemeinsam genutzt — eine Änderung wirkt an beiden Stellen
* Change: Auch die Spieler- und Vereinssuche nutzen dieses Formularvokabular, damit alle vier Suchen gleich aussehen und sich gleich bedienen
* Fix: Die Monatsauswahl lieferte für „von" und „bis" dieselbe Liste mit demselben ausgewählten Monat — beide sind jetzt getrennt und unabhängig vorbelegbar
* Fix: Die Altersfelder der Verbandsrangliste sind Zahlenfelder (min/max 0–140) statt Textfelder; die Auswahl „Letzte x Monate" wird aus einer Liste erzeugt statt zwölf Optionen von Hand zu pflegen
* Add: Sichtbarer Tastaturfokus auf allen Bedienelementen der Formulare, Radiogruppen und Kontrollkästchen mit klickbarer Beschriftung, Fehlermeldungen mit `role="alert"`, Beschriftung der zusammengesetzten Felder über `aria-labelledby`
* Verifiziert: Beide Formulare in allen fünf Zuständen im Browser gerendert (offen mit Standardwerten, eingeklappt mit Vorbelegung, mit Fehlermeldung) — Vorbelegung stimmt in jedem Feld; kein waagerechtes Scrollen auf 375 px, Felder stapeln sich sauber, Monat und Jahr bleiben nebeneinander
* Hinweis: Die Ergebnisseite der Turniersuche lädt für die Verbandsauswahl zusätzlich die Verbandsliste. Sie kommt aus dem Cache — wer die Cachezeit für Verbände (Einstellungen, seit 1.1.0) auf eine Woche stellt, hat dadurch praktisch keine Zusatzlast

## Version 1.1.3 (2026-07-27)

* **Fix: Die Sortierung funktionierte im Livesystem auf keiner Seite** — auch dort nicht, wo sie eingebaut war. Ursache (am Livesystem nachgewiesen): Contao bringt unter assets/tablesorter eine eigene tablesorter-Fassung mit, die das Layout NACH den Bundle-Dateien lädt und dabei jQuery.tablesorter samt der beim Laden registrierten Parser überschreibt. Die Initialisierung lief dadurch ins Leere: keine Sortierung, keine Spaltenköpfe, keine Pfeile. Parser-Registrierung und Initialisierung laufen jetzt vollständig in $(document).ready() und sind damit unabhängig von der Ladereihenfolge; scheitert eine Tabelle trotzdem, bleibt die Seite dank Fehlerabfangung bedienbar
* **Fix: Die Trefferliste der Turniersuche hatte keine Sortierung** — die Änderung aus 1.1.2 lag in wertungsportal_sub_turniersuche.html5, das gar nicht gerendert wird: Turnier.php baut die Trefferliste über das eigenständige Template wertungsportal_turniersuche.html5. Die Sortierung sitzt jetzt dort; die ungenutzte Datei ist als solche gekennzeichnet
* Fix: Die aktive Sortierspalte zeigte ihren Richtungspfeil nicht an (die Deckkraft blieb auf 0, weil der gleichzeitige Wechsel des Pfeilzeichens die Einblendung störte) — die Regeln nennen jetzt beide Klassen und kommen ohne Überblendung aus
* Add: Spaltensortierung zusätzlich in der Verbandsrangliste (beide Templates) und in den Turnier-Trefferlisten des Turnier-Templates. In der Verbandsrangliste lud die Tabelle die Sortierdateien nie, obwohl sie die Klasse dafür trug
* Fix: Die Verbandsrangliste ordnete ihre Sortierparser über feste Spaltennummern zu (2, 3, 5). Die stimmten nur, solange Geschlecht und Status eingeblendet waren — sonst landeten sie auf den falschen Spalten. Die Zuordnung läuft jetzt über data-sort am Spaltenkopf und ist damit unabhängig von ein- oder ausgeblendeten Spalten
* Fix: Das Turnier-Template lud die Sortierdateien aus dem alten contao-dewis-bundle (Pfad existiert hier nicht); jetzt aus dem eigenen Bundle
* Add: Zwei weitere Sortierparser — „woche" für die letzte Auswertung als Kalenderwoche (WW/JJJJ, sortiert chronologisch statt alphabetisch) und „titel" für FIDE-Titel nach Wertigkeit (GM vor IM vor WGM …)
* **Fix: Die Platzhalter-Mitgliedsnummer 0000 erschien weiterhin in Listen** (Vereinsliste, Spielersuche, Verbandsrangliste), weil der Filter aus 1.1.2 nur in der Karteikarte und beim Sync griff. Er läuft jetzt zentral in API::autoQuery und erfasst alle Antwortformen der Schnittstelle (Listen, Karteikarte, Turnierhistorie) — auch bei Cache-Treffern, also ohne Warten auf den Cachelauf. Damit zeigen auch Mitgliedsnummer und Status in den Listen die echte Mitgliedschaft
* Verifiziert: Sortierung im Browser gegen eine nachgeladene fremde tablesorter-Fassung (Kalenderwoche 05/2024 → 16/2026 chronologisch, FIDE-Titel WIM → GM nach Wertigkeit, DWZ 986 → 2050 numerisch, Datum chronologisch, Ergebnis mit Dezimalkomma, Pfeile ⇅ im Ruhezustand unsichtbar und ▲/▼ auf der aktiven Spalte); Mitgliedsnummer-Filter mit 10 Tests über alle Antwortformen

## Version 1.1.2 (2026-07-27)

* Change: Kreuztabelle — die Schwarz-Partien (kreuz-s) stehen jetzt auf hellgrauem Grund (#D9D9D9) mit schwarzer Schrift statt dunkelgrau mit heller Schrift; der Rahmen um die Ergebnisse ist bei beiden Farben entfernt
* Add: Sortierbare Spalten zeigen ihre Sortierbarkeit an — neben dem Spaltentitel erscheint ein Doppelpfeil, sobald die Maus über der Kopfzeile steht (die Spalte unter dem Zeiger deutlicher, die übrigen dezent). Die aktive Sortierspalte zeigt dauerhaft ihre Richtung als ▲ bzw. ▼. Auf Touchgeräten, die kein Hover kennen, sind die Pfeile dauerhaft sichtbar
* Fix: Die Sortierpfeile waren bisher überhaupt nicht zu sehen — die mitgelieferte tablesorter-CSS lud drei GIF-Dateien, die es in diesem Bundle nie gab. Sie sind jetzt durch reine CSS-Zeichen ersetzt (keine Bilddateien mehr nötig)
* Add: Spaltensortierung auch in der Trefferliste der Turniersuche und in der Turnierauswertung
* Fix: Die Turniersuche band tablesorter aus dem alten contao-dewis-bundle ein (Pfad existiert hier nicht) und wies den Datumsparser der Spalte „Region" statt „Turnierende" zu — die Sortierung lief dort nie
* Change: Die Sortierung ist in eine gemeinsame Datei ausgelagert (public/js/wertungsportal_sort.js) und wird pro Spalte über `data-sort` im Spaltenkopf gesteuert. Neue Parser: „zahl" liest die erste Zahl aus dem Zellentext (DWZ „1234 - 45" → 1234, Ergebnis „3,5 / 7" → 3,5, Differenz „+12"/„−8") und „datum" für TT.MM.JJJJ. Bisher wurden DWZ-, Ergebnis- und Datumsspalten als Text sortiert und damit falsch geordnet
* Fix: Mitgliedschaften mit der Platzhalter-Nummer 0000 werden ausgeblendet, wenn für denselben Verein die endgültige Mitgliedsnummer vorliegt (nu liefert die beim Anlegen vergebene 0000 weiterhin mit, der Spieler erschien dadurch doppelt beim selben Verein). Der Filter greift in der Karteikarte und beim Sync; ist die 0 die einzige Angabe, bleibt der Eintrag erhalten. Die Operation „Dubletten bereinigen" räumt solche Platzhalter zusätzlich aus dem vorhandenen Bestand
* Verifiziert: Sortierung im Browser mit echten Assets (DWZ 986→2050 numerisch statt alphabetisch, Ergebnis 0,5→6 mit Dezimalkomma, Datum chronologisch, Namen mit Umlauten korrekt, Umkehrung beim zweiten Klick, Symbolspalte bleibt gesperrt); 0000-Filter mit 6 Tests gegen echtes MySQL

## Version 1.1.1 (2026-07-27)

* **Fix (Performance): Die lokale Fallback-Spielersuche aus 1.0.7 brauchte am Livesystem 5,4 Sekunden je erfolgloser Suche.** Am Symfony-Profiler gemessen: Eine Suche ohne Treffer („Zaunbrecher") kostete 11,3 s Gesamtzeit, davon 7,1 s Datenbankzeit — praktisch vollständig in dieser einen Abfrage. Ursache waren zwei nicht indexierbare Konstruktionen: die Suche mit führendem Platzhalter (LIKE '%x%') und die Prüfung der laufenden Mitgliedschaft als EXISTS-Unterabfrage in derselben WHERE-Klausel, die für JEDE Zeile der Personentabelle ausgewertet wurde. Behoben durch: Suche am Namensanfang (LIKE 'x%'), Mitgliedschaftsprüfung nachgelagert nur für die Kandidaten, Laden nur der benötigten Spalten (statt aller ~40) und einen Mindestumfang von drei Zeichen im Nachnamen. Die Suche greift jetzt nur noch, wenn ein Nachname eingegeben wurde — eine Suche allein über den Vornamen könnte den Namensindex nicht nutzen
* **Add: Namensindizes für tl_wertungsportal_persons** — zusammengesetzt über published, lastname, firstname sowie einzeln über lastname. Ohne sie wählt MySQL den unselektiven published-Index (zwei mögliche Werte) und sortiert das Ergebnis nach; mit ihnen entfällt die Sortierung komplett. ACHTUNG: contao:migrate bzw. Install-Tool nötig!
* Messung mit 95.000 Testpersonen und 95.000 Mitgliedschaften: Suche „Sch" 298 ms → 6,3 ms, „Müll" 88 ms → 6,1 ms, erfolglose Suche 5405 ms (live) bzw. 190 ms (lokal) → 0,5 ms. Verifiziert mit 13 Tests (Namensanfang-Logik, Ausschluss von Verstorbenen/Abgemeldeten/Blacklist, Platzhalter-Behandlung, Mindestlänge, Laufzeit)
* Change: Der Hinweis über der Trefferliste spricht jetzt von Namen, die mit dem Suchbegriff beginnen (statt „enthält")

## Version 1.1.0 (2026-07-27)

* Add: Die Cachezeiten sind in den System-Einstellungen je Funktionsgruppe einstellbar (Spieler, Vereine, Verbände, Turniersuche, Turnierdaten) — Auswahl von „Kein Cache" bis 30 Tage, ohne Auswahl gilt wie bisher 1 Tag. Empfehlung für die Verbändeliste: 1 Woche, weil sich Verbands- und Vereinsstammdaten kaum ändern; „Kein Cache" schaltet den Cache gezielt für einzelne Bereiche ab
* Change: Jeder Cache-Eintrag liegt jetzt in einer eigenen Datei innerhalb eines Verzeichnisses je Funktion. Bisher sammelten sich ALLE Einträge einer Funktion in einer einzigen Datei, die bei jedem Zugriff komplett gelesen, dekodiert und neu geschrieben wurde — bei Vereinslisten mit hunderten Spielern wuchs sie auf viele Megabyte und der Cache wurde langsamer als die Abfrage, die er einsparen sollte
* Change: Die Systemwartung zeigt je Cache-Speicher zusätzlich die eingestellte Cachezeit an; „Wertungsportal-Cache leeren" räumt das neue Verzeichnis-Layout und den Altbestand auf
* Change: Der Sync der Karteikarten-Historie läuft als Bulk (eine Bestandsabfrage plus Batch-INSERT statt je Turnier eine Einzelabfrage) — bei einem Spieler mit 72 Turnieren waren das bisher rund 150 zusätzliche Abfragen pro Karteikartenaufruf; die Turniere selbst werden gesammelt über syncList abgeglichen
* Change: Auch der Sync der DWZ-Hochstufungen läuft als Bulk statt mit einer Abfrage je Hochstufung
* Fix: Die Syncs von Turnierhistorie und Hochstufungen löschen keine Einträge mehr, die die Schnittstelle gerade nicht meldet. Die Turnierhistorie wird auch aus Turnierauswertung, Partien und Spielberichtsbogen gefüllt — die Löschung räumte diese Einträge beim nächsten Karteikartenaufruf wieder ab (gleiche Fehlerklasse wie der Mitgliedschafts-Bugfix in 1.0.9). Das Frontend zeigt ohnehin die API-Antwort, die lokale Tabelle ist Spiegel und Archiv
* Setzt contao-helper-bundle 1.8.8 voraus (Cache-Korrekturen: Ablaufprüfung, Zwischenspeicher, Locking)

## Version 1.0.9 (2026-07-27)

* **Fix (Datenverlust): Der API-Abgleich löscht keine Mitgliedschaften mehr.** `syncForPersons()` entfernte bisher alle Mitgliedschaften, die die nu-Schnittstelle nicht meldet. Die Schnittstelle liefert aber ausschließlich die AKTUELLEN Mitgliedschaften einer Person, keine Historie — dadurch hat jeder Frontend-Seitenaufruf (Spielersuche, Karteikarte, Vereins- und Verbandsliste) die per CSV importierten früheren Mitgliedschaften nach und nach abgeräumt. Es wird jetzt nur noch angelegt und aktualisiert, nie gelöscht
* **Fix (Datenverlust): Der Import behält alle Zeiträume.** Schlüssel einer Mitgliedschaft war bisher nur VKZ + Mitgliedsnummer. Da eine Person im selben Verein unter derselben Mitgliedsnummer mehrere aufeinander folgende Mitgliedschaften hat (aktiv/passiv, verschiedene Zeiträume), fielen beim Import der Spielgenehmigungen alle Zeiträume auf einen einzigen Datensatz zusammen. Der Schlüssel umfasst jetzt zusätzlich Lizenzstatus und Beginn der Spielgenehmigung — sowohl beim Einsammeln der CSV-Zeilen als auch beim Abgleich mit dem Bestand
* **Fix (Datenverfälschung): Der API-Abgleich trifft nur noch laufende Mitgliedschaften** (Ende leer). Bisher wurde per Person + VKZ gematcht, wodurch bei mehreren Mitgliedschaften im selben Verein willkürlich ein historischer Datensatz erwischt und mit den aktuellen Werten überschrieben wurde (falsche Zeiträume, falscher Status, Dubletten)
* Fix: Leere Importwerte überschreiben keine gefüllten Bestandsfelder mehr (Personen, Mitgliedschaften, Vereine) — ein Teilimport wie die Spielgenehmigungs-Exporte darf vorhandene Daten (Adresse, Geburtsdatum, Datenschutzfelder, FIDE-ID) nicht leeren
* Add: Globale Operation „Dubletten bereinigen" unter Personen (key=entdoppeln): führt doppelte Mitgliedschaften zusammen (gleiche Person, VKZ, Mitgliedsnummer, Lizenzstatus und Zeitraum), behält den ältesten Datensatz und ergänzt darin fehlende Feldwerte aus den Dubletten. Die Mitgliedsnummer wird dabei normalisiert, sodass auch unterschiedlich formatierte Nummern (1083 / 01083) als derselbe Eintrag erkannt werden. Für Bestände nötig, die vor diesem Bugfix entstanden sind
* Change: Die Mitgliedschaftsliste im Backend zeigt VKZ mit Mitgliedsnummer (z. B. 30052-1083) statt nur der VKZ
* Verifiziert mit echtem MySQL an der vollständigen Mitgliedschaftshistorie eines Spielers (11 Genehmigungen, davon 6 im selben Verein unter derselben Mitgliedsnummer): Import legt alle 11 Zeiträume getrennt an, Wiederholung ist idempotent (0 Schreibvorgänge), sechs aufeinander folgende API-Syncs lassen den Bestand unverändert, historische Einträge bleiben unverfälscht, ein vom API-Sync angelegter Datensatz ohne Zeitraum wird vom Import vervollständigt statt verdoppelt, und die Bereinigung entfernt echte Dubletten ohne die verschiedenen Zeiträume zusammenzuwerfen (16 Prüfungen)

## Version 1.0.8 (2026-07-27)

* Fix: Die lokale Teilstring-Suche (Fallback der Spielersuche aus 1.0.7) schließt abgemeldete Spieler aus: Gefunden werden nur Personen mit mindestens einer laufenden Mitgliedschaft (spielgenehmigungBis leer oder in der Zukunft, Datumsumstellung TT.MM.JJJJ → JJJJMMTT wie in der Mitgliedschafts-Sortierung); Verstorbene und Blacklist-Personen sind wie in der Bestenliste bereits im SQL ausgeschlossen. Auch die Vereinsanzeige der Treffer ignoriert beendete Mitgliedschaften, damit bei Vereinswechslern nicht der alte Verein erscheint. Hinweis: Passive Spieler sind gemeldet und werden weiterhin gefunden
* Add: Der Personen-Import speichert beim Abschluss den Datenstand des Mitgliederportal-Abgleichs (Exportdatum aus dem Dateinamen, Fallback Importzeitpunkt) in der Einstellung wertungsportal_personimport
* Add: Systemmeldung auf der Backend-Startseite (Hook getSystemMessages, neue Klasse Classes/Systemmeldungen.php): Liegt der letzte Personen-Import mehr als 31 Tage zurück oder wurde noch keiner erfasst, erscheint eine Warnung mit Datenstand und Handlungsaufforderung — die nu-Schnittstelle liefert abgemeldete Spieler nicht mehr, Abmeldungen kommen also nur über die monatlichen CSV-Importe an

## Version 1.0.7 (2026-07-27)

* Fix: Spielersuche mit Leerzeichen im Nachnamen ("von Dissen") lieferte keine Treffer — der Suchbegriff wurde als Ganzes geslugt, aus dem Leerzeichen wurde dabei ein Bindestrich ("von-dissen") und der ging so an die API. Neue Helper::slugName() sluggt jeden Namensteil einzeln und erhält die Leerzeichen; der Cachekey ersetzt Leerzeichen durch Unterstriche, damit er nicht mit echten Bindestrich-Namen kollidiert
* Add: Lokale Teilstring-Suche als Fallback der Spielersuche (neue Helper::lokaleSpielersuche()): Liefert die Wertungsportal-API keine Treffer (sie vergleicht nur komplette Felder — "müll" findet dort kein "müller"), wird tl_wertungsportal_persons per LIKE über Nachname/Vorname durchsucht (Rohstring mit Umlauten, maximal 300 Treffer, published-Personen, Blacklist-Filterung greift wie bisher in der Aufbereitung). Die Treffer durchlaufen als API-förmiges Ergebnis die normale Aufbereitung inklusive FIDE-Anreicherung und Kartei-Verlinkung; bei Eingaben ohne Komma wird zusätzlich die gedrehte Deutung "Vorname Nachname" probiert. Oberhalb der Trefferliste erscheint ein Hinweis, dass DWZ/letzte Auswertung aus dem lokalen Datenbestand stammen
* Fix: Vereinssuche findet jetzt Vereine mit Umlauten im Namen ("königsspringer", "großauheim"): Der Suchbegriff wurde bisher geslugt (königsspringer → koenigsspringer) und konnte so beim Vergleich mit den echten Vereinsnamen nie treffen; außerdem verglich stripos nicht multibyte-sicher — jetzt bleibt der Suchbegriff roh und der Vergleich läuft über mb_stripos
* Add: Die Spielerlisten der Vereinsseite (Rang-/Alphaliste) sind per Klick auf die Spaltenköpfe sortierbar (nochmaliger Klick dreht die Richtung um) — wie im DeWIS-Vorbild über tablesorter; die Tabelle hatte die Sortier-Klassen schon, es fehlte die Einbindung der Assets
* Change: tablesorter (JS + CSS) liegt jetzt im eigenen Bundle (bundles/contaowertungsportal) statt im alten contao-dewis-bundle — das Karteikarten-Template lädt die Assets aus dem eigenen Bundle, damit ist die letzte Abhängigkeit zum dewis-Bundle im Frontend beseitigt. ACHTUNG: Nach dem Upload assets:install ausführen
* Add: Karteikarte verlinkt in der Zeile "Historie" wieder die alte EloBase-Karteikarte (altdwz) samt Zugangshinweis (Benutzer/Passwort: dwz): neue Einstellungen "Historie EloBase anzeigen" (Checkbox) und "EloBase-URL" (leer = http://altdwz.schachbund.net/db/spieler.html?zps=) im Bereich Wertungsportal; als zps wird VKZ-Mitgliedsnummer der aktiven (sonst ersten) Mitgliedschaft übergeben

## Version 1.0.6 (2026-07-26)

* Change: Verband-Anzeige der Karteikarte wählt jetzt den spezifischsten tatsächlich existierenden übergeordneten Verband über eine Fallback-Kaskade (Beispiel Verein 55223: Kreis 552 → Bezirk 550 → Landesverband 500 → DSB 000). Angezeigt und verlinkt wird der erste lokal (tl_wertungsportal_clubs) vorhandene Verband; existiert keiner, greift der Deutsche Schachbund als harter Fallback (Helper::getVerbandName durch getVerband ersetzt, liefert VKZ + Name). Mit echtem MySQL für alle Kaskadenstufen verifiziert
* Change: Karteikarten-Nummerierung zählt die DWZ-Umstufungen (upgrades) mit — die laufende Nummer bzw. AKT wird über Turniere UND Umstufungen gemeinsam vergeben; der chronologisch neueste Eintrag (egal ob Turnier oder Umstufung) bekommt AKT, die übrigen absteigende Nummern
* Add: Die DWZ-Umstufungen erscheinen jetzt auch im DWZ/Leistungs-Diagramm als DWZ-Punkte (mit ihrer Eintragsnummer im Tooltip). Der Tooltip aller Diagrammpunkte nennt zusätzlich die Nummer des Eintrags. Turniere ohne Auswertung (0 Partien) werden im Diagramm übersprungen
* Change: Diagramm — Jahreszahlen der X-Achse jetzt senkrecht (90° statt 60°)
* Fix: Verbandsranglisten zeigen pro Spieler den Verein, der zum abgefragten Verband gehört (statt der ersten Mitgliedschaft): die Verein-VKZ muss zum VKZ-Präfix des Verbands passen, dessen Länge sich aus der Verbandsebene ergibt (Landesverband X00 → 1 Stelle, Bezirk XY0 → 2, Kreis XYZ → 3, DSB 000 → alle); aktive Mitgliedschaft bevorzugt, Fallback auf die erste
* Fix: Karteikarten-Spielerbild oben bündig mit der Datentabelle (Browser-Default-Margin des figure entfernt)

## Version 1.0.5 (2026-07-26)

* Add: DWZ-Umstufungen (upgrades-Array parallel zu entries in der history-Antwort) werden in die Karteikarten-Turnierliste eingearbeitet — chronologisch zwischen die Turniere einsortiert (Turnier: enddate, Umstufung: referenceDate; bei gleichem Datum gewinnt das Turnier) und farblich hervorgehoben (heller Hintergrund, kursiv). Die Turnier-Nummerierung (AKT/laufende Nummer) bleibt den Turnieren vorbehalten
* Change: Karteikarten-Kopf zeigt hinter "Verband:" (statt "Verbände:") nur noch den direkt übergeordneten Verband — dreistellige VKZ aus den ersten drei Stellen der Vereins-VKZ (kann Landesverband, Bezirk oder Kreis sein), Name lokal aus tl_wertungsportal_clubs, Fallback federationName der API. Die frühere Verbandskette zeigte durch fehlende federation-Verknüpfungen praktisch immer nur "Deutscher Schachbund" (Helper::getVerbandskette durch das schlankere getVerbandName ersetzt)
* Add: Karteikarten-Kopf hat unter dem Namen eine Zeile "Aktuelle DWZ:"
* Fix: Karteikarten-Kopf als Flex-Layout (Bild links, Datentabelle rechts) statt fester rowspan="6"-Bildzelle — die Datenspalten rutschen bei vielen Vereinsmitgliedschaften nicht mehr unter das Spielerbild
* Change: FIDE-Nation-Link auf der Karteikarte korrigiert auf https://ratings.fide.com/rankings.phtml?country=XXX
* Add: In der Turnierergebnis-Kreuztabelle wird die Partiefarbe hervorgehoben — nur das Ergebnis (nicht die ganze Zelle, damit es sich nicht mit den grauen Blindfeldern beisst): Weiß auf weißem Grund fett, Schwarz auf dunklem Grund mit heller Schrift
* Add: Turnierergebnisse werden bei Rundenturnieren (Round-Robin) als Kreuztabelle Spieler × Spieler dargestellt statt in Rundenspalten. Erkennung: gerade Spielerzahl mit Spielerzahl−1 Runden oder ungerade Spielerzahl mit Spielerzahl Runden (Freilos); sonst weiterhin die Rundendarstellung. Die Diagonale ist grau hinterlegt, jede Zelle zeigt das Ergebnis aus Sicht des Zeilenspielers (Round-Robin-Erkennung mit 11 Fällen verifiziert)
* Add: Turnierergebnis-/Kreuztabellen sind horizontal scrollbar mit einer zusätzlichen oberen Scrollleiste (per JS mit der Tabelle synchronisiert), damit breite Tabellen auch ohne Scrollen bis zum Seitenende bedienbar sind
* Fix: Karteikartensperre (wertungsportal_karteisperre_gaeste) wirkte nicht — eine spätere Zuweisung setzte sichtbar wieder auf true und überschrieb die Sperrentscheidung. Für Gäste bleibt die Karteikarte jetzt gesperrt, wenn die Option aktiv ist
* Add: FIDE-Nation auf der Karteikarte ist mit der FIDE-Länderrangliste verlinkt
* Change: Diagramm DWZ/Leistung — Jahreszahlen der X-Achse steiler gedreht (60° statt 45°, fast senkrecht); die Legende sitzt jetzt oberhalb der Skala im freien Rand, damit hohe Leistungswerte sie nicht mehr überschreiben

## Version 1.0.4 (2026-07-24)

* Change: Download-Ordner in public Skripten ergänzt

## Version 1.0.3 (2026-07-21)

* Fix: Spielerbild-Übernahme brach mit SQL-Fehler ab (Unknown column 'nuLigaPersonId'), weil das Feld in tl_dwz_spi nicht mehr existiert (in allen Installationen entfernt). Die gesamte nuLigaPersonId-basierte Zuordnungs- und Neuanlage-Logik wurde entfernt — der Bild-Import legt keine Personen mehr an (die kommen über die CSV-Importe), sondern ordnet die Fotos den vorhandenen Personen dreistufig zu: 1. externe Nummer = DeWIS-Spielernummer (Regelfall, die dewisID wurde von nu als externeNr übernommen); 2. FIDE-ID (falls nu die externeNr auf einen "C"-Präfix mit abweichender Nummer geändert hat — die FIDE-ID ist in beiden Tabellen dieselbe); 3. Nachname + Vorname + Geburtsjahr, aber nur bei beidseitiger Eindeutigkeit (schützt vor Fehlzuordnung bei Namensgleichheit). Wer sich nicht zuordnen lässt, wird ins System-Log geschrieben und auf der Ergebnisseite aufgelistet. Match-Schlüssel jeweils blockweise/indexgestützt geladen. Am Fall Ledyankina verifiziert (externeNr CO3331587 ≠ dewisID 10915863, aber FIDE-ID 55644155 identisch → Bild wird über die FIDE-ID zugeordnet)

## Version 1.0.2 (2026-07-21)

* Add: Vereins-Import aus der Stammdaten-Exportdatei (Vereine__Stammdaten__Adressen__Sportstaetten__JJJJMMTTHHIISS.csv) als globale Operation "CSV-Import" unter Vereine (key=importClubs, Classes/VereineImport.php, Template be_wp_vereineimport): Chunk-Upload + Import in Paketen à 500 Zeilen, Vereine werden per VKZ (VereinNr) angelegt bzw. nur bei Änderungen aktualisiert (WertungsportalClubsModel::importCsvRows), Status "Archiv" wird auf das Löschkennzeichen DELETE_STATE_TRUE abgebildet, Datum/Uhrzeit aus dem Dateinamen wird als tstamp gesetzt. Dafür 48 neue Felder in tl_wertungsportal_clubs (Kurz-/Druckname, Verbands-/Regionsname, Debitoren-/LSB-/Vereinsregisternummer, Gründungsjahr — Jahr ODER vollständiges Datum, Ein-/Austrittsdatum, Zahlungsart, 9 ja/nein-Kennzeichen, Bankverbindung, Adresse/Kontakt, Sportstätten 1-3, Bemerkung) — DB-Update erforderlich. Mapping mit der echten Exportdatei verifiziert (4.497 Zeilen, 4.496 Vereine, 0 übersprungen, Feldlängen geprüft — PLZ-Felder wegen Mehrfach-PLZ auf 32 Zeichen ausgelegt)
* Change: Mitgliedschaftsliste einer Person zeigt jetzt den Genehmigungszeitraum (Von – Bis bzw. "laufend") und sortiert die unbeendeten Mitgliedschaften zuerst, danach nach Mitgliedschaftsende absteigend (SQL-Datumsumstellung TT.MM.JJJJ → JJJJMMTT)
* Add: Import-Dialog weist auf die empfohlene Reihenfolge hin (Spielgenehmigungen: zuerst Abmeldungen, dann Anmeldungen)
* Add: Personen-Import um die Spielgenehmigungen-Exportdateien erweitert (Spielgenehmigungen__Angemeldete_im_Zeitraum__JJJJMMTTHHIISS.csv und Spielgenehmigungen__Abgemeldete_im_Zeitraum__JJJJMMTTHHIISS.csv): Der Dateityp wird automatisch aus dem Dateinamen erkannt (manuelle Auswahl möglich), das Erstellungsdatum aus dem Dateinamen wird wie beim Vereinsmitglieder-Import als tstamp gesetzt. Der Import VERVOLLSTÄNDIGT bestehende Personen (externe Nummer, Name, Geburtsdatum — die übrigen Felder bleiben unangetastet) und legt fehlende Personen neu an (damit sind auch alle derzeit abgemeldeten Spieler enthalten und die externen Nummern für die Spielerbild-Übernahme zuordenbar); je Genehmigung werden Verein, Lizenzstatus, Zeitraum (SpielgenehmigungAb/Bis) und die neuen Antragsfelder in den Mitgliedschaften gespeichert (Match per VKZ + Mitgliedernummer; bei mehreren Anträgen zur selben Nummer gewinnt die letzte Zeile). Neue Felder antragstyp/antragszeitpunkt/antragsteller in tl_wertungsportal_persons_memberships — DB-Update erforderlich (contao:migrate/Install-Tool). Mapping mit den echten Exportdateien verifiziert (950.163 Zeilen, 408.129 eindeutige Personen, 587.531 Genehmigungen, 0 übersprungen)
* Add: Spielerbild-Übernahme behandelt Quellspieler ohne externeNr-Treffer (z. B. abgemeldete Personen, die nicht im Vereinsmitglieder-CSV stehen) jetzt dreistufig: 1. Existiert die Person bereits unter ihrer nuLiga-ID, wird sie zugeordnet (externe Nummer ergänzt) und das Bild übernommen; 2. sonst wird die Person mit den Stammdaten aus tl_dwz_spi neu angelegt (Name, Geschlecht, Geburtsdatum, FIDE-ID, Verstorben-Kennzeichen, Bild); 3. hat tl_dwz_spi keine nuLiga-ID, wird NICHT angelegt (ein späterer CSV-Import würde dieselbe Person über die InterneNr doppelt anlegen) — diese Spieler werden ins Contao-System-Log geschrieben und auf der Ergebnisseite einzeln aufgelistet. nuLiga-IDs aus tl_dwz_spi werden normalisiert (rein numerische Werte erhalten das NU-Präfix der Personentabelle)

## Version 1.0.1 (2026-07-20)

* Add: Frontend-Modul wertungsportal_bestenliste (DWZ-Bestenliste, Top-x alle Spieler oder nur Frauen; Felder dwz_topcount/dwz_gender wie im DeWIS-Vorbild). Optimierung gegenüber dem contao-dewis-bundle: Die Liste kommt aus einer einzigen SQL-Abfrage auf die lokale Personentabelle (nur Deutsche mit aktiver Mitgliedschaft, ohne Blacklist/Verstorbene, FIDE-Titel gebündelt aus tl_wertungsportal_elo) statt aus der nu-API mit Überabruf und einem FIDE-Nation-Einzelabruf je Spieler — dadurch entfällt das bisher nötige Langzeit-Caching komplett, die Ausgabe ist sofort da und immer aktuell
* Add: Wertungsportal-Cache wird nach jedem FIDE-Elo-Import automatisch geleert (gecachte Seiten tragen die FIDE-Anreicherung eingebacken und würden sonst bis zu 24 h alte Elo/Titel zeigen); neue zentrale Funktionen API::purgeCache()/calcCache() und neuer Purge-Job "Wertungsportal-Cache leeren" in der Systemwartung (TL_PURGE, Sprachdateien tl_maintenance de/en, mit Anzeige der Einträge je Cache-Speicher)
* Change: Backend-Modultitel ohne "WP | "-Prefix (Vereine, Personen, Turniere, FIDE-Elo; de + en)
* Add: Die Vereine-Altdatenübernahme legt Vereine mit unbekannter VKZ jetzt automatisch in tl_wertungsportal_clubs an (Name und Status aus tl_dwz_ver; abgemeldete Vereine erhalten das Löschkennzeichen DELETE_STATE_TRUE), inklusive der übernommenen Felder Logo/Info/Homepage/Alternativname
* Fix: Die globale Operation "Bilder übernehmen" (key=importPhotos) war nur in der config.php registriert, der Button fehlte in der Personen-DCA — Spielerbild-Übernahme war dadurch im Backend nicht aufrufbar
* Add: Englische Sprachlabels (FMD) für die Frontend-Module und englische tl_module-Sprachdatei
* Add: Neues Backend-Modul FIDE-Elo (tl_wertungsportal_elo, Feldbestand wie tl_dwz_elo, Indizes nur fideid/surname/published) mit XML-Import der FIDE-Ratingliste als globale Operation (key=importElo): Chunk-Upload à 2 MB, Zip wird per Magic-Bytes erkannt und serverseitig streamend entpackt, Import in Paketen à 2000 Spielern per Byte-Offset (Puffer-Parser); Upsert per FIDE-ID, geschrieben wird nur bei Änderungen, elodate wandert nur bei echten Änderungen mit (sonst würde jeder Folgelauf alle ~1,9 Mio. Zeilen schreiben). Mit der echten players_list_xml.zip verifiziert (835 MB XML, 1.887.095 Spieler fehlerfrei geparst)
* Change: FIDE-Anreicherung (Helper::getFIDEDatenLokal/getFIDEDatenListe, API::getFIDE, Wertungsportal_Converter.php) liest jetzt tl_wertungsportal_elo statt tl_dwz_elo
* Change: Alle tl_dwz-DCA- und -Sprachdateien sowie die DeWIS-Backend-Module aus dem Bundle entfernt — neue Strategie: Das contao-dewis-bundle läuft übergangsweise parallel und verwaltet die tl_dwz_*-Tabellen selbst; die DwzSpi-/DwzVer-Models bleiben für Altdaten-Übernahmen und Foto-/Logo-Fallbacks registriert (tote Helper::Blacklist() entfernt)
* Add: Blacklist in tl_wertungsportal_persons (Felder blocked/grund/melder analog tl_dwz_spi): Gesperrte Personen erscheinen in keiner Ausgabe mehr — Spielersuche/Vereinsliste/Verbandsrangliste lassen die Zeile weg, Karteikarte und eigener Spielberichtsbogen zeigen eine neutrale Meldung, in Turnierauswertung/Kreuztabelle/Scoresheet-Gegnerliste bleibt die Zeile wegen der Querbezüge erhalten, aber ohne Personenbezug (Name "gesperrt", keine Links, keine Vereins-/FIDE-Daten). Zentrale Bulk-Prüfung Helper::getBlacklist() mit Request-Cache und Spalten-Guard (kein Fehler vor contao:migrate); Filterung greift zur Renderzeit, also auch bei Cache-Treffern sofort
* Add: Altdaten-Übernahmen als globale Operationen (Classes/AltdatenImport.php, Ergebnis-Template be_wp_altdaten): Vereine → "Altdaten übernehmen" (Logo/Homepage/Info/Altname aus tl_dwz_ver per VKZ), Personen → "Bilder übernehmen" (Spielerbild aus tl_dwz_spi per externeNr=dewisID); es werden nur leere Zielfelder befüllt, die Läufe sind idempotent
* Add: tl_wertungsportal_clubs um altname/addImage/singleSRC/info/homepage erweitert; das Vereins-Frontend liest die neuen Felder mit Fallback auf tl_dwz_ver
* Add: Karteikarte zeigt die Verbandszugehörigkeiten je Mitgliedschaft (Kette DSB → ... → Verband über clubs.federation, Helper::getVerbandskette())
* Add: Diagramm "DWZ und Leistung" in der Karteikarte als serverseitiges SVG (kein Chart.js): fehlende Leistungen (unter 5 Partien) werden geschätzt (Gegnerschnitt + 800 × Score-Anteil − 400, Rest linear interpoliert; hohle Punkte mit "(geschätzt)"-Tooltip), Jahreslabels um 45° gedreht; bei mehr als 50 Turnieren zeigt die Karte die letzten 50, das Komplettdiagramm öffnet in einem Overlay (CSS in default.css → assets:install). Toter Chart.js-Verweis auf das alte contaodewis-Bundle aus dem Template entfernt
* Change: Karteikarten-Spielerbild: zuerst das eigene Bild der Person (neue Felder addImage/singleSRC), dann tl_dwz_spi über die externe Nummer (der alte dewisID=nu-ID-Match konnte nie treffen), sonst Standardbild
* Change: Turnierergebnisse: Die Rundenzahl wird als höchste Rundennummer aus den Partien ermittelt (der Metadaten-Wert "rounds" der nu-Schnittstelle ist falsch); mehrere Ergebnisse je Runde werden angehängt statt überschrieben und im Template vollständig gerendert
* Add: Personen-Import: Datum/Uhrzeit aus dem Dateinamen (Vereine__Vereinsmitglieder__JJJJMMTTHHIISS) wird als tstamp der importierten Datensätze gesetzt; Importregel dokumentiert: Die CSV-Daten überschreiben Bestandsdaten immer, unabhängig vom vorhandenen tstamp

## Version 1.0.0 (2026-07-20)

* Fix: Personen-Import: Die AJAX-Aufrufe dürfen KEINEN X-Requested-With-Header senden, sonst fängt Contaos eigenes Ajax-System die Anfrage mit "Missing Ajax action" ab, bevor der key-Callback läuft (im Livetest gefunden, Template korrigiert)
* Add: Personen-Import aus der Vereinsmitglieder-CSV als globale Operation unter WP | Personen (key=importPersons). Upload und Import laufen in AJAX-Schritten (Chunk-Upload à 2 MB nach system/tmp, Import in Paketen à 1000 Zeilen per Byte-Offset), damit auch ~100.000 Zeilen ohne Timeout durchlaufen; Fortschrittsanzeige und Ergebnisstatistik im Backend-Template be_wp_personenimport. Spaltenzuordnung erfolgt über die Kopfzeile (Pflichtspalten InterneNr/ExterneNr/Nachname/Vorname), Personen werden per Bulk-Upsert über die InterneNr (nuLigaPersonId) angelegt bzw. nur bei Änderungen aktualisiert (WertungsportalPersonsModel::importCsvRows)
* Add: Der Personen-Import übernimmt auch die Vereinsmitgliedschaften in die Kindtabelle tl_wertungsportal_persons_memberships – Match über VKZ + Mitgliedsnummer (neuer Verbund-Index; laut Datei-Analyse kollisionsfrei), bestehende Datensätze werden nur bei Änderungen aktualisiert (inkl. pid-Verknüpfung zur Person), neue per Batch-INSERT angelegt, nichts wird gelöscht; die Vereine der Mitgliedschaften werden über ClubsModel::syncList mit angelegt. Neue Felder spielgenehmigungVon/spielgenehmigungBis; Spielgenehmigung wird auf den Lizenzstatus gemappt (Aktiv/Passiv/Sondermitgliedschaft/ohne Spielgenehmigung → ACTIVE/PASSIVE/SONDER/OHNE, neue Optionen inkl. Sprachdateien)
* Add: 29 neue Felder in tl_wertungsportal_persons für den CSV-Import, u. a. externeNr (entspricht größtenteils der alten dewisID aus tl_dwz_spi, mit Index für das spätere Matching), Anrede/Titel/Geburtsname/-ort, Verstorben(-Am), Nation/FIDE-Nation, Geschlecht im Spielbetrieb, Adresse und Kontaktdaten sowie Datenschutzfelder; neue Indizes auf nuLigaPersonId und externeNr — DB-Update erforderlich (contao:migrate/Install-Tool)
* Umfangreiche Programmierungen außer bei den Downloads, Caching und lokaler Sicherung
* Change: Korrekturen Datensatzanzeige mit Hilfe von Claude
* Add: tl_dwz_spiver.bearbeiter (kommt aus MIVIS)
* Add: Tabelle tl_wertungsportal_clubs (Felder aus /dwz/dwzliste/clubs) mit DCA und deutscher Sprachdatei, mit Claude erstellt
* Add: Model WertungsportalClubsModel mit Findern (findByVkz, findPublished, findActive, searchByName) und Upsert-Funktion, mit Claude erstellt
* Add: Backend-Modul wp-clubs zur Verwaltung der Vereine
* Add: API::syncClubs() – Abfragen von /dwz/dwzliste/clubs (Vereinsname, Verbaende) gleichen die Rückgabe automatisch mit tl_wertungsportal_clubs ab
* Change: Reihenfolge der Backend-Module geändert (wp-clubs vor den tl_dwz-Modulen)
* Add: Sortierung in tl_wertungsportal_clubs nach clubVkz (Standard) und clubName, jeweils alphabetisch aufsteigend
* Add: Unveröffentlichte Vereine werden in der Backendliste rot dargestellt (auch direkt beim Betätigen des Togglers)
* Add: Tabellen tl_wertungsportal_persons und tl_wertungsportal_persons_memberships (Felder aus /dwz/dwzliste/persons inkl. memberships) mit DCA und deutschen Sprachdateien, mit Claude erstellt
* Add: Models WertungsportalPersonsModel und WertungsportalPersonsMembershipsModel mit Findern und Upsert-/Sync-Funktionen, mit Claude erstellt
* Add: Backend-Modul wp-persons zur Verwaltung der Personen und ihrer Mitgliedschaften
* Add: API::syncPersons() – Abfragen von /dwz/dwzliste/persons (Spielerliste, Karteikarte, Verbandsliste) gleichen die Rückgabe automatisch mit tl_wertungsportal_persons und der Kindtabelle ab
* Add: Unveröffentlichte Personen werden in der Backendliste rot dargestellt
* Add: Englische Sprachdateien (Fallback) für tl_wertungsportal_clubs, tl_wertungsportal_persons, tl_wertungsportal_persons_memberships und die neuen Backend-Module
* Add: Label für Backend-Modul wp-persons in der deutschen modules.php
* Fix: Operationen in tl_wertungsportal_persons: edit öffnet die Mitgliedschaften, editheader bearbeitet die Person
* Add: Unveröffentlichte Mitgliedschaften werden in der Elternansicht rot dargestellt (auch direkt beim Betätigen des Togglers)
* Change: Zwischenüberschriften in der Mitgliedschaftsliste deaktiviert (disableGrouping), Kopfdaten der Person bleiben erhalten
* Add: Tabelle tl_wertungsportal_tournaments (Felder aus entries.tournament von /dwz/persons/{id}/history) mit DCA, Sprachdateien (de/en) und Backend-Modul wp-tournaments, mit Claude erstellt
* Add: Kindtabellen tl_wertungsportal_persons_tournaments (Turnierhistorie, Felder aus entries.player plus tournamentUuid als redundanzfreie Referenz) und tl_wertungsportal_persons_upgrades (Felder aus upgrades) mit DCAs und Sprachdateien (de/en), mit Claude erstellt
* Add: Models WertungsportalTournamentsModel, WertungsportalPersonsTournamentsModel und WertungsportalPersonsUpgradesModel mit Upsert-/Sync-Funktionen, mit Claude erstellt
* Add: Operationen in tl_wertungsportal_persons zum Öffnen der Turnierhistorie und der Hochstufungen (Bundle-Icons icon_turniere.png und rating.png)
* Add: API::syncPersonHistory() – die Abfrage Karteikarte_Turniere (/dwz/persons/{id}/history) gleicht Person, Mitgliedschaften, Turnierhistorie, Turniere und Hochstufungen automatisch ab
* Add: Unveröffentlichte Turniere werden in der Backendliste rot dargestellt
* Add: tl_wertungsportal_tournaments um playerCount und matchCount ergänzt (Felder aus /dwz/tournaments/{uuid})
* Add: Kindtabellen tl_wertungsportal_tournaments_evaluation (DWZ-Auswertung, Felder aus evaluation.players) und tl_wertungsportal_tournaments_matches (Partien, Felder aus matches.data; Spieler redundanzfrei über whitePlayerUuid/blackPlayerUuid referenziert) mit DCAs und Sprachdateien (de/en), mit Claude erstellt
* Add: Models WertungsportalTournamentsEvaluationModel und WertungsportalTournamentsMatchesModel mit Upsert-/Sync-Funktionen, mit Claude erstellt
* Add: Operationen in tl_wertungsportal_tournaments zum Öffnen der Auswertung (edit) und der Partien (matches), editheader bearbeitet das Turnier
* Add: API-Abgleich für Turnierinfo, Turnierliste (syncTournaments), Turnierauswertung (syncTournamentEvaluation), Turnierergebnisse (syncTournamentMatches) und Spielberichtsbogen (syncScoresheet – aktualisiert Turnier, Partien und Spielerdaten, keine eigene Tabelle)
* Add: Unveröffentlichte Auswertungseinträge und Partien werden in der Elternansicht rot dargestellt
* Change: Turnierliste: Werkzeugsymbol (Turnier bearbeiten) an erster Stelle, Auswertungs-Button mit Rating-Icon statt Bleistift
* Add: Anzeige der Spielernamen (nicht editierbar) unter den UUID-Feldern im Bearbeitungsformular von tl_wertungsportal_tournaments_matches
* Add: Einlesen von evaluation, matches und scoresheet aktualisiert auch tl_wertungsportal_persons (Referenz nuLigaPersonId, nur Identitätsfelder)
* Fix: upsertByUuid in WertungsportalPersonsModel mit Fallback auf nuLigaPersonId, um Duplikate bei zuvor ohne UUID angelegten Personen zu vermeiden
* Add: Turnierauswertung, Turnierergebnisse und Spielberichtsbogen aktualisieren auch die Turnierhistorie tl_wertungsportal_persons_tournaments (upsertEntry aus syncForPerson extrahiert)
* Fix: Abruf Vereinsliste synchronisiert jetzt Personen (syncPersons) – Vereine werden dabei über die Mitgliedschaften in tl_wertungsportal_clubs abgelegt (VKZ und Vereinsname, gilt für alle Personen-Abfragen)
* Change: Personenliste: Werkzeugsymbol (Person bearbeiten) an erster Stelle, Mitgliedschaften-Button mit Vereins-Icon statt Bleistift
* Change: Neue Icons für die Operationen: history.png (Turnierhistorie), chart.png (DWZ-Hochstufungen), rating2.png (DWZ-Auswertung), games.png (Partien) – keine Doppelbelegungen mehr
* Change: Neue Operations-Icons auf 16x16 Pixel verkleinert
* Change: tl_wertungsportal_persons.birthyear von int auf varchar(10) umgestellt – erlaubt Geburtsjahr (JJJJ) oder vollständiges Geburtsdatum; API-Abgleich überschreibt ein manuell gepflegtes Datum nicht, solange das Jahr übereinstimmt
* Fix: Spieler.php: fehlende Absicherung der optionalen API-Felder wins und numberOfGames in der Karteikarte (500er bei Historien-Einträgen ohne diese Felder)
* Change: Turnier.php: API-Fehler (z. B. "No evaluation found") werden bei Turnierauswertung, Turnierergebnissen und Spielberichtsbogen im Template ausgegeben statt auf die 404-Seite umzuleiten (neue Methode templateFehler, Templates um Fehlerausgabe ergänzt)
* Fix: Fehlertolerante Datumsformatierung Helper::ApiDatum() – fehlendes enddate/lastCalculated (z. B. bei nie berechneten Turnieren) führte in Turnierergebnisse, Turnierauswertung, Scoresheet und Turniersuche zu einem 500er
* Fix: Helper::PlayerDefaults() füllt fehlende Felder der Spieler-DTOs auf – ersetzt die unvollständigen array_key_exists-Blöcke in Turnierergebnisse, Scoresheet und Turnierauswertung (500er bei fehlendem wins u. a.)
* Add: CLAUDE.md mit Projektkontext, Sync-Architektur, Fallstricken und offenen Punkten
* Change: Sync-Performance: Alle API-Abgleiche schreiben nur noch bei tatsächlichen Änderungen (neuer ApiSyncTrait::applyApiFields in allen Wertungsportal-Models) – unveränderte Datensätze erzeugen keine UPDATE-Queries mehr
* Change: Sync-Performance: syncClubs und syncTournaments nutzen neue Bulk-Methoden (WertungsportalClubsModel::syncList, WertungsportalTournamentsModel::syncList) – Bestand wird mit einer Abfrage geladen, neue Datensätze werden blockweise per Batch-INSERT angelegt (statt SELECT+UPDATE je Datensatz, vorher ~4800 Queries pro Seitenaufruf bei ~2400 Vereinen)
* Change: Der Veröffentlichungsstatus wird beim API-Abgleich nur noch beim Anlegen gesetzt – manuell deaktivierte Datensätze werden durch einen Sync nicht mehr wieder veröffentlicht
* Add: Token-Schutz für die Cron-Download-Skripte Wertungsportal_Download.php und Wertungsportal_Converter.php – Aufruf nur noch mit ?key=SCHLÜSSEL (neue Einstellung wertungsportal_crontoken, ohne Eintrag sind die Skripte gesperrt)
* Add: Download-Absicherung für die Cron-Skripte – neue Helper::DownloadDatei() prüft Curl-Fehler, HTTP-Status und Zip-Konsistenz, wiederholt fehlgeschlagene Downloads bis zu 3-mal (5 s Pause) und löscht defekte Dateien statt sie zu archivieren (der nu-Server lieferte am 17.07.2026 zeitweise abgeschnittene Zips); Download-Skript meldet Fehlschläge im Abschlusstext, Converter bricht bei endgültigem Fehlschlag mit FEHLER-Meldung ab
* Change: Sync-Performance Stufe 2 – auch Personen-, Mitgliedschafts-, Turnierhistorien-, Auswertungs- und Partien-Syncs arbeiten jetzt als Bulk-Verarbeitung (Bestand per IN-Liste laden, Batch-INSERTs, Updates nur bei Änderungen, gesammelte DELETEs): neue Methoden WertungsportalPersonsModel::syncList()/syncFromPlayerDtos(), WertungsportalPersonsMembershipsModel::syncForPersons(), WertungsportalPersonsTournamentsModel::syncEntries(), WertungsportalTournamentsEvaluationModel::syncPlayers(); MatchesModel::syncForTournament komplett auf Bulk umgestellt. Betroffene Seiten: Vereins-/Verbands-/Spielerlisten (vorher ~7500 Queries bei 765 Mitgliedern) und Turnierergebnisse/Auswertung/Scoresheet (vorher ~2800 Queries bei 266 Partien)
* Fix: Modul-Links und Suchformular-Actions verlassen den Contao-Vorschaumodus nicht mehr – neue Helper-Methoden getSpielerseiteUrl/getTurnierseiteUrl/getVereinseiteUrl/getVerbandseiteUrl liefern die per Router generierte Seiten-URL (im Vorschaumodus inkl. preview.php-Präfix) statt des nackten Alias; alle Link-Bauer in den Formatter-Klassen, Helper::Spielername, der Listenlink in Verein.php und die vier Formular-Actions in den Templates umgestellt. Die Alias-Getter bleiben für die URL-Fragment-Vergleiche und Location-Redirects in API.php erhalten
* Change: Tote Archiv-Kopien src/Helper/OAuth2Client_v1.php und _v2.php gelöscht (deklarierten dieselbe Klasse wie die aktive OAuth2Client.php, v2 mit Parse-Fehler, beide mit hartkodierten Demo-Zugangsdaten) – beim Deployment auch auf dem Server entfernen
* Change: Frontend-Module restrukturiert – die Datenaufbereitung der vier Module in src/Classes ist nach dem Muster von Turniersuche/Scoresheet in eigene Helper-Klassen ausgelagert: Spielersuche, Karteikarte (Spieler.php), Vereinssuche, Vereinsliste (Verein.php), Verbandsnavigation, Verbandsrangliste (Verband.php), Turnierformular (Turnier.php). Die Module enthalten nur noch Parameterverarbeitung, API-Aufrufe, Fehlerbehandlung, Bilder und Template-Zuweisungen
* Fix: Vereinssuche zeigte den Hinweis „Der Suchbegriff darf nur Buchstaben…" schon beim leeren Suchformular – Validierung greift jetzt nur noch bei tatsächlicher Eingabe
* Fix: Karteikarte mit API-Fehler (z. B. nu-Timeout) führte zu einem PHP-Fehler – jetzt saubere Fehlermeldung im Template wie bei den Turnierseiten
* Change: Turnier.php protokolliert die GET-Parameter nur noch bei aktiviertem Debug-Log (wertungsportal_debuglog) statt bei jedem Seitenaufruf; die Verbands-/Vereinsliste wird nur noch für das Suchformular geladen statt bei allen Turnier-Ansichten
* Change: Ungenutzte Blacklist-Abfragen in Spieler.php, Verband.php und Turnier.php entfernt (je 1 überflüssige DB-Query pro Seitenaufruf) sowie weiterer toter Code (ungenutzte $gesperrt/$mitglied/$dewis-Variablen)
* Change: FIDE-Anreicherung gebündelt – neue Helper::getFIDEDatenListe() lädt die FIDE-Daten (Elo/Titel/Nation) aller Spieler einer Liste mit einer IN-Abfrage aus tl_dwz_elo statt je Spieler einzeln; umgestellt in setFIDEDaten (Spieler-/Vereinsliste), Verband.php (Verbandsrangliste) und Turnierauswertung.php (vorher z. B. ~450 Einzelabfragen bei der Vereinsliste des Hamburger SK)
* Fix: Spielersuche mit Mitglieds- oder ZPS-Nummer führte zu einem 500er (Undefined variable $param in Spieler.php) – numerische bzw. ZPS-Eingaben zeigen jetzt einen Hinweis im Suchformular statt abzustürzen
* Fix: Spielersuche „Nachname, Vorname" lieferte 0 Treffer, obwohl der Spieler existierte (z. B. „Müller, Karsten"). Ursache: Spieler.php sluggte den Suchstring (contao.slug) VOR der Komma-Trennung, wodurch das Komma zu „-" wurde und die Nachname/Vorname-Trennung fehlschlug. Jetzt wird zuerst getrennt und erst danach werden Nachname und Vorname einzeln geslugt; Helper::checkSearchstringPlayer belegt seine Rückgabefelder vor (keine undefinierten Variablen im Komma-/pkz-/zps-Zweig)
* Fix: Wertungsportal_Converter.php: Die Verbands-Zips (LV-1 bis LV-M) enthielten immer die README.txt aus Gesamtdeutschland – neue Methode writeReadme() passt Überschrift (Landesverband: X - Verbandsname aus verbaende.csv) und Spieler-/Vereinszahlen an den jeweiligen Verband an; die LV-0-README bleibt unverändert

## Version 0.0.3 (2026-07-07)

* Change: Klasse Wertungsportal durch OAuth2Client ersetzt, mit Claude Code korrigiert
* Add: Klassen für Spieler, Verein, Turnier und Verband
* Add: Helper-Klasse aus DeWIS modifiziert übernommen
* Add: API-Klasse
* Add: Cachefunktion
* Add: Abhängigkeit schachbulle/contao-helper-bundle
* Add: Weitere Einstellungen wie Spieler- und Vereinsbild
* Add: Übernahme Tabellen mit Prefix tl_dwz
* Change: OAuth2Client mit Claude geändert um RuntimeException zu umgehen
* Add: tl_dwz_spi.nuLigaPersonId
* Umfangreiche Programmierungen außer bei den Downloads, Caching und lokaler Sicherung

## Version 0.0.2 (2026-06-01)

* Add: System-Einstellungen
* Add: Klasse Wertungsportal für den Zugriff auf die neue API
* Add: api.php -> öffentlicher Aufruf der API für Testzwecke

## Version 0.0.1 (2026-05-29)

* Erste Alphaversion
