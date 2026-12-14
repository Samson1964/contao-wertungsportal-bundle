<?php

/*
 * DCA für tl_wertungsportal_persons_tournaments (Contao 4.13)
 *
 * Kindtabelle von tl_wertungsportal_persons (Turnierhistorie/Karteikarte).
 * Felddefinitionen gemäß DSB-Wertungsportal-API,
 * Endpunkt GET /dwz/persons/{id}/history, Array "entries":
 * https://schachde-apps.liga.nu/dsbwertungsportal/apidocs/resource_DSBPersonREST.html
 *
 * Aus dem Unter-Array "tournament" wird nur die uuid übernommen
 * (tournamentUuid); die Turnierdaten selbst liegen redundanzfrei in
 * tl_wertungsportal_tournaments. Die Felder des Unter-Arrays "player"
 * werden komplett übernommen.
 */

use Contao\DataContainer;
use Contao\DC_Table;

if (!function_exists('tl_wertungsportal_persons_tournaments_turnierende')) {
    /**
     * Formatiert das Enddatum eines Turniers für die Backend-Ausgabe.
     *
     * Die Turniertabelle speichert das Datum so, wie es die Schnittstelle
     * liefert („2025-08-31", Spalte varchar). Ausgegeben wird es im
     * Datumsformat der Contao-Einstellungen.
     *
     * Als Funktion statt als Methode einer Klasse, weil die Datei bei jedem
     * Laden der DCA eingebunden wird — die Prüfung auf function_exists()
     * verhindert die doppelte Deklaration, wenn Contao die DCA ein zweites
     * Mal lädt.
     *
     * @param string $datum Datum aus tl_wertungsportal_tournaments.enddate,
     *                      darf leer sein
     *
     * @return string Das formatierte Datum, unverändert der Wert, wenn er sich
     *                nicht lesen lässt, oder '' bei leerem Wert
     */
    function tl_wertungsportal_persons_tournaments_turnierende(string $datum): string
    {
        $datum = trim($datum);

        if ('' === $datum) {
            return '';
        }

        $zeit = strtotime($datum);

        if (false === $zeit) {
            return htmlspecialchars($datum);
        }

        return \Contao\Date::parse(\Contao\Config::get('dateFormat') ?: 'd.m.Y', $zeit);
    }
}

if (!function_exists('tl_wertungsportal_persons_tournaments_anzeige')) {
    /**
     * Baut ein reines Anzeigefeld des Bearbeitungsformulars mit Turnierdaten.
     *
     * Die Turnierhistorie speichert nur die UUID des Turniers; Name und Ende
     * stehen in tl_wertungsportal_tournaments und werden für die Anzeige von
     * dort gelesen (ein Datensatz je Formular, daher ohne Zwischenspeicher).
     * Das Feld hat keine Spalte, beim Speichern geschieht nichts.
     *
     * @param DataContainer $dc   Der Datencontainer des Formulars; aus
     *                            activeRecord kommt die Turnier-UUID
     * @param string        $feld 'tournamentLabel' (Turniername) oder
     *                            'tournamentEnddate' (Turnierende); bestimmt
     *                            auch die Beschriftung aus der Sprachdatei
     *
     * @return string HTML des Feldes im Markup eines w50-Widgets; „-“, wenn
     *                das Turnier fehlt oder der Wert leer ist
     */
    function tl_wertungsportal_persons_tournaments_anzeige(DataContainer $dc, string $feld): string
    {
        $wert = '';

        if (null !== $dc->activeRecord && $dc->activeRecord->tournamentUuid) {
            $tournament = \Schachbulle\ContaoWertungsportalBundle\Models\WertungsportalTournamentsModel::findByUuid((string) $dc->activeRecord->tournamentUuid);

            if (null !== $tournament) {
                $wert = 'tournamentEnddate' === $feld
                    ? tl_wertungsportal_persons_tournaments_turnierende((string) $tournament->enddate)
                    : htmlspecialchars((string) $tournament->label);
            }
        }

        $label = $GLOBALS['TL_LANG']['tl_wertungsportal_persons_tournaments'][$feld][0] ?? $feld;
        $hilfe = $GLOBALS['TL_LANG']['tl_wertungsportal_persons_tournaments'][$feld][1] ?? '';

        return '<div class="w50 widget"><h3><label>' . $label . '</label></h3><p style="margin:2px 0;padding:5px 0;">' . ('' !== $wert ? $wert : '-') . '</p>' . ('' !== $hilfe ? '<p class="tl_help tl_tip">' . $hilfe . '</p>' : '') . '</div>';
    }
}

$GLOBALS['TL_DCA']['tl_wertungsportal_persons_tournaments'] = [
    // Config
    'config' => [
        'dataContainer'     => DC_Table::class,
        'ptable'            => 'tl_wertungsportal_persons',
        'enableVersioning'  => true,
        'sql'               => [
            'keys' => [
                'id'             => 'primary',
                'pid'            => 'index',
                'tournamentUuid' => 'index',
            ],
        ],
    ],

    // List
    'list' => [
        'sorting' => [
            'mode'                  => DataContainer::MODE_PARENT,
            'fields'                => ['id'],
            'headerFields'          => ['lastname', 'firstname', 'birthyear', 'rating'],
            'disableGrouping'       => true, // Keine Zwischenüberschriften zwischen den Datensätzen
            'panelLayout'           => 'filter;search,limit',
            // Turniername und -ende stehen nur in tl_wertungsportal_tournaments und
            // werden je Zeile von dort gelesen. Das Ende steht vorn, damit sich die
            // Liste wie eine Karteikarte nach der Zeit lesen lässt.
            'child_record_callback' => static function (array $row)
            {
                $label = $row['tournamentUuid'];
                $ende = '';
                $tournament = \Schachbulle\ContaoWertungsportalBundle\Models\WertungsportalTournamentsModel::findByUuid($row['tournamentUuid']);

                if (null !== $tournament) {
                    $label = $tournament->label;
                    $ende = tl_wertungsportal_persons_tournaments_turnierende((string) $tournament->enddate);
                }

                return '<div class="tl_content_left">' . ('' !== $ende ? '<span class="wp-meta">' . $ende . '</span> ' : '') . $label . ' <span class="wp-meta">(DWZ ' . $row['ratingOld'] . ' &rarr; ' . $row['ratingNew'] . ', ' . $row['numberOfGames'] . ' Partien)</span></div>';
            },
        ],
        'global_operations' => [
            'all' => [
                'href'       => 'act=select',
                'class'      => 'header_edit_all',
                'attributes' => 'onclick="Backend.getScrollOffset()" accesskey="e"',
            ],
        ],
        'operations' => [
            'edit' => [
                'href' => 'act=edit',
                'icon' => 'edit.svg',
            ],
            'copy' => [
                'href' => 'act=copy',
                'icon' => 'copy.svg',
            ],
            'delete' => [
                'href'       => 'act=delete',
                'icon'       => 'delete.svg',
                'attributes' => 'onclick="if(!confirm(\'' . ($GLOBALS['TL_LANG']['MSC']['deleteConfirm'] ?? null) . '\'))return false;Backend.getScrollOffset()"',
            ],
            'toggle' => [
                'href'         => 'act=toggle&amp;field=published',
                'icon'         => 'visible.svg',
                'showInHeader' => true,
            ],
            'show' => [
                'href' => 'act=show',
                'icon' => 'show.svg',
            ],
        ],
    ],

    // Palettes
    'palettes' => [
        'default' => '{tournament_legend},tournamentLabel,tournamentEnddate,tournamentUuid;{player_legend},playerUuid,nuLigaPersonId,firstname,lastname,birthyear;{club_legend},vkz,memberNo,clubName;{dwz_legend},fideId,playerNo,eloPlayer,ratingOld,indexOld,ratingNew,indexNew,factorK,averageRatingCompetitors,wins,numberOfGames,winsExpected,tournamentPerformance;{publish_legend},published',
    ],

    // Fields
    'fields' => [
        'id' => [
            'sql' => 'int(10) unsigned NOT NULL auto_increment',
        ],
        'pid' => [
            'foreignKey' => 'tl_wertungsportal_persons.lastname',
            'sql'        => "int(10) unsigned NOT NULL default 0",
            'relation'   => ['type' => 'belongsTo', 'load' => 'lazy'],
        ],
        'tstamp' => [
            'sql' => "int(10) unsigned NOT NULL default 0",
        ],

        // UUID des Turniers (Referenz auf tl_wertungsportal_tournaments.uuid)
        'tournamentUuid' => [
            'exclude'   => true,
            'search'    => true,
            'inputType' => 'text',
            'eval'      => ['mandatory' => true, 'maxlength' => 36, 'tl_class' => 'w50'],
            'sql'       => "varchar(36) NOT NULL default ''",
        ],

        // Reine Anzeigefelder (keine Spalten): Name und Ende des Turniers aus
        // tl_wertungsportal_tournaments. Geändert werden sie dort, nicht hier.
        'tournamentLabel' => [
            'input_field_callback' => static function (DataContainer $dc)
            {
                return tl_wertungsportal_persons_tournaments_anzeige($dc, 'tournamentLabel');
            },
        ],
        'tournamentEnddate' => [
            'input_field_callback' => static function (DataContainer $dc)
            {
                return tl_wertungsportal_persons_tournaments_anzeige($dc, 'tournamentEnddate');
            },
        ],

        // Felder aus dem Unter-Array "player"
        'playerUuid' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['maxlength' => 36, 'tl_class' => 'w50'],
            'sql'       => "varchar(36) NOT NULL default ''",
        ],
        'nuLigaPersonId' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['maxlength' => 32, 'tl_class' => 'w50'],
            'sql'       => "varchar(32) NOT NULL default ''",
        ],
        'firstname' => [
            'exclude'   => true,
            'search'    => true,
            'inputType' => 'text',
            'eval'      => ['maxlength' => 255, 'tl_class' => 'w50'],
            'sql'       => "varchar(255) NOT NULL default ''",
        ],
        'lastname' => [
            'exclude'   => true,
            'search'    => true,
            'inputType' => 'text',
            'eval'      => ['maxlength' => 255, 'tl_class' => 'w50'],
            'sql'       => "varchar(255) NOT NULL default ''",
        ],
        'birthyear' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'maxlength' => 4, 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'vkz' => [
            'exclude'   => true,
            'filter'    => true,
            'inputType' => 'text',
            'eval'      => ['maxlength' => 16, 'tl_class' => 'w50'],
            'sql'       => "varchar(16) NOT NULL default ''",
        ],
        'memberNo' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['maxlength' => 32, 'tl_class' => 'w50'],
            'sql'       => "varchar(32) NOT NULL default ''",
        ],
        'clubName' => [
            'exclude'   => true,
            'search'    => true,
            'filter'    => true,
            'inputType' => 'text',
            'eval'      => ['maxlength' => 255, 'tl_class' => 'w50'],
            'sql'       => "varchar(255) NOT NULL default ''",
        ],
        'fideId' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'playerNo' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'eloPlayer' => [
            'exclude'   => true,
            'filter'    => true,
            'inputType' => 'checkbox',
            'eval'      => ['tl_class' => 'w50 m12'],
            'sql'       => "char(1) NOT NULL default ''",
        ],
        'ratingOld' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'indexOld' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'ratingNew' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'indexNew' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'factorK' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "double NOT NULL default 0",
        ],
        'averageRatingCompetitors' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'wins' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "double NOT NULL default 0",
        ],
        'numberOfGames' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "int(10) unsigned NOT NULL default 0",
        ],
        'winsExpected' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['rgxp' => 'digit', 'tl_class' => 'w50'],
            'sql'       => "double NOT NULL default 0",
        ],
        // Vorzeichenbehaftet — Begründung siehe tl_wertungsportal_tournaments_evaluation:
        // nu liefert negative Turnierleistungen, obwohl es sie nicht geben darf
        'tournamentPerformance' => [
            'exclude'   => true,
            'inputType' => 'text',
            'eval'      => ['tl_class' => 'w50'],
            'sql'       => "int(11) NOT NULL default 0",
        ],

        'published' => [
            'exclude'   => true,
            'filter'    => true,
            'toggle'    => true,
            'inputType' => 'checkbox',
            'eval'      => ['doNotCopy' => true, 'tl_class' => 'w50'],
            'sql'       => "char(1) NOT NULL default ''",
        ],
    ],
];
