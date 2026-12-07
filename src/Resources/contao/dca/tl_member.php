<?php

declare(strict_types=1);

use Contao\CoreBundle\DataContainer\PaletteManipulator;

/**
 * tl_member: Zugriff auf das Wertungsarchiv (ab 2.0.0).
 *
 * Die Ausgabe des Wertungsarchivs ist für Besucher abgeschaltet, solange es
 * erprobt wird (Frank Binding, 18.11.2026). Nur Mitglieder mit dem
 * Grundschalter sehen sie (Wertungsarchiv\Zugriff). Die Archivdaten von
 * Personen sieht ein Mitglied nur für sich selbst; mit „Zugriff auf fremde"
 * zusätzlich die derer, die ihre Daten freigegeben haben (Frank, 07.12.2026).
 * Die Felder sind nicht feEditable — gesetzt wird nur im Backend.
 *
 * tl_member stammt aus dem Kern und ist geladen, bevor diese Datei an der
 * Reihe ist — Palette und Selektoren können deshalb hier erweitert werden.
 */
$GLOBALS['TL_DCA']['tl_member']['fields']['wertungsarchiv'] = array
(
    'exclude'   => true,
    'filter'    => true,
    'inputType' => 'checkbox',
    'eval'      => array('submitOnChange' => true, 'tl_class' => 'w50 m12'),
    'sql'       => "char(1) NOT NULL default ''",
);

$GLOBALS['TL_DCA']['tl_member']['fields']['wertungsarchiv_kennung'] = array
(
    'exclude'       => true,
    'search'        => true,
    'inputType'     => 'text',
    'eval'          => array('maxlength' => 16, 'tl_class' => 'w50 clr'),
    'save_callback' => array(array(\Schachbulle\ContaoWertungsportalBundle\Wertungsarchiv\MitgliedDca::class, 'kennung')),
    'sql'           => "varchar(16) NOT NULL default ''",
);

$GLOBALS['TL_DCA']['tl_member']['fields']['wertungsarchiv_freigabe'] = array
(
    'exclude'   => true,
    'filter'    => true,
    'inputType' => 'checkbox',
    'eval'      => array('tl_class' => 'w50 clr m12'),
    'sql'       => "char(1) NOT NULL default ''",
);

$GLOBALS['TL_DCA']['tl_member']['fields']['wertungsarchiv_fremde'] = array
(
    'exclude'   => true,
    'filter'    => true,
    'inputType' => 'checkbox',
    'eval'      => array('tl_class' => 'w50 m12'),
    'sql'       => "char(1) NOT NULL default ''",
);

$GLOBALS['TL_DCA']['tl_member']['palettes']['__selector__'][] = 'wertungsarchiv';
$GLOBALS['TL_DCA']['tl_member']['subpalettes']['wertungsarchiv'] = 'wertungsarchiv_kennung,wertungsarchiv_freigabe,wertungsarchiv_fremde';

PaletteManipulator::create()
    ->addLegend('wertungsarchiv_legend', 'account_legend', PaletteManipulator::POSITION_AFTER)
    ->addField('wertungsarchiv', 'wertungsarchiv_legend', PaletteManipulator::POSITION_APPEND)
    ->applyToPalette('default', 'tl_member')
;
