<?php

namespace Schachbulle\ContaoWertungsportalBundle\Classes;

/**
 * Baut aus der Deutschland-Datei des nu-Servers die Verbands-Archive:
 * laedt LV-0, reichert `spieler.csv` mit den FIDE-Daten aus
 * tl_wertungsportal_elo an, packt je Landesverband ein CSV-Zip und ein
 * DOS-Zip im alten Format des DeWIS-Servers (siehe `DosFormat`) ins
 * Jahresarchiv, kopiert die aktuellen Fassungen nach `export/csv/` und
 * `export/dos/` und pflegt die Dbafs.
 *
 * **Herkunft:** Bis 1.35.2 war das ein eigenstaendiges Skript unter
 * `src/Resources/public/Wertungsportal_Converter.php`, das der Hoster per Curl
 * ueber eine URL aufgerufen hat. Es band `system/initialize.php` ein — den Weg
 * gibt es in Contao 5 nicht mehr. Der Klassenrumpf ist unveraendert
 * uebernommen; angestossen wird er jetzt ueber `wertungsportal:converter`.
 *
 * Der frueher noetige Token-Schutz (`?key=`) entfaellt ersatzlos: Ein
 * Konsolenbefehl ist von aussen nicht erreichbar.
 *
 * **Anmeldung (ab 1.46.0):** Die Deutschland-Datei kommt ueber
 * `OAuth2Client::herunterladen()` mit dem Token der DWZ-Liste — nu schuetzt
 * auch die Zip-Downloads (siehe docs/zugang.md).
 *
 * ACHTUNG bei Aenderungen: Die Dateien des nu-Servers sind windows-1252-kodiert.
 * `writeReadme()` arbeitet deshalb bewusst byte-basiert ohne
 * Encoding-Umwandlung, und die CRLF-Zeilenenden bleiben erhalten.
 */
class Converter
{
	protected $zielpfad;
	protected $packpfad;
	protected $archivpfad;
	protected $exportpfad;
	protected $spieler = array();
	protected $vereine = array();
	protected $verbaende = array();
	protected $suchen = array();
	protected $ersetzen = array();
	protected $archive = array();

	/**
	 * Klasse initialisieren
	 */
	public function __construct()
	{
		$this->zielpfad = \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::projektpfad().'/files/wertungsportal/downloads/tmp/';
		if(!file_exists($this->zielpfad)) mkdir($this->zielpfad, 0777);
		$this->packpfad = \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::projektpfad().'/files/wertungsportal/downloads/raw/';
		if(!file_exists($this->packpfad)) mkdir($this->packpfad, 0777);
		$this->archivpfad = \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::projektpfad().'/files/wertungsportal/downloads/'.date('Y').'/';
		if(!file_exists($this->archivpfad)) mkdir($this->archivpfad, 0777);
		$this->exportpfad = \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::projektpfad().'/files/wertungsportal/downloads/export/';
		if(!file_exists($this->exportpfad)) mkdir($this->exportpfad, 0777);
		$this->suchen = array('Ü', 'Ö', 'Ä', 'ü', 'ö', 'ä', 'ß', 'ú', 'ó', 'á', 'é', 'à', 'ò');
		$this->ersetzen = array('Ue', 'Oe', 'Ae', 'ue', 'oe', 'ae', 'ss', 'u', 'o', 'a', 'e', 'a', 'o');
		
		// Zielpfade, Dateinamen und Optionen festlegen
		$this->archive = array
		(
			array('verband' => ''),
			array('verband' => '1'),
			array('verband' => '2'),
			array('verband' => '3'),
			array('verband' => '4'),
			array('verband' => '5'),
			array('verband' => '6'),
			array('verband' => '7'),
			array('verband' => '8'),
			array('verband' => '9'),
			array('verband' => 'A'),
			array('verband' => 'B'),
			array('verband' => 'C'),
			array('verband' => 'D'),
			array('verband' => 'E'),
			array('verband' => 'F'),
			array('verband' => 'G'),
			array('verband' => 'H'),
			array('verband' => 'L'),
			array('verband' => 'M')
		);
	}

	public function run()
	{
		// Download der CSV-Datei Deutschland vom nu-Server
		$url = \Schachbulle\ContaoWertungsportalBundle\Helper\OAuth2Client::downloadAdresse('LV-0-dwzliste.zip');
		$datum = date('Ymd');

		$link_array = pathinfo($url);
		$dateiname = $link_array['filename'];
		$suffix = $link_array['extension'];

		// Datei laden - mit Statuscheck, Zip-Prüfung und Wiederholungen
		echo "Lade $url<br>\n";
		$zieldatei = $this->zielpfad.$dateiname.'_'.$datum.'.'.$suffix;
		echo "Schreibe $zieldatei<br>\n";
		$ergebnis = \Schachbulle\ContaoWertungsportalBundle\Helper\OAuth2Client::herunterladen($url, $zieldatei);

		if(!$ergebnis['success'])
		{
			echo 'FEHLER: Download fehlgeschlagen ('.$ergebnis['error'].'), Abbruch<br>'."\n";

			return 1;
		}

		if($ergebnis['versuche'] > 1) echo 'OK nach '.$ergebnis['versuche'].' Versuchen<br>'."\n";
		echo "Entpacke $zieldatei<br>\n";

		$zip = new \ZipArchive;
		$res = $zip->open($zieldatei);
		if($res === true)
		{
			$zip->extractTo($this->zielpfad); // wohin soll es entpackt werden
			$zip->close();
			echo "OK<br>\n";

			// CSV-Dateien einlesen
			$this->spieler = self::readCSV('spieler.csv');
			$this->verbaende = self::readCSV('verbaende.csv');
			$this->vereine = self::readCSV('vereine.csv');

			// Gesperrte Spieler entfernen, BEVOR irgendetwas geschrieben wird
			self::entferneGesperrte();

			// Spieler bearbeiten
			self::modifySpieler();

			// Ab dem Stichtag ohne Geburtsjahr — erst nach modifySpieler(),
			// damit das Abgleichprotokoll Abweichungen zur FIDE weiter nennt
			self::ohneGeburtsjahr(time());

			// Dateien schreiben und packen
			foreach($this->archive as $archiv)
			{
				self::Packer($archiv['verband']);
			}

			// Verzeichnisse aufräumen
			unlink($this->zielpfad.'spieler.csv');
			unlink($this->zielpfad.'vereine.csv');
			unlink($this->zielpfad.'verbaende.csv');
			unlink($this->zielpfad.'README.txt');
			unlink($this->packpfad.'spieler.csv');
			unlink($this->packpfad.'vereine.csv');
			unlink($this->packpfad.'verbaende.csv');
			unlink($this->packpfad.'README.txt');
			
			// Kopien der Dateien im Exportverzeichnis anlegen — je Format ein
			// eigener Ordner, so wie es der DeWIS-Server gehalten hat
			$csvpfad = $this->exportpfad.'csv/';
			if(!file_exists($csvpfad)) mkdir($csvpfad, 0777);
			$dospfad = $this->exportpfad.'dos/';
			if(!file_exists($dospfad)) mkdir($dospfad, 0777);

			foreach($this->archive as $item)
			{
				// Pfade anlegen
				if($item['verband'])
				{
					// Mitgliedsverband: CSV und DOS liegen im selben Jahresordner
					$ordner = $this->archivpfad.'lv'.strtolower($item['verband']).'/';
					$kopien = array
					(
						array($ordner.'LV-'.$item['verband'].'-csv_'.date('Ymd').'.zip', $csvpfad.'LV-'.$item['verband'].'-csv.zip'),
						array($ordner.'LV-'.$item['verband'].'-dos_'.date('Ymd').'.zip', $dospfad.'LV-'.$item['verband'].'-dos.zip'),
					);
				}
				else
				{
					// $verband ist leer, also DSB — dort trennt schon das
					// Jahresarchiv nach Format
					$kopien = array
					(
						array($this->archivpfad.'csv/LV-0-csv_'.date('Ymd').'.zip', $csvpfad.'LV-0-csv.zip'),
						array($this->archivpfad.'dos/LV-0-dos_'.date('Ymd').'.zip', $dospfad.'LV-0-dos.zip'),
					);
				}

				foreach($kopien as $kopie)
				{
					list($quelle, $ziel) = $kopie;

					// Fehlt eine Fassung, wird sie übersprungen statt eine
					// alte Kopie stehenzulassen oder abzubrechen
					if(!is_file($quelle))
					{
						echo "FEHLT: $quelle<br>\n";
						continue;
					}

					echo "Kopiere $quelle => $ziel<br>";
					copy($quelle, $ziel);
				}
			}
			
		}
		else
		{
			echo 'FEHLER: Zip-Archiv konnte nicht entpackt werden<br>'."\n";

			return 1;
		}

		// Rückgabewert ergänzt beim Herauslösen aus dem alten Skript (wie im
		// Downloader): 0 heißt durchgelaufen, 1 abgebrochen. Der Konsolenbefehl
		// braucht ihn, damit ein Cronjob einen Fehlschlag überhaupt bemerkt
		return 0;
	}

	public function Packer($verband)
	{
		// Pfade anlegen
		if($verband)
		{
			// Mitgliedsverband
			$csvpfad = $this->archivpfad.'lv'.strtolower($verband).'/';
			if(!file_exists($csvpfad)) mkdir($csvpfad, 0777);
			
		}
		else
		{
			// $verband ist leer, also DSB
			$csvpfad = $this->archivpfad.'csv/';
			if(!file_exists($csvpfad)) mkdir($csvpfad, 0777);
		}
	
		// spieler.csv schreiben
		$fp_csv = fopen($this->packpfad.'spieler.csv', 'w');
		$zeile = 0; $anzahl = 0;
		foreach($this->spieler as $item)
		{
			$zeile++;
			if($zeile == 1) 
			{
				fputcsv($fp_csv,$item); // 1. Zeile immer, nur nicht bei SQL
			}
			elseif($verband && $verband == substr($item[1], 0, 1))
			{
				fputcsv($fp_csv,$item); // Nur diesen Verband speichern
				$anzahl++;
			}
			elseif($verband == '') 
			{
				fputcsv($fp_csv,$item); // DSB immer alle Datensätze
			}
		}
		fclose($fp_csv);
		if($verband) $spieleranzahl = $anzahl;
		else $spieleranzahl = $zeile - 1;

		// vereine.csv schreiben
		$fp_csv = fopen($this->packpfad.'vereine.csv', 'w');
		$zeile = 0; $anzahl = 0;
		foreach($this->vereine as $item)
		{
			$zeile++;
			if($zeile == 1) 
			{
				fputcsv($fp_csv,$item); // 1. Zeile immer, nur nicht bei SQL
			}
			elseif($verband && $verband == substr($item[1], 0, 1))
			{
				fputcsv($fp_csv,$item); // Nur diesen Verband speichern
				$anzahl++;
			}
			elseif($verband == '') 
			{
				fputcsv($fp_csv,$item); // DSB immer alle Datensätze
			}
		}
		fclose($fp_csv);
		if($verband) $vereinsanzahl = $anzahl;
		else $vereinsanzahl = $zeile - 1;

		// verbaende.csv schreiben
		$fp_csv = fopen($this->packpfad.'verbaende.csv', 'w');
		$zeile = 0; $anzahl = 0;
		foreach($this->verbaende as $item)
		{
			$zeile++;
			if($zeile == 1) 
			{
				fputcsv($fp_csv,$item); // 1. Zeile immer, nur nicht bei SQL
			}
			elseif($verband && $verband == substr($item[1], 0, 1))
			{
				fputcsv($fp_csv,$item); // Nur diesen Verband speichern
				$anzahl++;
			}
			elseif($verband == '') 
			{
				fputcsv($fp_csv,$item); // DSB immer alle Datensätze
			}
		}
		fclose($fp_csv);

		// README-Datei mit angepasster Überschrift ins Packverzeichnis schreiben
		self::writeReadme($verband, $spieleranzahl, $vereinsanzahl);

		// --------------------------------------------------------------------
		// CSV-Dateien packen
		// --------------------------------------------------------------------
		$files = array
		(
			$this->packpfad.'spieler.csv',
			$this->packpfad.'vereine.csv',
			$this->packpfad.'verbaende.csv',
			$this->packpfad.'README.txt'
		);
		$zip = new \ZipArchive;

		if($verband) 
		{
			$ziel = $csvpfad.'LV-'.$verband.'-csv_'.date('Ymd').'.zip';
			$datei = 'LV-'.$verband.'-csv_'.date('Ymd').'.zip';
		}
		else 
		{
			$ziel = $csvpfad.'LV-0-csv_'.date('Ymd').'.zip';
			$datei = 'LV-0-csv_'.date('Ymd').'.zip';
		}

		if($zip->open($ziel,\ZipArchive::CREATE))
		{
			foreach($files as $file)
			{
				$zip->addFile(realpath($file), str_replace($this->packpfad, '', $file));
			}
			$zip->close();
			// Datei in Dateiverwaltung eintragen
			$pfad = substr(str_replace(\Schachbulle\ContaoWertungsportalBundle\Helper\Helper::projektpfad(), '', $csvpfad), 1);
			self::writeDbafs($pfad, $datei);
		}

		// Dieselben Daten noch einmal im alten DOS-Format des DeWIS-Servers
		self::packeDos($verband);
	}

	/**
	 * Packt die DOS-Fassung eines Verbandsarchivs — im alten Format des
	 * DeWIS-Servers.
	 *
	 * Grundlage sind die Dateien, die Packer() gerade für diesen Verband ins
	 * Packverzeichnis geschrieben hat: `spieler.csv`, `vereine.csv`,
	 * `verbaende.csv` und `README.txt`. Daraus entstehen `SPIELER.TXT`,
	 * `VEREINE.TXT`, `VERBAENDE.TXT` und `README.TXT` — ohne Kopfzeile, durch
	 * „|" getrennt, in der Codepage 850, Zeilenende CRLF. Den Aufbau regelt
	 * `DosFormat`, beschrieben ist er in `docs/dwz-dateien.md`.
	 *
	 * **Bis 1.43.3** stand im DOS-Archiv eine Kopie der CSV-Dateien, nur in die
	 * Codepage 850 gewandelt. Frank hat das am 15.09.2026 zurückgenommen: Wer
	 * die DOS-Dateien einliest, erwartet das Format des DeWIS-Servers
	 * (Vorlage `LV-0-dos_20240627.zip`), mit der nu-ID an Stelle der
	 * MIVIS/DeWIS-Kennung.
	 *
	 * Die Dateien entstehen im Speicher und gehen per `addFromString()` ins
	 * Archiv — es bleiben keine Zwischendateien liegen. Ein schon vorhandenes
	 * Archiv desselben Tages wird ersetzt (`OVERWRITE`): Sonst lägen nach einem
	 * zweiten Lauf am Tag des Deploys die alten CSV-Einträge neben den neuen
	 * Dateien.
	 *
	 * **Ablageort:** Für einen Landesverband liegt das Archiv im selben Ordner
	 * wie die CSV-Fassung (`lv<x>/`), für den DSB in einem eigenen Ordner `dos/`
	 * neben `csv/` — so, wie es der DeWIS-Server gehalten hat.
	 *
	 * Fehlt in einer CSV-Datei eine gebrauchte Spalte, entsteht für diesen
	 * Verband kein DOS-Archiv, und die Meldung nennt die Spalte. Ein Archiv mit
	 * verrutschten Feldern wäre schlimmer als keines.
	 *
	 * @param string $verband Kennbuchstabe des Landesverbands, leer für den DSB
	 *
	 * @return void
	 */
	public function packeDos($verband)
	{
		// Zielordner festlegen
		if($verband)
		{
			$dospfad = $this->archivpfad.'lv'.strtolower($verband).'/';
			$datei = 'LV-'.$verband.'-dos_'.date('Ymd').'.zip';
		}
		else
		{
			$dospfad = $this->archivpfad.'dos/';
			$datei = 'LV-0-dos_'.date('Ymd').'.zip';
		}

		if(!file_exists($dospfad)) mkdir($dospfad, 0777, true);

		try
		{
			$spielerTxt = DosFormat::spielerTxt(self::leseCsvDatei($this->packpfad.'spieler.csv'));
			$vereineTxt = DosFormat::vereineTxt(self::leseCsvDatei($this->packpfad.'vereine.csv'));

			// Die README zählt wie die Vorlage die Zeilen der beiden Dateien
			$inhalt = array
			(
				'SPIELER.TXT'   => $spielerTxt,
				'VEREINE.TXT'   => $vereineTxt,
				'VERBAENDE.TXT' => DosFormat::verbaendeTxt(self::leseCsvDatei($this->packpfad.'verbaende.csv')),
				'README.TXT'    => DosFormat::readme((string) @file_get_contents($this->packpfad.'README.txt'), substr_count($spielerTxt, "\r\n"), substr_count($vereineTxt, "\r\n")),
			);
		}
		catch(\RuntimeException $e)
		{
			echo 'FEHLER: DOS-Archiv fuer Verband '.($verband ? $verband : '0').' nicht erzeugt: '.$e->getMessage()."<br>\n";

			return;
		}

		$zip = new \ZipArchive;

		// ZipArchive::open() liefert im Fehlerfall eine Zahl, die ebenfalls
		// als wahr gilt — deshalb der strenge Vergleich
		if($zip->open($dospfad.$datei, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true)
		{
			foreach($inhalt as $name => $daten)
			{
				$zip->addFromString($name, $daten);
			}
			$zip->close();

			// Datei in Dateiverwaltung eintragen
			$pfad = substr(str_replace(\Schachbulle\ContaoWertungsportalBundle\Helper\Helper::projektpfad(), '', $dospfad), 1);
			self::writeDbafs($pfad, $datei);
		}
		else
		{
			echo 'FEHLER: '.$dospfad.$datei." nicht beschreibbar<br>\n";
		}
	}

	/**
	 * Liest eine CSV-Datei vollständig ein.
	 *
	 * Anders als readCSV() mit vollem Pfad und ohne Längengrenze je Zeile. Die
	 * Zeichen für Trenner, Einfassung und Escape sind die Vorgaben von
	 * `fputcsv()`, mit dem Packer() schreibt; sie werden ausdrücklich
	 * übergeben, weil PHP 8.4 sonst eine Abkündigung meldet.
	 *
	 * @param string $pfad Vollständiger Pfad der Datei
	 *
	 * @return array Zeilen samt Kopfzeile, wie `fgetcsv()` sie liefert; leer,
	 *               wenn die Datei fehlt oder nicht lesbar ist
	 */
	protected function leseCsvDatei($pfad)
	{
		$zeilen = array();
		$fp = is_file($pfad) ? fopen($pfad, 'rb') : false;

		if($fp === false) return $zeilen;

		while(($z = fgetcsv($fp, 0, ',', '"', '\\')) !== false)
		{
			$zeilen[] = $z;
		}

		fclose($fp);

		return $zeilen;
	}

	/**
	 * Funktion writeReadme
	 * Schreibt die README.txt für das Packverzeichnis. Vorlage ist die
	 * README.txt aus dem Gesamtdeutschland-Download; für Mitgliedsverbände
	 * werden die Überschrift (Landesverband) und die Spieler-/Vereinszahlen
	 * an den jeweiligen Verband angepasst. Für LV-0 (Verband leer) wird die
	 * Vorlage unverändert übernommen.
	 *
	 * @param string $verband        Verbandskennung (1-9, A-H, L, M) oder leer für DSB
	 * @param int    $spieleranzahl  Anzahl der Spieler in der gepackten spieler.csv
	 * @param int    $vereinsanzahl  Anzahl der Vereine in der gepackten vereine.csv
	 */
	public function writeReadme($verband, $spieleranzahl, $vereinsanzahl)
	{
		$quelle = $this->zielpfad.'README.txt';
		$ziel = $this->packpfad.'README.txt';

		$inhalt = file_get_contents($quelle);

		if($inhalt === false)
		{
			echo "Fehler beim Lesen der Datei $quelle.<br>\n";
			return;
		}

		if($verband)
		{
			// Verbandsname aus verbaende.csv ermitteln (oberste Ebene: Verbandnummer X00)
			$verbandsname = '';

			foreach($this->verbaende as $item)
			{
				if($item[0] == $verband.'00')
				{
					$verbandsname = $item[3];
					break;
				}
			}

			// Überschrift ersetzen: "Landesverband: 0 - Deutschland" => z.B. "Landesverband: 3 - Berlin"
			// [^\r\n] statt Punkt, damit die Windows-Zeilenenden (CRLF) erhalten bleiben
			$inhalt = preg_replace('/^Landesverband:[^\r\n]*/m', 'Landesverband: '.$verband.($verbandsname !== '' ? ' - '.$verbandsname : ''), $inhalt, 1);

			// Spieler- und Vereinszahlen an den Verband anpassen (Zahlenformat wie in der Vorlage: 94,787)
			$inhalt = preg_replace('/ - [\d,.]+ Spieler in [\d,.]+ Vereinen/', ' - '.number_format($spieleranzahl, 0, '.', ',').' Spieler in '.number_format($vereinsanzahl, 0, '.', ',').' Vereinen', $inhalt, 1);
		}

		if(file_put_contents($ziel, $inhalt) !== false)
		{
			echo 'README.txt fuer Verband '.($verband !== '' ? $verband : '0').' geschrieben<br>'."\n";
		}
		else
		{
			echo "Fehler beim Schreiben der Datei $ziel.<br>\n";
		}
	}

	public function readCSV($datei)
	{
		$arr = array();
		if(($fp = fopen($this->zielpfad.$datei, "r")) !== FALSE)
		{
			while(($data = fgetcsv($fp, 1000, ',')) !== FALSE)
			{
				$arr[] = $data;
			}
			fclose($fp);
		}
		return $arr;
	}

	/**
	 * Entfernt gesperrte Spieler aus der eingelesenen spieler.csv.
	 *
	 * Wer auf der Blacklist steht (tl_wertungsportal_persons.blocked), hat der
	 * Veröffentlichung widersprochen. Im Frontend lassen die Listen solche
	 * Zeilen weg — für die Exportdateien galt das bisher NICHT: Sie kamen
	 * unverändert von nu und wurden nur um FIDE-Daten ergänzt.
	 *
	 * Gefiltert wird über Spalte 0 der CSV („ID", z. B. NU4073762). Sie
	 * entspricht eins zu eins der Spalte nuLigaPersonId, unter der die Sperre
	 * geführt wird — es ist keine Umrechnung nötig.
	 *
	 * Ein gesperrter Spieler kann mehrfach vorkommen (eine Zeile je
	 * Mitgliedschaft); alle seine Zeilen fallen weg. Die Spielerzahlen in den
	 * README-Dateien der Pakete ergeben sich anschließend von selbst, weil der
	 * Packer die verbliebenen Zeilen zählt.
	 *
	 * Aufzurufen VOR modifySpieler() und dem Packen, damit gesperrte Spieler
	 * auch nicht im FIDE-Abgleichprotokoll auftauchen.
	 *
	 * @return int Zahl der entfernten Zeilen
	 */
	public function entferneGesperrte()
	{
		$gesperrt = \Schachbulle\ContaoWertungsportalBundle\Helper\Helper::alleGesperrten();

		if(!count($gesperrt))
		{
			echo "Blacklist: keine gesperrten Spieler<br>\n";

			return 0;
		}

		$behalten = array();
		$entfernt = 0;

		foreach($this->spieler as $zeile => $item)
		{
			// Kopfzeile bleibt in jedem Fall stehen
			if($zeile == 0)
			{
				$behalten[] = $item;
				continue;
			}

			if(isset($gesperrt[(string) ($item[0] ?? '')]))
			{
				$entfernt++;
				continue;
			}

			$behalten[] = $item;
		}

		$this->spieler = $behalten;

		echo 'Blacklist: '.$entfernt.' Zeile(n) von '.count($gesperrt)." gesperrten Spielern entfernt<br>\n";

		return $entfernt;
	}

	/**
	 * Leert ab dem 01.01.2027 die Spalte „Geburtsjahr" der spieler.csv.
	 *
	 * Gilt für alles, was der Converter daraus packt: die CSV-Archive und —
	 * weil packeDos() die gepackte spieler.csv liest — auch Feld 8 der
	 * SPIELER.TXT in den DOS-Archiven. Die Spalte bleibt stehen (Frank,
	 * TODO vom 07.12.2026); Regel und Stichtag in Helper\Geburtsjahr.
	 *
	 * Die Spalte wird über ihre Überschrift gesucht. Fehlt sie, meldet der
	 * Lauf das und läßt die Daten unverändert.
	 *
	 * @param int $zeit Stand des Laufs als Unix-Zeitstempel
	 *
	 * @return bool true, wenn die Spalte geleert wurde
	 */
	public function ohneGeburtsjahr($zeit)
	{
		if(\Schachbulle\ContaoWertungsportalBundle\Helper\Geburtsjahr::erlaubt((int) $zeit))
		{
			return false;
		}

		if(null === \Schachbulle\ContaoWertungsportalBundle\Helper\Geburtsjahr::spaltennummer($this->spieler[0] ?? array()))
		{
			echo "WARNUNG: Spalte Geburtsjahr nicht gefunden, nichts geleert<br>\n";

			return false;
		}

		$this->spieler = \Schachbulle\ContaoWertungsportalBundle\Helper\Geburtsjahr::leereSpalte($this->spieler);
		echo "Geburtsjahr geleert (ab ".\Schachbulle\ContaoWertungsportalBundle\Helper\Geburtsjahr::STICHTAG.")<br>\n";

		return true;
	}

	public function modifySpieler()
	{
		// Logdatei anlegen
		$fp = fopen($this->packpfad.'log_'.date('Ymd').'.txt', 'w');
		// Spieler-Array anhand Datenbanktabelle elo modifizieren, Abweichungen bei Name und Geschlecht loggen
		for($x = 1; $x < count($this->spieler); $x++)
		{
			$objPlayer = \Contao\Database::getInstance()->prepare("SELECT * FROM tl_wertungsportal_elo WHERE fideid = ?")
			                                     ->execute($this->spieler[$x][13]);
			$ungleich = array();
			if($objPlayer->numRows)
			{
				$differenzen = self::compareSpieler($x, $this->spieler[$x], $objPlayer);
				if(count($differenzen))
				{
					fputs($fp, $this->spieler[$x][4]."\n");
					foreach($differenzen as $item)
					{
						fputs($fp, '- '.$item."\n");
					}
					fputs($fp, "\n");
				}
			}
		}
		fclose($fp);
	}

	/**
	 * Funktion compareSpieler
	 * Spielerdaten von DeWIS und FIDE miteinander vergleichen und loggen
	 */
	public function compareSpieler($index, $spieler, $objPlayer)
	{
		$ungleich = array();

		// ==========================
		// Name vergleichen
		// ==========================
		// mb_convert_encoding statt utf8_encode: Die Funktion ist seit PHP 8.2
		// abgekündigt und fällt in PHP 9 weg. Der Aufruf hier macht dasselbe —
		// die Dateien des nu-Servers sind ISO-8859-1/windows-1252-kodiert, der
		// Vergleichsname aus der Elo-Tabelle ist UTF-8
		$dsbname = str_replace($this->suchen, $this->ersetzen, mb_convert_encoding($spieler[4], 'UTF-8', 'ISO-8859-1'));
		$fidename = $objPlayer->surname.','.$objPlayer->prename;
		// Komma am Ende entfernen
		if(substr($fidename, -1) == ',') $fidename = substr($fidename, 0, -1);
		if($dsbname != $fidename)
		{
			$ungleich[] = 'Name: '.$dsbname.' => '.$fidename;
		}

		// ==========================
		// Geschlecht vergleichen
		// ==========================
		if($objPlayer->sex == 'F') $objPlayer->sex = 'W';
		if($spieler[5] != $objPlayer->sex)
		{
			$ungleich[] = 'Geschlecht: '.$spieler[5].' => '.$objPlayer->sex;
		}

		// ==========================
		// Geburtsjahr vergleichen
		// ==========================
		if($spieler[7] != $objPlayer->birthday)
		{
			$ungleich[] = 'Geburtsjahr: '.$spieler[7].' => '.$objPlayer->birthday;
		}

		// ==========================
		// Elo vergleichen und ggfs. ändern
		// ==========================
		if($spieler[11] != $objPlayer->rating)
		{
			$ungleich[] = 'FIDE-Elo: '.$spieler[11].' => '.$objPlayer->rating;
			$this->spieler[$index][11] = $objPlayer->rating;
		}

		// ==========================
		// Titel vergleichen und ggfs. ändern
		// ==========================
		if($spieler[12] != $objPlayer->title)
		{
			$ungleich[] = 'FIDE-Titel: '.$spieler[12].' => '.$objPlayer->title;
			$this->spieler[$index][12] = $objPlayer->title;
		}

		// ==========================
		// Land vergleichen und ggfs. ändern
		// ==========================
		if($spieler[14] != $objPlayer->country)
		{
			$ungleich[] = 'FIDE-Land: '.$spieler[14].' => '.$objPlayer->country;
			$this->spieler[$index][14] = $objPlayer->country;
		}

		return $ungleich;
	}

	/**
	 * Generiert den Datensatz in tl_files
	 * (copied from FormFileUpload.php)
	 *   
	 * @param string $strUploadFolder  ohne das Wurzelverzeichnis davor und ohne Schrägstrich am Ende
	 * @param string $filename
	 */
	protected function writeDbafs($strUploadFolder, $filename)
	{
		// Generate the DB entries
		$strFile = $strUploadFolder . '/' . $filename;
		$objFile = \Contao\FilesModel::findByPath($strFile);
		
		// Existing file is being replaced (see contao/core#4818)
		if ($objFile !== null)
		{
			$objFile->tstamp = time();
			$objFile->path   = $strFile;
			$objFile->hash   = md5_file(\Schachbulle\ContaoWertungsportalBundle\Helper\Helper::projektpfad() . '/' . $strFile);
			$objFile->save();
		}
		else
		{
			\Contao\Dbafs::addResource($strFile);
		}
		
		// Update the hash of the target folder
		\Contao\Dbafs::updateFolderHashes($strUploadFolder);
		
	}

}
