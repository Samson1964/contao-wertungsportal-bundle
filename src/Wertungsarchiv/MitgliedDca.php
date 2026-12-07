<?php

declare(strict_types=1);

namespace Schachbulle\ContaoWertungsportalBundle\Wertungsarchiv;

/**
 * Rückrufe für die Wertungsarchiv-Felder in tl_member (ab 2.0.0).
 *
 * Contao legt die Klasse über System::importStatic() mit `new` an — sie
 * braucht deshalb einen Konstruktor ohne Pflichtparameter (hat keinen).
 */
class MitgliedDca
{
    /**
     * save_callback für tl_member.wertungsarchiv_kennung: prüft und
     * vereinheitlicht die Kennung des Kontos.
     *
     * Erlaubt sind eine NU-Nummer („NU1234567") und, für Spieler ohne
     * NU-Nummer, die Nummer der Gesamtperson aus der Adresse ihrer
     * Archiv-Karteikarte („G4711", Frank 07.12.2026). Leerzeichen fallen weg,
     * Kleinschrift wird groß. Ein leeres Feld ist erlaubt (dann ordnet die
     * E-Mail des Kontos zu). Ob es die Nummer im Archiv gibt, wird nicht
     * geprüft: Das Archiv kann abgeschaltet sein, und ein neuer Abzug kann sie
     * später nachliefern.
     *
     * @param mixed $wert eingegebener Wert
     *
     * @throws \RuntimeException bei einer Eingabe, die weder NU- noch G-Nummer
     *                           ist — Contao zeigt die Meldung am Feld
     *
     * @return string Kennung in Großschrift oder ''
     */
    public function kennung($wert): string
    {
        $wert = strtoupper(preg_replace('/\s+/', '', (string) $wert));

        if ('' !== $wert && 1 !== preg_match(Zugriff::MUSTER, $wert)) {
            throw new \RuntimeException($GLOBALS['TL_LANG']['tl_member']['wertungsarchiv_kennung_fehler'] ?? 'Bitte eine NU-Nummer (z. B. NU1234567) oder G-Nummer (z. B. G4711) eingeben.');
        }

        return $wert;
    }
}
