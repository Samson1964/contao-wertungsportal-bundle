<?php

declare(strict_types=1);

namespace Schachbulle\ContaoWertungsportalBundle\Tests\Helper;

use PHPUnit\Framework\TestCase;

/**
 * Prüft die Kennziffer-Kette für Zuständigkeiten und den Eintrag eines
 * Verbandes bei nu (`Helper::vkzKette()`, `Helper::verbandseintrag()`).
 *
 * Anlass 1.64.3: Der Wertungsreferent des DBSB ist unter L0001 eingetragen
 * und erschien bei den Spielern aus L, nicht aber unter der Verbandsrangliste
 * /dwz-verbaende/L00 — dort hieß es „zuständig ist Deutscher Schachbund",
 * und der Titel lautete „Unbekannter Verband".
 *
 * `Helper` erbt von `Contao\Frontend`; ohne Contao wird die Elternklasse in
 * einem eigenen Prozess als leere Hülle angelegt. Geprüft werden nur reine
 * Zeichenkettenregeln.
 *
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class VkzKetteTest extends TestCase
{
	/**
	 * Legt die leere Elternklasse an, bevor `Helper` geladen wird.
	 */
	protected function setUp(): void
	{
		if (!class_exists('Contao\Frontend', false)) {
			eval('namespace Contao; abstract class Frontend {}');
		}
	}

	/**
	 * Gewöhnliche Verbände: unverändert gegenüber 1.53.0.
	 */
	public function testGewoehnlicheKette(): void
	{
		$helper = '\Schachbulle\ContaoWertungsportalBundle\Helper\Helper';

		$this->assertSame(array('10102', '10100', '10000', '00000'), $helper::vkzKette('10102'));
		$this->assertSame(array('27100', '27000', '20000', '00000'), $helper::vkzKette('27100'));
		$this->assertSame(array('30000', '00000'), $helper::vkzKette('300'));
		$this->assertSame(array('00000'), $helper::vkzKette('000'));
	}

	/**
	 * L00 und M00 finden den Eintrag L0001/M0001 vor dem DSB.
	 */
	public function testSonderverbaendeInDerKette(): void
	{
		$helper = '\Schachbulle\ContaoWertungsportalBundle\Helper\Helper';

		$this->assertSame(array('L0000', 'L0001', '00000'), $helper::vkzKette('L00'));
		$this->assertSame(array('M0000', 'M0001', '00000'), $helper::vkzKette('M00'));
		// Von unten (Spieler aus L) wie bisher
		$this->assertSame(array('L0001', 'L0000', '00000'), $helper::vkzKette('L0001'));
	}

	/**
	 * Kennziffer des Eintrags bei nu: für L00/M00 die Sonderfälle, sonst die
	 * fünfstellige Fassung — und vkzVoll() bleibt, wie es war.
	 */
	public function testVerbandseintrag(): void
	{
		$helper = '\Schachbulle\ContaoWertungsportalBundle\Helper\Helper';

		$this->assertSame('L0001', $helper::verbandseintrag('L00'));
		$this->assertSame('M0001', $helper::verbandseintrag('M0000'));
		$this->assertSame('10000', $helper::verbandseintrag('100'));
		$this->assertSame('00000', $helper::verbandseintrag('000'));
		$this->assertSame('K0000', $helper::verbandseintrag('K00'));
		$this->assertSame('L0000', $helper::vkzVoll('L00'));
	}
}
