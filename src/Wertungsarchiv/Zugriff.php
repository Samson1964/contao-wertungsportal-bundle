<?php

declare(strict_types=1);

namespace Schachbulle\ContaoWertungsportalBundle\Wertungsarchiv;

/**
 * Wer die Ausgabe des Wertungsarchivs sieht (ab 2.0.0).
 *
 * Solange das Archiv erprobt wird, ist es für Besucher abgeschaltet (Frank
 * Binding, 18.11.2026). Sehen darf es nur ein angemeldetes Mitglied, bei dem
 * in tl_member der Schalter „Zugriff auf das Wertungsarchiv" gesetzt ist —
 * und nur, wenn das Archiv eingerichtet ist (WERTUNGSARCHIV_DATABASE_URL).
 *
 * Freigaben (Frank, TODO vom 07.12.2026). Alle Schalter stehen nur im
 * Backend, das Mitglied kann sie nicht selbst ändern:
 *
 * - Grundschalter `wertungsarchiv`: Archivturniere ganz, Archivdaten von
 *   Personen (Karteikarte, Archivkarte, Archivtreffer der Suche) nur die
 *   EIGENEN.
 * - `wertungsarchiv_fremde` „Zugriff auf fremde Wertungsarchiv-Daten":
 *   zusätzlich die Archivdaten anderer — aber nur derer, die
 *   `wertungsarchiv_freigabe` „Eigene Wertungsarchiv-Daten freigeben"
 *   gesetzt haben (und selbst den Grundschalter haben).
 * - Eigene Daten: die Gesamtperson zur Kennung im Feld
 *   `wertungsarchiv_kennung` — eine NU-Nummer oder, für Spieler ohne
 *   NU-Nummer, G<Nummer der Gesamtperson> (Frank, 07.12.2026); ist es leer,
 *   die zur E-Mail des Kontos, wenn genau EIN Spieler sie als E-Mail 1 oder 2
 *   führt (meine Festlegung — eine geteilte Familienadresse ordnet niemanden
 *   zu).
 *
 * Archivturniere bleiben für jeden mit Grundschalter vollständig sichtbar
 * (Frank, 07.12.2026) — dafür steht weiter erlaubt(). Daten einer Person
 * gehen über darfPerson().
 */
class Zugriff
{
    /**
     * Gültige Kennung im Feld: NU-Nummer oder G<Nummer der Gesamtperson>
     * (G1 und größer, ohne führende Null).
     */
    public const MUSTER = '/^(NU\d+|G[1-9]\d*)$/';

    /**
     * Merker je Seitenaufruf: Mitglieds-ID => Nummern der eigenen Gesamtpersonen.
     *
     * @var array<int,array<int,int>>
     */
    private static $eigene = array();

    /**
     * Merker je Seitenaufruf: Nummern der freigegebenen Gesamtpersonen
     * (Schlüssel = Nummer), null = noch nicht geladen.
     *
     * @var array<int,bool>|null
     */
    private static $freigegeben;

    /**
     * Prüft, ob der aktuelle Besucher das Archiv überhaupt sehen darf.
     *
     * Das genügt für die Archivturniere. Für die Daten einer Person gilt
     * zusätzlich darfPerson(). Das Mitglied kommt über den Security-Helper von
     * Symfony; der Weg über FrontendUser::getInstance() ist in Contao 5
     * entfallen.
     *
     * @return bool true nur für angemeldete Mitglieder mit gesetztem Schalter
     *              bei eingerichtetem Archiv
     */
    public static function erlaubt(): bool
    {
        return null !== self::mitglied();
    }

    /**
     * Prüft, ob der aktuelle Besucher die Archivdaten einer Gesamtperson sehen
     * darf (Karteikarte NU…, Archivkarte G…, Archivtreffer der Suche).
     *
     * @param int $gesamtId Nummer der Gesamtperson
     *
     * @return bool true für die eigene Gesamtperson, mit „Zugriff auf fremde"
     *              auch für freigegebene; ohne Grundschalter nie
     */
    public static function darfPerson(int $gesamtId): bool
    {
        $mitglied = self::mitglied();

        if (null === $mitglied) {
            return false;
        }

        try {
            $fremde = self::schalter($mitglied->wertungsarchiv_fremde ?? '');

            return self::entscheide(true, $fremde, self::eigeneGesamtIds($mitglied), $fremde ? self::freigegebeneGesamtIds() : array(), $gesamtId);
        } catch (\Throwable $e) {
            // Ohne Spalten (vor contao:migrate) oder bei einem Fehler der
            // Archivdatenbank lieber nichts zeigen als zu viel
            \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::systemlog('Wertungsarchiv: Freigabe nicht prüfbar — '.$e->getMessage(), __METHOD__, 'ERROR');

            return false;
        }
    }

    /**
     * Die Regel selbst, ohne Contao und Datenbank (geprüft in ZugriffTest).
     *
     * @param bool            $grundschalter Mitglied hat „Zugriff auf das Wertungsarchiv"
     * @param bool            $fremde        Mitglied hat „Zugriff auf fremde Wertungsarchiv-Daten"
     * @param array<int,int>  $eigene        Nummern der eigenen Gesamtpersonen
     * @param array<int,bool> $freigegeben   Nummer => true für freigegebene Gesamtpersonen
     * @param int             $gesamtId      gefragte Gesamtperson
     *
     * @return bool true, wenn die Gesamtperson gezeigt werden darf
     */
    public static function entscheide(bool $grundschalter, bool $fremde, array $eigene, array $freigegeben, int $gesamtId): bool
    {
        if (!$grundschalter || $gesamtId <= 0) {
            return false;
        }

        if (\in_array($gesamtId, $eigene, true)) {
            return true;
        }

        return $fremde && isset($freigegeben[$gesamtId]);
    }

    /**
     * Bestimmt die Kennung eines Mitgliedskontos (ohne Datenbank).
     *
     * @param string            $feld    Inhalt von tl_member.wertungsarchiv_kennung
     *                                   (NU-Nummer oder G<Nummer>)
     * @param array<int,string> $perMail NU-Nummern der Spieler, die die E-Mail
     *                                   des Kontos als E-Mail 1 oder 2 führen
     *
     * @return string NU-Nummer oder G-Nummer aus dem Feld, sonst die NU-Nummer
     *                aus der E-Mail; '' wenn das Feld leer oder ungültig ist und
     *                die E-Mail keinen oder mehrere Spieler trifft
     */
    public static function kennung(string $feld, array $perMail): string
    {
        $feld = strtoupper(trim($feld));

        if (1 === preg_match(self::MUSTER, $feld)) {
            return $feld;
        }

        $perMail = array_values(array_unique(array_filter(array_map('strval', $perMail), static function (string $nu): bool {
            return 1 === preg_match('/^NU\d+$/', $nu);
        })));

        return 1 === \count($perMail) ? $perMail[0] : '';
    }

    /**
     * Wertet einen Schalter aus tl_member aus.
     *
     * @param mixed $wert Wert der Spalte (wertungsarchiv, _freigabe, _fremde)
     *
     * @return bool true bei „1"
     */
    public static function schalter($wert): bool
    {
        return '1' === (string) $wert;
    }

    /**
     * Vergisst die Merker (für Prüfstände mit mehreren Mitgliedern in einem
     * Prozess).
     *
     * @return void
     */
    public static function vergiss(): void
    {
        self::$eigene = array();
        self::$freigegeben = null;
    }

    /**
     * Angemeldetes Mitglied mit Grundschalter bei eingerichtetem Archiv.
     *
     * @return \Contao\FrontendUser|null das Mitglied, sonst null
     */
    private static function mitglied(): ?\Contao\FrontendUser
    {
        $container = \Contao\System::getContainer();

        if (!$container->get(Verbindung::class)->verfuegbar() || !$container->has('security.helper')) {
            return null;
        }

        $mitglied = $container->get('security.helper')->getUser();

        if (!$mitglied instanceof \Contao\FrontendUser || !self::schalter($mitglied->wertungsarchiv ?? '')) {
            return null;
        }

        return $mitglied;
    }

    /**
     * Nummern der eigenen Gesamtpersonen eines Mitglieds, einmal je Aufruf.
     *
     * @param \Contao\FrontendUser $mitglied angemeldetes Mitglied
     *
     * @return array<int,int> meist eine Nummer, leer ohne Zuordnung
     */
    private static function eigeneGesamtIds(\Contao\FrontendUser $mitglied): array
    {
        $id = (int) $mitglied->id;

        if (!isset(self::$eigene[$id])) {
            $feld = (string) ($mitglied->wertungsarchiv_kennung ?? '');
            $adresse = strtolower(trim((string) $mitglied->email));
            // Die E-Mail wird nur gebraucht, wenn das Feld nichts Gültiges trägt
            $perMail = 1 === preg_match(self::MUSTER, strtoupper(trim($feld))) ? array() : (self::nuNachEmail(array($adresse))[$adresse] ?? array());
            self::$eigene[$id] = array_values(self::gesamtNachKennung(array(self::kennung($feld, $perMail))));
        }

        return self::$eigene[$id];
    }

    /**
     * Gesamtpersonen aller Mitglieder, die ihre Archivdaten freigegeben haben
     * (Grundschalter und „Eigene freigeben", Konto nicht deaktiviert).
     *
     * @return array<int,bool> Nummer => true
     */
    private static function freigegebeneGesamtIds(): array
    {
        if (null !== self::$freigegeben) {
            return self::$freigegeben;
        }

        $konten = \Contao\Database::getInstance()
            ->execute("SELECT email, wertungsarchiv_kennung FROM tl_member WHERE wertungsarchiv = '1' AND wertungsarchiv_freigabe = '1' AND disable = ''")
            ->fetchAllAssoc();

        $perMail = self::nuNachEmail(array_column($konten, 'email'));
        $kennungen = array();

        foreach ($konten as $konto) {
            $kennungen[] = self::kennung((string) $konto['wertungsarchiv_kennung'], $perMail[strtolower(trim((string) $konto['email']))] ?? array());
        }

        self::$freigegeben = array_fill_keys(array_values(self::gesamtNachKennung($kennungen)), true);

        return self::$freigegeben;
    }

    /**
     * NU-Nummern der Spieler zu E-Mail-Adressen (E-Mail 1 oder 2 im
     * Spielerbestand), wie beim Abgleich der Mitgliedergruppe.
     *
     * @param array<int,string> $adressen E-Mail-Adressen der Konten
     *
     * @return array<string,array<int,string>> Adresse in Kleinschrift => NU-Nummern
     */
    private static function nuNachEmail(array $adressen): array
    {
        $adressen = array_values(array_unique(array_filter(array_map(static function ($a): string {
            return strtolower(trim((string) $a));
        }, $adressen))));

        if (!$adressen) {
            return array();
        }

        $ergebnis = array();
        $db = \Contao\Database::getInstance();

        foreach (array_chunk($adressen, 500) as $paket) {
            $platzhalter = implode(',', array_fill(0, \count($paket), '?'));
            $zeilen = $db->prepare('SELECT nuLigaPersonId, LOWER(email1) AS e1, LOWER(email2) AS e2 FROM tl_wertungsportal_persons WHERE email1 IN ('.$platzhalter.') OR email2 IN ('.$platzhalter.')')
                ->execute(...array_merge($paket, $paket))
                ->fetchAllAssoc();

            foreach ($zeilen as $zeile) {
                foreach (array('e1', 'e2') as $spalte) {
                    $adresse = trim((string) $zeile[$spalte]);

                    if ('' !== $adresse && \in_array($adresse, $paket, true)) {
                        $ergebnis[$adresse][] = (string) $zeile['nuLigaPersonId'];
                    }
                }
            }
        }

        return $ergebnis;
    }

    /**
     * Gesamtpersonen zu Kennungen.
     *
     * G-Nummern SIND die Nummer der Gesamtperson und brauchen keine Abfrage;
     * ob es sie gibt, ist gleich — eine unbekannte Nummer wird nie gefragt.
     * NU-Nummern gehen über das Archiv.
     *
     * @param array<int,string> $kennungen NU- oder G-Nummern, leere werden übergangen
     *
     * @return array<string,int> Kennung => Nummer der Gesamtperson
     */
    private static function gesamtNachKennung(array $kennungen): array
    {
        $ergebnis = array();
        $nummern = array();

        foreach (array_filter($kennungen) as $kennung) {
            if ('G' === $kennung[0]) {
                $ergebnis[$kennung] = (int) substr($kennung, 1);
            } else {
                $nummern[] = $kennung;
            }
        }

        if ($nummern) {
            $archiv = Archiv::aus(\Contao\System::getContainer()->get(Verbindung::class));
            $ergebnis += $archiv ? $archiv->gesamtNachNuListe($nummern) : array();
        }

        return $ergebnis;
    }
}
