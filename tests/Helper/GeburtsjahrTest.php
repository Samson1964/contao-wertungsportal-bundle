<?php

declare(strict_types=1);

namespace Schachbulle\ContaoWertungsportalBundle\Tests\Helper;

use PHPUnit\Framework\TestCase;
use Schachbulle\ContaoWertungsportalBundle\Helper\Geburtsjahr;

/**
 * Prüft die Regel „ab 01.01.2027 kein Geburtsjahr in den DWZ-Dateien"
 * (TODO vom 07.12.2026): Stichtag und Leeren der Spalte über ihre Überschrift.
 */
class GeburtsjahrTest extends TestCase
{
    /**
     * Der Stichtag selbst gehört schon zur neuen Regel, der Tag davor nicht.
     *
     * @return void
     */
    public function testStichtag(): void
    {
        $this->assertTrue(Geburtsjahr::erlaubt((int) mktime(23, 59, 59, 12, 31, 2026)));
        $this->assertFalse(Geburtsjahr::erlaubt((int) mktime(0, 0, 0, 1, 1, 2027)));
        $this->assertFalse(Geburtsjahr::erlaubt((int) mktime(12, 0, 0, 6, 15, 2030)));
        $this->assertTrue(Geburtsjahr::erlaubt((int) mktime(12, 0, 0, 12, 7, 2026)));
    }

    /**
     * Die Spalte wird über die Überschrift gefunden und in allen Datenzeilen
     * geleert; Kopfzeile und übrige Felder bleiben, wie sie sind.
     *
     * @return void
     */
    public function testLeereSpalteUeberUeberschrift(): void
    {
        $zeilen = [
            ['ID', 'ZPS', 'Name,Vorname', 'Geburtsjahr', 'DWZ'],
            ['NU4005017', 'C0505', 'Muster,Max', '1963', '1802'],
            ['NU4005018', 'C0505', 'Muster,Eva', '1965', ''],
        ];

        $neu = Geburtsjahr::leereSpalte($zeilen);

        $this->assertSame($zeilen[0], $neu[0]);
        $this->assertSame(['NU4005017', 'C0505', 'Muster,Max', '', '1802'], $neu[1]);
        $this->assertSame(['NU4005018', 'C0505', 'Muster,Eva', '', ''], $neu[2]);
    }

    /**
     * Steht die Spalte an anderer Stelle (nu hat schon Spalten ergänzt),
     * trifft es trotzdem die richtige; mit BOM vor der ersten Überschrift
     * ebenso.
     *
     * @return void
     */
    public function testSpalteAnAndererStelleUndMitBom(): void
    {
        $this->assertSame(0, Geburtsjahr::spaltennummer(["\xEF\xBB\xBFGeburtsjahr", 'ID']));
        $this->assertSame(7, Geburtsjahr::spaltennummer(['ID', 'ZPS', 'Mitgliedsnummer', 'Status', 'Name,Vorname', 'Geschlecht', 'Spielberechtigung', ' Geburtsjahr ']));
    }

    /**
     * Ohne Spalte „Geburtsjahr" bleibt alles unverändert; zu kurze Zeilen
     * werden nicht verlängert.
     *
     * @return void
     */
    public function testOhneSpalteUndKurzeZeilen(): void
    {
        $ohne = [['ID', 'Name'], ['NU1', 'A']];
        $this->assertSame($ohne, Geburtsjahr::leereSpalte($ohne));

        $kurz = [['ID', 'Name', 'Geburtsjahr'], ['NU1', 'A']];
        $this->assertSame($kurz, Geburtsjahr::leereSpalte($kurz));

        $this->assertSame([], Geburtsjahr::leereSpalte([]));
    }
}
