<?php

/**
 * Contao Open Source CMS
 *
 * Copyright (c) 2005-2016 Leo Feyer
 *
 * @package   Wertungsportal
 * @file      Verband
 * @author    Frank Binding
 * @license   GNU/LGPL
 * @copyright Frank Binding 2026
 *
 * Version 1.0 - 2026 - Frank Binding
 * --------------------------------------
 * Wertungsportal-Abfrage:
 * Ausgabe Verbandssuche / Ausgabe Verbandsliste
 *
 * Die Aufbereitung der API-Daten für die Templates übernehmen die
 * Helper-Klassen Verbandsnavigation und Verbandsrangliste.
 */

namespace Schachbulle\ContaoWertungsportalBundle\Classes;

class Verband extends \Contao\Module
{

	/**
	 * Template
	 * @var string
	 */
	protected $strTemplate = 'wertungsportal_verband';
	protected $subTemplate = 'wertungsportal_sub_verbandsuche';

	/**
	 * Display a wildcard in the back end
	 * @return string
	 */
	public function generate()
	{
		if (\Schachbulle\ContaoWertungsportalBundle\Helper\Helper::istBackend())
		{
			$objTemplate = new \Contao\BackendTemplate('be_wertungsportal');

			$objTemplate->wildcard = '### WERTUNGSPORTAL VERBAND ###';
			$objTemplate->title = $this->name;
			$objTemplate->id = $this->id;

			return $objTemplate->parse();
		}
		else
		{
			// FE-Modus: URL mit allen möglichen Parametern auflösen. Die
			// Verbandsseite hängt an verbaende/300.html — unter Contao 5 kommt
			// der Wert als auto_item (siehe Helper::urlParameter())
			\Contao\Input::setGet('zps', \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::urlParameter('zps')); // ZPS-Nummer des Verbands
			\Contao\Input::setGet('toplist', \Contao\Input::get('toplist')); // Top x bei Toplistenausgabe
			\Contao\Input::setGet('sex', \Contao\Input::get('sex')); // Geschlecht bei Toplistenausgabe
			\Contao\Input::setGet('age_from', \Contao\Input::get('age_from')); // Alter von bei Toplistenausgabe
			\Contao\Input::setGet('age_to', \Contao\Input::get('age_to')); // Alter bis bei Toplistenausgabe
			\Contao\Input::setGet('german', \Contao\Input::get('german')); // Nur deutsche Spieler
		}

		return parent::generate(); // Weitermachen mit dem Modul
	}

	/**
	 * Generate the module
	 */
	protected function compile()
	{
		global $objPage;

		// ZPS-Variable holen
		$zps = \Contao\Input::get('zps');
		if(!$zps) $zps = '000';
		// Listenvariablen holen und anpassen
		$toplist = \Contao\Input::get('toplist');
		if($toplist && $toplist > 1000) $toplist = 1000;
		$sex = \Contao\Input::get('sex');
		$age_from = \Contao\Input::get('age_from');
		$age_to = \Contao\Input::get('age_to');
		$german = \Contao\Input::get('german');

		$this->Template->hl = 'h1'; // Standard-Überschriftgröße
		$this->Template->shl = 'h2'; // Standard-Überschriftgröße 2
		$this->Template->navigation = $this->wertungsportal_ohneNavigation ? array() : \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::Navigation(); // Navigation ausgeben, im Modul abschaltbar
		$this->Template->zps = $zps; // Aktuelle ZPS-Nummer

		// Aktuelle Auswahl für die Vorbelegung des Formulars (auf der
		// Auswahlseite leer = Standardwerte, auf der Ergebnisseite die
		// tatsächlich angeforderten Werte)
		$this->Template->sel_toplist = $toplist;
		$this->Template->sel_sex = $sex;
		$this->Template->sel_german = $german;
		$this->Template->sel_age_from = $age_from;
		$this->Template->sel_age_to = $age_to;

		/*********************************************************
		 * Ausgabe Verbandszugehörigkeiten (übergeordnete)
		*/

		// Verbände/Vereine laden und Struktur aufbauen
		$result = \Schachbulle\ContaoWertungsportalBundle\Helper\API::Verbandsliste('00000');
		$navigation = new \Schachbulle\ContaoWertungsportalBundle\Helper\Verbandsnavigation($result, $zps);
		$verbaende = $navigation->Verbaende;

		$this->Template->verbaende = $verbaende;

		/*********************************************************
		 * Ausgabe Suchformular, wenn keine Toplistenausgabe angefordert wurde
		*/

		if(!$toplist)
		{
			$this->Template->searchform = true;
			// Formularanzeige: Seitentitel ändern. Ohne Verbandsliste (Schnitt-
			// stelle nicht erreichbar, kein Bestand) fehlt der Eintrag — dann
			// ohne Warnung ein neutraler Titel
			$verbandsname = $verbaende[$zps]['name'] ?? 'Unbekannter Verband';
			$objPage->pageTitle = 'DWZ-Listen '.$verbandsname;
			$this->Template->subHeadline = 'DWZ-Listen '.$verbandsname; // Unterüberschrift setzen
		}

		/*********************************************************
		 * Ausgabe Topliste des Verbandes
		*/

		if($zps && $toplist)
		{
			// Abfrageparameter einstellen
			$param = array
			(
				'funktion'    => 'Verbandsliste',
				'cachekey'    => $zps.'-'.$toplist.'-'.$sex.'-'.$age_from.'-'.$age_to.'-'.$german,
				'zps'         => $zps == '000' ? false : rtrim($zps, '0'), // Führt z.B. bei 100 sonst zu 0 Treffern, weil es keine Spieler mit ZPS 100xx in Baden gibt
				// (int) vor der Rechnung: $toplist kommt aus den Moduleinstellungen
				// und ist dort eine Zeichenkette. In PHP 7 rechnete "+" damit
				// stillschweigend, seit PHP 8 wirft ein nicht numerischer Wert
				// einen TypeError
				'limit'       => $german ? (int) $toplist + 500 : (int) $toplist + 50,
				'alter_von'   => $age_from ? (int)$age_from : '',
				'alter_bis'   => $age_to == 140 ? '' : (int)$age_to,
				'geschlecht'  => $sex == 'f' ? 'FEMALE' : ($sex == 'm' ? 'MALE' : ''),
			);
			$resultArr = \Schachbulle\ContaoWertungsportalBundle\Helper\API::autoQuery($param); // Abfrage ausführen

			/*********************************************************
			 * Verbandsname ermitteln
			*/
			// Kennziffer des Eintrags bei nu: für L00 (DBSB) und M00 (Schwalbe)
			// L0001/M0001, sonst die fünfstellige Fassung (ab 1.64.3; vorher
			// immer $zps.'00' — L0000 gibt es nicht, die Seite hieß dann
			// „Unbekannter Verband")
			$eintrag = \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::verbandseintrag($zps);
			$param = array
			(
				'funktion' => 'Vereinsname',
				'cachekey' => $eintrag,
				'zps'      => $eintrag
			);
			$resultVerein = \Schachbulle\ContaoWertungsportalBundle\Helper\API::autoQuery($param); // Abfrage ausführen
			// Wie in Verein.php: body kann eine Zeichenkette sein (HTML-Fehlerseite)
			$datenVerband = \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::datensaetze($resultVerein);
			// Rückfall auf den Namen aus der Verbandsnavigation (dieselbe Quelle
			// wie der Titel des Suchformulars), erst dann „Unbekannter Verband"
			$verbandsname = $zps == '000' ? 'Deutscher Schachbund' : (!empty($datenVerband[0]['clubName']) ? $datenVerband[0]['clubName'] : ($verbaende[$zps]['name'] ?? 'Unbekannter Verband'));

			/*********************************************************
			 * Rangliste für das Template aufbereiten
			*/

			$rangliste = new \Schachbulle\ContaoWertungsportalBundle\Helper\Verbandsrangliste($resultArr, $zps, $toplist, $german);

			// Seitentitel/Unterüberschrift generieren
			$titel = $verbandsname.' | Top '.$toplist.(($sex == 'm')?' männlich':(($sex == 'f')?' weiblich':'')).(($age_from) ? ' '.$age_from.' - '.$age_to.' Jahre' : (($age_to == 140) ? '' : ' '.$age_from.' - '.$age_to.' Jahre'));
			$objPage->pageTitle = $titel;

			$this->Template = new \Contao\FrontendTemplate('wertungsportal_verbandsliste');
			$this->Template->hl = 'h1'; // Standard-Überschriftgröße
			$this->Template->shl = 'h2'; // Standard-Überschriftgröße 2
			$this->Template->navigation = $this->wertungsportal_ohneNavigation ? array() : \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::Navigation(); // Navigation ausgeben, im Modul abschaltbar
			$this->Template->subHeadline = $titel;
			$this->Template->daten = $rangliste->Rangliste;

			// Zuständiger Wertungsreferent unter der Rangliste. Ist für den
			// Verband selbst niemand eingetragen, gilt der nächste darüber —
			// die Auskunft „wenden Sie sich an den Landesverband" ist immer
			// noch besser als gar keine
			$zustaendig = \Schachbulle\ContaoWertungsportalBundle\Helper\Referentenbaum::zustaendig($zps);
			$this->Template->referenten = $zustaendig;

			// Reklamation zur Rangliste — an die Referenten, die darunter stehen,
			// sonst an den DSB-Admin. Für den Versand die Klartextadresse, nicht
			// den verschleierten Link
			$empfaenger = array();

			foreach($zustaendig['referenten'] as $referent)
			{
				$empfaenger[] = array('name' => (string) ($referent['name'] ?? ''), 'email' => (string) ($referent['adresse'] ?? ''));
			}

			$this->Template->reklamation = \Schachbulle\ContaoWertungsportalBundle\Helper\Reklamation::link(\Schachbulle\ContaoWertungsportalBundle\Helper\Reklamation::fuerRangliste((string) $titel, (string) $zps, $empfaenger, (string) \Contao\Environment::get('uri')));
			$this->Template->fehler = $resultArr['error'] ? \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::apiFehler($resultArr) : false;
			$this->Template->verbaende = $verbaende;

			// Das Ergebnis-Template ist eine neue Instanz — die Werte für das
			// eingeklappte Formular hier erneut setzen (sonst steht es leer da)
			$this->Template->zps = $zps;
			$this->Template->sel_toplist = $toplist;
			$this->Template->sel_sex = $sex;
			$this->Template->sel_german = $german;
			$this->Template->sel_age_from = $age_from;
			$this->Template->sel_age_to = $age_to;
		}
	}

}
