<?php

declare(strict_types=1);

namespace Schachbulle\ContaoWertungsportalBundle\Helper;

/**
 * Geburtsjahr in den DWZ-Dateien (ab 1.62.0).
 *
 * Ab dem 01.01.2027 tragen die Dateien, die das Bundle selbst erzeugt, kein
 * Geburtsjahr mehr (Frank Binding, TODO vom 07.12.2026): die CSV- und
 * DOS-Archive des Converters und die Swiss-Chess-Hintergrunddateien. Die
 * Spalte bzw. das Feld bleibt stehen, nur leer — Programme, die die Dateien
 * nach Spaltennummern lesen, laufen so weiter.
 *
 * Nicht betroffen: die Originalarchive von nu, die der Downloader unverändert
 * ablegt, und alle Dateien mit einem Stand vor dem Stichtag. Maßgeblich ist der
 * Stand der Datei (Tag des Laufs bzw. Datum der Quell-CSV), nicht der Tag, an
 * dem jemand sie herunterlädt.
 *
 * Ohne Contao nutzbar, damit die Regel in den Unit-Tests prüfbar ist.
 */
class Geburtsjahr
{
    /**
     * Erster Tag ohne Geburtsjahr, als JJJJ-MM-TT.
     */
    public const STICHTAG = '2027-01-01';

    /**
     * Überschrift der Spalte in der spieler.csv von nu.
     */
    public const SPALTE = 'Geburtsjahr';

    /**
     * Sagt, ob eine Datei mit diesem Stand noch ein Geburtsjahr tragen darf.
     *
     * @param int $zeit Unix-Zeitstempel des Stands; verglichen wird nur der
     *                  Kalendertag in der Zeitzone des Servers
     *
     * @return bool true vor dem Stichtag, false ab dem Stichtag
     */
    public static function erlaubt(int $zeit): bool
    {
        // Zeichenkettenvergleich JJJJ-MM-TT ist hier ein Datumsvergleich
        return date('Y-m-d', $zeit) < self::STICHTAG;
    }

    /**
     * Leert die Spalte „Geburtsjahr" in einer eingelesenen spieler.csv.
     *
     * Die Spalte wird über ihre Überschrift in der ersten Zeile gesucht, nicht
     * über eine feste Nummer — nu hat schon einmal Spalten ergänzt. Die
     * Kopfzeile bleibt unverändert, ebenso Zeilen, die zu kurz sind, um die
     * Spalte zu enthalten.
     *
     * @param array $zeilen Zeilen der CSV als Listen von Feldern, Kopfzeile
     *                      zuerst (so, wie fgetcsv() sie liefert)
     *
     * @return array die Zeilen mit leerer Geburtsjahr-Spalte; ohne eine solche
     *               Spalte unverändert
     */
    public static function leereSpalte(array $zeilen): array
    {
        $nummer = self::spaltennummer($zeilen[0] ?? []);

        if (null === $nummer) {
            return $zeilen;
        }

        foreach ($zeilen as $i => $felder) {
            if (0 === $i || !\is_array($felder) || !\array_key_exists($nummer, $felder)) {
                continue;
            }

            $zeilen[$i][$nummer] = '';
        }

        return $zeilen;
    }

    /**
     * Sucht die Nummer der Spalte „Geburtsjahr" in einer Kopfzeile.
     *
     * Ein Byte-Order-Mark vor der ersten Überschrift und Leerraum um die
     * Überschriften werden übergangen.
     *
     * @param array $kopf Felder der Kopfzeile
     *
     * @return int|null Nummer der Spalte (ab 0), oder null, wenn es sie nicht gibt
     */
    public static function spaltennummer(array $kopf): ?int
    {
        foreach ($kopf as $nummer => $ueberschrift) {
            $ueberschrift = trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $ueberschrift));

            if (self::SPALTE === $ueberschrift) {
                return (int) $nummer;
            }
        }

        return null;
    }
}
