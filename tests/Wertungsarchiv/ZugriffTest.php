<?php

declare(strict_types=1);

namespace Schachbulle\ContaoWertungsportalBundle\Tests\Wertungsarchiv;

use PHPUnit\Framework\TestCase;
use Schachbulle\ContaoWertungsportalBundle\Wertungsarchiv\MitgliedDca;
use Schachbulle\ContaoWertungsportalBundle\Wertungsarchiv\Zugriff;

/**
 * Prüft die Freigaberegeln des Wertungsarchivs (Frank, 07.12.2026) ohne
 * Contao und Datenbank: Zugriff::entscheide(), Zugriff::kennung() und die
 * Feldprüfung MitgliedDca::kennung().
 */
class ZugriffTest extends TestCase
{
    /**
     * Ohne Grundschalter nie etwas, auch nicht die eigene Person.
     */
    public function testOhneGrundschalterNichts(): void
    {
        $this->assertFalse(Zugriff::entscheide(false, true, array(7), array(7 => true), 7));
    }

    /**
     * Grundschalter allein: nur die eigene Gesamtperson, eine freigegebene
     * fremde nicht.
     */
    public function testGrundschalterNurEigene(): void
    {
        $this->assertTrue(Zugriff::entscheide(true, false, array(7), array(), 7));
        $this->assertFalse(Zugriff::entscheide(true, false, array(7), array(9 => true), 9));
        $this->assertFalse(Zugriff::entscheide(true, false, array(), array(), 7));
    }

    /**
     * „Zugriff auf fremde": zusätzlich freigegebene, aber keine anderen.
     */
    public function testFremdeNurFreigegebene(): void
    {
        $this->assertTrue(Zugriff::entscheide(true, true, array(7), array(9 => true), 9));
        $this->assertTrue(Zugriff::entscheide(true, true, array(7), array(9 => true), 7));
        $this->assertFalse(Zugriff::entscheide(true, true, array(7), array(9 => true), 11));
    }

    /**
     * Ungültige Nummern der Gesamtperson ergeben nie Zugriff.
     */
    public function testUngueltigeNummer(): void
    {
        $this->assertFalse(Zugriff::entscheide(true, true, array(0), array(0 => true), 0));
        $this->assertFalse(Zugriff::entscheide(true, true, array(-1), array(), -1));
    }

    /**
     * Das Feld geht der E-Mail vor und wird vereinheitlicht.
     */
    public function testKennungAusFeld(): void
    {
        $this->assertSame('NU123', Zugriff::kennung(' nu123 ', array('NU999')));
        $this->assertSame('G4711', Zugriff::kennung('g4711', array('NU999')));
    }

    /**
     * Leeres Feld: E-Mail ordnet nur zu, wenn sie genau EINE NU-Nummer trifft;
     * doppelte Treffer derselben Nummer (E-Mail 1 und 2) zählen einmal.
     */
    public function testKennungAusEmail(): void
    {
        $this->assertSame('NU5', Zugriff::kennung('', array('NU5')));
        $this->assertSame('NU5', Zugriff::kennung('', array('NU5', 'NU5')));
        $this->assertSame('', Zugriff::kennung('', array('NU5', 'NU6')));
        $this->assertSame('', Zugriff::kennung('', array()));
        $this->assertSame('', Zugriff::kennung('', array('', '12345')));
    }

    /**
     * Ein ungültiger Feldinhalt fällt auf die E-Mail zurück.
     */
    public function testKennungUngueltigesFeld(): void
    {
        $this->assertSame('NU5', Zugriff::kennung('G0', array('NU5')));
        $this->assertSame('NU5', Zugriff::kennung('X123', array('NU5')));
    }

    /**
     * Die Feldprüfung im Backend: vereinheitlicht, leer erlaubt, alles
     * andere abgewiesen.
     */
    public function testFeldpruefung(): void
    {
        $dca = new MitgliedDca();
        $this->assertSame('NU4238714', $dca->kennung(' nu 4238714 '));
        $this->assertSame('G4711', $dca->kennung(' g4711'));
        $this->assertSame('', $dca->kennung(''));

        foreach (array('4238714', 'G', 'G0', 'G012', 'NU', 'NU12a', 'GNU1') as $falsch) {
            try {
                $dca->kennung($falsch);
                $this->fail('angenommen: '.$falsch);
            } catch (\RuntimeException $e) {
                $this->assertStringContainsString('NU', $e->getMessage());
            }
        }
    }
}
