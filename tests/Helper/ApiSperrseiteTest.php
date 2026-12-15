<?php

declare(strict_types=1);

namespace Schachbulle\ContaoWertungsportalBundle\Tests\Helper;

use PHPUnit\Framework\TestCase;
use Schachbulle\ContaoWertungsportalBundle\Helper\API;

/**
 * Prüft `API::istSperrseite()`: Die HTML-Sperrseite des Vorschaltdienstes
 * (Akamai, HTTP 403) weckt die Notreserve, ein 403 von nu selbst nicht.
 *
 * Anlass 15.12.2026: Alle Abfragen der DWZ-Liste kamen als „Access Denied"
 * zurück, Vereine, Spieler und Verbände blieben auf schachbund.de leer.
 */
class ApiSperrseiteTest extends TestCase
{
    /**
     * Die echte Sperrseite (gekürzt) als Rohtext mit HTTP 403 ist eine Sperre.
     */
    public function testAkamaiSperrseiteIstSperre(): void
    {
        $antwort = [
            'error'     => false,
            'http_code' => 403,
            'body'      => "<HTML><HEAD>\n<TITLE>Access Denied</TITLE>\n</HEAD><BODY>\n<H1>Access Denied</H1>\n"
                . "You don't have permission to access \"http&#58;&#47;&#47;schachde&#45;apps&#46;liga&#46;nu\" on this server.<P>\n"
                . "<P>https&#58;&#47;&#47;errors&#46;edgesuite&#46;net&#47;18&#46;f1173317</P>\n</BODY>\n</HTML>\n",
        ];

        $this->assertTrue(API::istSperrseite($antwort));
    }

    /**
     * Ein 403 mit JSON-Inhalt stammt von nu und bleibt ein gewöhnlicher Fehler.
     */
    public function testJsonAntwortMit403IstKeineSperre(): void
    {
        $this->assertFalse(API::istSperrseite(['error' => false, 'http_code' => 403, 'body' => ['message' => 'Forbidden']]));
    }

    /**
     * Andere Codes und Fehlformen lösen nichts aus.
     */
    public function testAndereAntwortenSindKeineSperre(): void
    {
        $this->assertFalse(API::istSperrseite(['error' => false, 'http_code' => 200, 'body' => '<html></html>']));
        $this->assertFalse(API::istSperrseite(['error' => false, 'http_code' => 404, 'body' => 'Not Found']));
        $this->assertFalse(API::istSperrseite(['error' => true, 'http_code' => 0, 'error_message' => 'cURL-Fehler']));
        $this->assertFalse(API::istSperrseite(null));
    }
}
