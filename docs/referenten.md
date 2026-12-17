# Wertungsreferenten

Das Backend-Modul **Wertungsportal → Referenten** hält fest, wer für welchen
Verband die DWZ-Auswertung verantwortet. Die Kontaktdaten kommen aus der
**Adressverwaltung** (Paket `schachbulle/contao-adressen-bundle`) — sie ist die
einzige Quelle dafür. Aus den Referenten entstehen

- die Tabelle **Wertungsreferenten (Tabelle)** für allgemeine Seiten (ab
  1.52.0, Ersatz für das Modul der Adressverwaltung auf
  `adressen_wertungen.html`),
- der **Wertungsreferenten (Baum)** (ab 1.53.0),
- die Gliederung **Wertungsreferenten** im Bereich des Wertungsportals,
- der **zuständige Wertungsreferent** bei Karteikarte, Verein, Verband und
  Turnier (ab 1.53.0, siehe unten) und
- die Empfänger der [Reklamationen](reklamationen.md).

Ausgegeben werden nur **veröffentlichte** Referenten.

## Was im Referenten steht

| Feld | Bedeutung |
|---|---|
| Adresse aus der Adressverwaltung | Die Person in der Adressverwaltung (Auswahl mit Suche; das Stift-Symbol öffnet sie zum Nachsehen oder Berichtigen) |
| Nachname, Vorname | Nur nötig ohne Adresse; mit Adresse wird beim Speichern deren Name eingetragen |
| nu-ID | Kennung der Person bei nu |
| Funktions-E-Mail | Adresse des Wertungsreferats, z. B. `dwz@verband.de` — die einzige E-Mail-Adresse, die beim Referenten erscheint |
| Zuständig für | Die Verbände (siehe unten) |
| Veröffentlichen | Nur veröffentlichte Referenten erscheinen |

Telefon, Straße, PLZ und Ort gibt es seit 1.52.0 nicht mehr als eigene Felder.
Die Spalten stehen noch in der Datenbank (samt alter Werte), werden aber
nirgends mehr angezeigt oder ausgegeben.

## Was ausgegeben wird

| Angabe | Herkunft |
|---|---|
| Name | Titel, Vorname, Nachname der Adresse; ohne Adresse der eigene Name |
| E-Mail | **nur die Funktions-E-Mail** (ab 1.54.0). Die E-Mail-Adressen der Adresse — meist private — erscheinen in keiner Ausgabe; ohne Funktions-E-Mail steht keine E-Mail-Adresse da |
| Anschrift | Straße, PLZ und Ort der Adresse |
| Telefon | **alle** Telefonnummern der Adresse (Telefon 1 bis 4) |

Für Anschrift und Telefon gilt, was in der Adressverwaltung **als öffentlich
markiert** ist (die Häkchen „anzeigen" bei Telefon, Ort und Straße). Die Straße
erscheint nur, wenn auch PLZ und Ort öffentlich sind. Die Funktions-E-Mail
erscheint immer.

Ist die Adresse **nicht aktiv** oder gelöscht, erscheinen nur der eigene Name
und die Funktions-E-Mail. Die Liste im Backend zeigt das an:

| Hinweis in der Liste | Bedeutung |
|---|---|
| `[Adressverwaltung]` (grau) | Daten kommen aus der Adresse |
| `[Adresse inaktiv]` (rot) | Adresse abgeschaltet — nur Name und Funktions-E-Mail |
| `[Adresse fehlt]` (rot) | Adresse gelöscht — nur Name und Funktions-E-Mail |

**Reklamationen** gehen an die Funktions-E-Mail. Fehlt sie, gehen sie an die
erste E-Mail-Adresse der Adresse — zu sehen ist die dabei nirgends. Dieselben
Adressen dienen dazu, den Auswerter von nu als denselben Referenten
wiederzuerkennen (siehe unten); auch dabei werden sie nicht ausgegeben.

Ohne Adressen-Bundle fehlt das Feld „Adresse"; die Referenten erscheinen dann
mit Name und Funktions-E-Mail.

## Zuständigkeit

Im Feld **Zuständig für** stehen alle Verbände aus dem Vereinsbestand — alles,
dessen Kennziffer auf `00` endet, also Landesverbände wie Bezirke — und ganz
oben der **Deutsche Schachbund** selbst (`00000`). Diese Beschriftung ist fest:
Ein Eintrag mit der Kennziffer `00000` im Vereinsbestand (auf schachbund.de
stand dort der SC Lörzweiler) wird nicht gelesen.

Ist für einen Verband niemand eingetragen, gilt der nächste darüber. Die Kette
für einen Verein, etwa `27105`: `27100` (Kreis Augsburg) → `27000` (Bezirk
Schwaben) → `20000` (Landesverband) → `00000` (DSB). Die Stufe „erste zwei
Stellen + 000" gibt es seit 1.53.0 — Bayern und Sachsen gliedern eine Ebene
tiefer; in den übrigen Landesverbänden fällt sie mit dem Landesverband
zusammen. Unter der Rangliste steht in solchen Fällen „Für diesen Verband ist
niemand gesondert eingetragen; zuständig ist …".

**DBSB und Schwalbe (ab 1.64.3):** Die Verbandsnavigation führt sie als `L00`
und `M00`, im Vereinsbestand und bei nu stehen sie aber unter `L0001` und
`M0001` (einen Eintrag `L0000`/`M0000` gibt es nicht). Der Referent wird
deshalb unter **L0001** bzw. **M0001** eingetragen; die Rangliste `L00`
findet ihn dort über die Kette `L0000` → `L0001` → `00000` und zeigt ihn als
Referenten des Verbandes selbst, ohne den Satz „niemand gesondert
eingetragen". Bis 1.64.2 sprang die Kette von `L0000` direkt zum DSB, und die
Rangliste hieß „Unbekannter Verband".

## Zuständiger Wertungsreferent in den Ausgaben (ab 1.53.0)

| Ansicht | Angabe von nu | Wo er steht |
|---|---|---|
| Turnierauswertung, Ergebnisliste, Spielberichtsbogen | der Auswerter aus dem Turnierkopf | Zeile „Auswerter:" |
| DWZ-Karteikarte | — | Zeile „Zuständiger Wertungsreferent:" (über den Verein der aktiven Mitgliedschaft) |
| DWZ-Liste eines Vereins | — | Zeile „Zuständiger Wertungsreferent:" im Vereinskopf |
| Rangliste eines Verbandes | — | Block „Wertungsreferent" unter der Rangliste |

Jede Angabe trägt ihre Herkunft: **API** (von nu geliefert) oder **Lokal** (aus
„Referenten"). Regeln:

- Liefert nu keinen Referenten, steht der lokale da.
- Liefert nu einen, der mit keinem lokalen übereinstimmt, steht der lokale
  zusätzlich darunter. Übereinstimmend heißt: dieselbe E-Mail-Adresse oder
  derselbe Vor- und Nachname.
- nu liefert nur bei Turnieren einen Referenten; bei Spielern, Vereinen und
  Verbänden ist die Angabe deshalb immer „Lokal".

**Reklamationen** gehen an den Auswerter von nu; nennt nu keinen, an die
lokalen Referenten, ohne beide an den DSB-Admin. Bei Karteikarte und Verein
gehen sie an die lokalen Referenten statt wie bisher an den Admin.

Die Zuständigkeit wird **nur hier** gepflegt. Das Feld „Wertungsreferent" der
Adressverwaltung wird nicht gelesen.

## Frontend-Modul „Wertungsreferenten (Tabelle)"

Für allgemeine Seiten wie `adressen_wertungen.html`: eine Tabelle mit den
Spalten **Verband/Bezirk**, **Referent** und **Kontakt**, die Verbände in der
Reihenfolge ihrer Kennziffer (der DSB zuerst). Aufgeführt sind **alle
Verbände** des Vereinsbestands; unbesetzte tragen den Vermerk „nicht besetzt"
(ab 1.54.0, vorher fehlten sie). Stehen mehrere Referenten unter einem
Verband, bekommt jeder eine Zeile; die Verbandszelle reicht über alle.

Einstellungen im Modul: Name, **Überschrift** (erscheint so, wie sie im Modul
steht; leer = keine), geschützt, CSS-ID/Klasse. Es gibt keine Linkleiste des
Wertungsportals. Die Tabelle trägt die Klassen `ce_table wp-referententabelle`
und übernimmt Schrift und Rahmen vom Theme.

Umstellen auf schachbund.de:

1. Unter **Themes → Frontend-Module** ein Modul vom Typ **Wertungsportal →
   Wertungsreferenten (Tabelle)** anlegen, Überschrift eintragen.
2. Auf der Seite `adressen_wertungen.html` das Modul der Adressverwaltung durch
   das neue ersetzen.
3. Erst danach kann das Modul der Adressverwaltung entfernt werden.

Das Modul **Wertungsreferenten** (Gliederung mit Einrückung, Linkleiste des
Wertungsportals) bleibt für den Bereich des Wertungsportals bestehen.

## Frontend-Modul „Wertungsreferenten (Baum)" (ab 1.53.0)

Die Verbände als verschachtelte Liste: Landesverbände, darunter ihre Bezirke,
darunter deren Untergliederungen. Der DSB (`00000`) wird weggelassen. Je
Verband stehen **Kennziffer und Name**, je Referent nur **Vor- und Nachname**
und die **Funktions-E-Mail**. Anschrift und Telefon erscheinen hier nicht.

Aufgeführt sind **alle Verbände**; unbesetzte tragen den Vermerk „nicht
besetzt" (ab 1.54.0). Einstellungen im Modul wie
bei der Tabelle (Überschrift, geschützt, CSS-ID/Klasse); die Liste trägt die
Klasse `wp-referentenbaum`, jede tiefere Ebene rückt mit einer feinen Linie ein.

## Geschichte

- 1.51.0: Zuordnung einer Adresse; Name und Kontakt aus der Adresse, eigene
  Felder als Ersatz. Knopf „Aus der Adressverwaltung übernehmen", der die
  Referenten einmalig aus dem Feld „Wertungsreferent" der Adressverwaltung
  anlegte (auf schachbund.de am 30.09.2026 ausgeführt).
- 1.52.0: Kontaktdaten nur noch aus der Adresse, dafür vollständig; die
  E-Mail des Referenten ist jetzt die Funktions-E-Mail. Der Übernahme-Knopf
  ist entfernt, weil das Adressen-Bundle das Feld „Wertungsreferent" verliert.
  Neues Modul „Wertungsreferenten (Tabelle)".
- 1.53.0: Zuständiger Referent bei Karteikarte, Verein, Verband und Turnier mit
  Herkunft (API/Lokal); Modul „Wertungsreferenten (Baum)"; 00000 heißt immer
  „Deutscher Schachbund"; Veröffentlichen-Knopf in der Liste; Zwischenstufe der
  Verbandskette für Bayern und Sachsen.
- 1.54.0: In den Ausgaben erscheint nur noch die Funktions-E-Mail, keine
  Adresse aus der Adressverwaltung; Tabelle, Baum und Gliederung führen auch
  die unbesetzten Verbände auf.
