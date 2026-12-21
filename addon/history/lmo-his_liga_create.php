<?php
/** Liga Manager Online 4
  *
  * This program is free software; you can redistribute it and/or
  * modify it under the terms of the GNU General Public License as
  * published by the Free Software Foundation; either version 2 of
  * the License, or (at your option) any later version.
  *
  * This program is distributed in the hope that it will be useful,
  * but WITHOUT ANY WARRANTY; without even the implied warranty of
  * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
  * General Public License for more details.
  *
  * REMOVING OR CHANGING THE COPYRIGHT NOTICES IS NOT ALLOWED!
  *
  * History Table Addon for LigaManager Online
  * Copyright (C) 2005 by Marcus Schug
  * langer77@gmx.de
  *
  * @author <a href="mailto:langer77@gmx.de">Marcus Schug</a>*
  * @version 1.0
  *
  * History:
  * 1.0: initial Release
  *
  *
  * Update: 30. July 2024
  * 1.5: New release for the LMO PHP8.
  * Customisations, updates installed, bugs removed and new functions added.
  *
  * Update: 21. December 2026
  * 1.6.0: Runs with current LMO/PHP 8 (syntax, fgetcsv, mkdir with FTP as fallback), checked parameters,
  * tie-break for all sort orders, CSV only recalculated when the league file is newer, HTML5/UTF-8,
  * clear messages for missing league/archive folder, responsive templates.
  * 1.7.0: New template history_modern; column header "Team" uses the correct language text.
  * 1.7.1: Teams with only one season in a league without minus points no longer show an empty minus-points and difference column.
  * 1.7.2: Minus points are calculated for leagues without minus points (3-point rule) like the LMO does it (including decisions at the green table, special and penalty points);
  * team seasons can be excluded (config/history/exclude.txt, e.g. Arminia Bielefeld 1971/72); the CSV files are recreated after the update.
  * 1.7.3: Template history_modern: title bar is as wide as the table when the table is scrolled horizontally.
  * 1.7.4: fgetcsv() with the escape parameter (PHP 8.4: no deprecation message in the error log).
  * 1.7.5: Central team table of the LMO (config/teams.php): the CSV files are also recreated when it changes, team names come from it.
  *
  * @author <a href="https://github.com/dwblmo">DwB</a> and <a href="https://github.com/henshingly">Henshingly</a>
  *
  */

// Without an existing league file nothing can be calculated; lmo-history.php then shows the message "league not found"
$liga = basename((string)$m_liga, '.l98');
if ($liga === '' || !is_file(PATH_TO_LMO . '/' . $dirliga . $liga . '.l98')) {
    return;
}
include_once PATH_TO_ADDONDIR . '/history/lmo-history_exclude.php';
// The CSV is only recalculated if the league file or this script is newer than the existing CSV (update of the addon)
$csvCurrent = PATH_TO_LMO . '/' . $diroutput . $liga . '.l98-tab.csv';
if (is_file($csvCurrent) && filemtime($csvCurrent) >= max(filemtime(PATH_TO_LMO . '/' . $dirliga . $liga . '.l98'), filemtime(__DIR__ . '/lmo-his_liga_create.php'), history_exclude_mtime())) {
    return;
}
$file = $liga . '.l98';
$action = "admin";
$array = array();
$deflang = "";
$deflang = isset($_POST["xdeflang"])?trim($_POST["xdeflang"]):$deflang;

require(PATH_TO_LMO . "/lmo-langload.php");
$defdateformat = "";

// Open league file
include PATH_TO_LMO . "/lmo-openfile.php";
include_once PATH_TO_ADDONDIR . "/history/lmo-history_exclude.php";

$fp = fopen(PATH_TO_LMO . '/' . $diroutput . basename($file) . '-tab.csv', "wb");      //Table CSV file
if ($st > 0) {
    $rounds = $wert;
    $act = $st;
}
else {
    $act = $stx;
}
for ($i1 = 0; $i1 < $anzsp; $i1 ++) {
    if (isset($goala[$act-1][$i1]) && $goala[$act-1][$i1] == "-1") $goala[$act-1][$i1] = "_";
    if (isset($goalb[$act-1][$i1]) && $goalb[$act-1][$i1] == "-1") $goalb[$act-1][$i1] = "_";
}

$endtab = $anzst;
include(PATH_TO_LMO . "/lmo-calctable.php");
// Minus points: for leagues without minus points (3-point rule) they are calculated like the LMO does it for leagues with
// minus points (points of the opponents, including decisions at the green table, special points and penalty points).
// The order of the table (and so the markings) stays as it is.
$negativHistory = $negativ;
if ($minus != 2) {
    $tab0History = $tab0;
    $minusHistory = $minus;
    $minus = 2;
    include(PATH_TO_LMO . "/lmo-calctable.php");
    $negativHistory = $negativ;
    $minus = $minusHistory;
    $tab0 = $tab0History;
}
for ($i1 = 0; $i1 < $anzsp; $i1 ++) {
    if (isset($goala[$act-1][$i1]) && $goala[$act-1][$i1] == "_") $goala[$act-1][$i1] = "-1";
    if (isset($goalb[$act-1][$i1]) && $goalb[$act-1][$i1] == "_") $goalb[$act-1][$i1] = "-1";
}
$x = 0;
$j = 1;
foreach ($tab0 as $y) {
    $x ++;
    $tabledata = explode('|', chunk_split($y, 8, "|"));

    // team not to be counted for this season (config/history/exclude.txt)
    if (history_excluded($file, $teams[$tabledata[4] - 50000000])) {
        continue;
    }

    fwrite($fp, $teams[$tabledata[4] - 50000000] . '|');                               //TeamLongName (long Teamname)
    fwrite($fp, $teamk[$tabledata[4] - 50000000] . '|');                               //TeamAbbrevation (short Teamname)
    fwrite($fp, applyFactor($punkte[$tabledata[4] - 50000000], $pointsfaktor) . '|');  //Points+
    fwrite($fp, applyFactor($negativHistory[$tabledata[4] - 50000000], $pointsfaktor));   //Points-
    fwrite($fp, '|');
    fwrite($fp, applyFactor($etore[$tabledata[4] - 50000000], $goalfaktor) . '|');     //Goals+
    fwrite($fp, applyFactor($atore[$tabledata[4] - 50000000], $goalfaktor) . '|');     //Goals-
    fwrite($fp, $spiele[$tabledata[4] - 50000000] . '|');                              //Games
    fwrite($fp, $siege[$tabledata[4] - 50000000] . '|');                               //Win
    fwrite($fp, $unent[$tabledata[4] - 50000000] . '|');                               //Draw
    fwrite($fp, $nieder[$tabledata[4] - 50000000] . '|');                              //Loss
    if (($tabledata[4] - 50000000) == $favteam) {                                      //Marking Fav Team
        fwrite($fp, "F");
    }
    if (($x == 1) && ($champ != 0)) {
        fwrite($fp, "M");
        $j = 2;
    }
    if (($x >= $j) && ($x < $j+$anzcl) && ($anzcl > 0)) {
        fwrite($fp, "C");
    }
    if (($x >= $j + $anzcl) && ($x < $j + $anzcl + $anzck) && ($anzck > 0)) {
        fwrite($fp, "Q");
    }
    if (($x >= $j + $anzcl + $anzck) && ($x < $j + $anzcl + $anzck + $anzuc) && ($anzuc > 0)) {
        fwrite($fp, "U");
    }
    if (($x <= $anzteams - $anzab) && ($x > $anzteams - $anzab - $anzar) && ($anzar > 0)) {
        fwrite($fp, "R");
    }
    if (($x <= $anzteams) && ($x > $anzteams - $anzab) && ($anzab > 0)) {
        fwrite($fp, "A");
    }
    fwrite($fp, '|' . $teamm[$tabledata[4] - 50000000]);                               //TeamShortName (Medium-length Name)
    fwrite($fp, "\n");
}
fclose($fp);
?>