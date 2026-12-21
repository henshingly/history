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

/*
 * Parameter checks: all values coming from the URL are validated before they are used for file access
 */

// Folder (relative to the league/output directory): only letters, digits, space, _ . - and / are allowed, no ".."
function history_safe_folder($folder, $default) {
    $folder = str_replace('\\', '/', (string)$folder);
    $parts = array();
    foreach (explode('/', $folder) as $part) {
        if ($part === '' || $part === '.') continue;
        if ($part === '..' || !preg_match('/^[\p{L}\p{N} _.\-]+$/u', $part)) return $default;
        $parts[] = $part;
    }
    return count($parts) > 0 ? implode('/', $parts) : $default;
}

// League file name: no path, allowed characters only; the extension .l98 is added if missing
function history_safe_file($file) {
    $file = basename(str_replace('\\', '/', (string)$file));
    if ($file === '' || !preg_match('/^[\p{L}\p{N} _.\-]+$/u', $file) || strpos($file, '..') !== false) return '';
    if (!preg_match('/\.l98$/i', $file)) $file .= '.l98';
    return $file;
}

// Template name: must exist in the template directory of the addon
function history_safe_template($template, $default = 'history') {
    $template = (string)$template;
    if (preg_match('/^[A-Za-z0-9_\-]+$/', $template) && is_file(PATH_TO_TEMPLATEDIR . '/history/' . $template . '.tpl.php')) {
        return $template;
    }
    return $default;
}

// Function for adding leagues
function add_saison(&$m_tabelle, $path, $l_file) {
    $l_tabelle = array();
    if (!is_file($path . $l_file . '-tab.csv')) return;
    $handle = fopen ($path . $l_file . '-tab.csv', "rb");
    if (!$handle) return;
    while (($data = fgetcsv($handle, 1000, '|', '"', '\\')) !== FALSE) {
        $l_tabelle[] = $data;
    }
    fclose ($handle);

    $l_anzteams = count($l_tabelle);
    for ($i = 0; $i < $l_anzteams; $i ++) {
        if (array_key_exists($l_tabelle[$i][0], $m_tabelle)) {
            $m_tabelle[$l_tabelle[$i][0]][2] = intval($m_tabelle[$l_tabelle[$i][0]][2]) + intval($l_tabelle[$i][2]);
            $m_tabelle[$l_tabelle[$i][0]][3] = intval($m_tabelle[$l_tabelle[$i][0]][3]) + intval($l_tabelle[$i][3]);
            $m_tabelle[$l_tabelle[$i][0]][4] = intval($m_tabelle[$l_tabelle[$i][0]][4]) + intval($l_tabelle[$i][4]);
            $m_tabelle[$l_tabelle[$i][0]][5] = intval($m_tabelle[$l_tabelle[$i][0]][5]) + intval($l_tabelle[$i][5]);
            $m_tabelle[$l_tabelle[$i][0]][6] = intval($m_tabelle[$l_tabelle[$i][0]][6]) + intval($l_tabelle[$i][6]);
            $m_tabelle[$l_tabelle[$i][0]][7] = intval($m_tabelle[$l_tabelle[$i][0]][7]) + intval($l_tabelle[$i][7]);
            $m_tabelle[$l_tabelle[$i][0]][8] = intval($m_tabelle[$l_tabelle[$i][0]][8]) + intval($l_tabelle[$i][8]);
            $m_tabelle[$l_tabelle[$i][0]][9] = intval($m_tabelle[$l_tabelle[$i][0]][9]) + intval($l_tabelle[$i][9]);
            // Team is no longer in the league
            if ($m_tabelle[$l_tabelle[$i][0]][11] == 0) {
                if ($m_tabelle[$l_tabelle[$i][0]][10] == '') {
                    $m_tabelle[$l_tabelle[$i][0]][10] = $l_tabelle[$i][10];
                }
            }
            if (strpos($l_tabelle[$i][10], 'M') !== FALSE) {
                $m_tabelle[$l_tabelle[$i][0]][12] ++;
            }
            if (strpos($l_tabelle[$i][10], 'A') !== FALSE) {
                $m_tabelle[$l_tabelle[$i][0]][13] ++;
            }
            $m_tabelle[$l_tabelle[$i][0]][14] ++;
        }
        else {
            $m_tabelle[$l_tabelle[$i][0]] = $l_tabelle[$i];
            $m_tabelle[$l_tabelle[$i][0]][11] = 0;
            $m_tabelle[$l_tabelle[$i][0]][12] = 0;
            $m_tabelle[$l_tabelle[$i][0]][13] = 0;
            $m_tabelle[$l_tabelle[$i][0]][14] = 1;
            if (strpos($m_tabelle[$l_tabelle[$i][0]][10], 'M') !== FALSE) {
                $m_tabelle[$l_tabelle[$i][0]][12]++;
            }
            if (strpos($m_tabelle[$l_tabelle[$i][0]][10], 'A') !== FALSE) {
                $m_tabelle[$l_tabelle[$i][0]][13] ++;
            }
        }
    }
}

// Comparison functions

/*
 * Tie-break for all sort orders: points+, goal difference, goals+, then team name (A-Z)
 * @param a, b, lines to be compared
 */
function cmp_tiebreak($a, $b) {
    $r = (float)$b[2] <=> (float)$a[2];
    if ($r !== 0) return $r;
    $r = ((float)$b[4] - (float)$b[5]) <=> ((float)$a[4] - (float)$a[5]);
    if ($r !== 0) return $r;
    $r = (float)$b[4] <=> (float)$a[4];
    if ($r !== 0) return $r;
    return strcasecmp((string)$a[0], (string)$b[0]);
}

/*
 * Compares two lines by column $i (higher value first), on a tie the tie-break applies
 * @param i Column in which the comparison is made.
 * @param a, b, lines to be compared
 */
function getcmp($a, $b, $i) {
    $r = (float)$b[$i] <=> (float)$a[$i];
    return $r !== 0 ? $r : cmp_tiebreak($a, $b);
}

/*
 * Compares row1 and row2 starting from column 2 (Points+)
 * @param row1, row2, rows to be compared
 */
function cmp0($row1, $row2) {
    return getcmp($row1, $row2, 2);
}

/*
 * Compares row1 and row2 starting from column 7 (Win)
 * @param row1, row2, rows to be compared
 */
function cmp1($row1, $row2) {
    return getcmp($row1, $row2, 7);
}

/*
 * Compares row1 and row2 starting from column 8 (Draw)
 * @param row1, row2, rows to be compared
 */
function cmp2($row1, $row2) {
    return getcmp($row1, $row2, 8);
}

/*
 * Compares row1 and row2 starting from column 9 (Lost)
 * @param row1, row2, rows to be compared
 */
function cmp3($row1, $row2) {
    return getcmp($row1, $row2, 9);
}

/*
 * Compares row1 and row2 starting from column 6 (Games)
 * @param row1, row2, rows to be compared
 */
function cmp4($row1, $row2) {
    return getcmp($row1, $row2, 6);
}

/*
 * Compares row1 and row2 starting from column 4 (Goals+)
 * @param row1, row2, rows to be compared
 */
function cmp5($row1, $row2) {
    return getcmp($row1, $row2, 4);
}

/*
 * Compares row1 and row2 for the difference goals
 */
function cmp6($row1, $row2) {
    $r = ((float)$row2[4] - (float)$row2[5]) <=> ((float)$row1[4] - (float)$row1[5]);
    return $r !== 0 ? $r : cmp_tiebreak($row1, $row2);
}

/*
 * Compares row1 and row2 in the Points/Game column
 */
function cmp7($row1, $row2) {
    $durch_a = ((float)$row1[6] > 0) ? (float)$row1[2] / (float)$row1[6] : 0;
    $durch_b = ((float)$row2[6] > 0) ? (float)$row2[2] / (float)$row2[6] : 0;
    $r = $durch_b <=> $durch_a;
    return $r !== 0 ? $r : cmp_tiebreak($row1, $row2);
}

/*
 * Compares row1 and row2 for the difference points
 */
function cmp8($row1, $row2) {
    $r = ((float)$row2[2] - (float)$row2[3]) <=> ((float)$row1[2] - (float)$row1[3]);
    return $r !== 0 ? $r : cmp_tiebreak($row1, $row2);
}

/*
 * Compares row1 and row2 for the points under the 3-point rule (wins * 3 + draws)
 */
function cmp9($row1, $row2) {
    $r = ((float)$row2[7] * 3 + (float)$row2[8]) <=> ((float)$row1[7] * 3 + (float)$row1[8]);
    return $r !== 0 ? $r : cmp_tiebreak($row1, $row2);
}

/*
 * Compares row1 and row2 starting from column 12 (Championships)
 * @param row1, row2, rows to be compared
 */
function cmp10($row1, $row2) {
    return getcmp($row1, $row2, 12);
}

/*
 * Compares row1 and row2 starting from column 13 (Descend)
 * @param row1, row2, rows to be compared
 */
function cmp11($row1, $row2) {
    return getcmp($row1, $row2, 13);
}

/*
 * Compares row1 and row2 starting from column 14 (Seasons)
 * @param row1, row2, rows to be compared
 */
function cmp12($row1, $row2) {
    return getcmp($row1, $row2, 14);
}

/*
 * Function to scan the folder and create the output-files
 * @param string $folder
 */
function addLeague($folder, &$m_tabelle) {
    global $dirliga;
    global $diroutput;
    $count = 0;
    if (!is_dir(PATH_TO_LMO . '/' . $diroutput . $folder)) return 0;
    $dirlist = scandir(PATH_TO_LMO . '/' . $diroutput . $folder);
    for ($iscan = 0; $iscan < count($dirlist); $iscan ++) {
        /*
         * check whether it is a directory,
         * if so, continue recursively
         * if no, create a file in the output directory
         */
        if ((is_dir(PATH_TO_LMO . '/' . $diroutput . $folder . '/' . $dirlist[$iscan]))) {
            if (!($dirlist[$iscan] == '.' OR $dirlist[$iscan] == '..')) {
                // subfolders of the archive folder are included as well
                $count += addLeague($folder . '/' . $dirlist[$iscan], $m_tabelle);
            }
        }
        else {
            if (is_file(PATH_TO_LMO . '/' . $diroutput . $folder . '/' . $dirlist[$iscan]) && substr($dirlist[$iscan], -8) === '-tab.csv') {
                add_saison($m_tabelle, PATH_TO_LMO . '/' . $diroutput . $folder . '/', basename($dirlist[$iscan], '-tab.csv'));
                $count ++;
            }
        }
    }
    return $count;
}

/*
 * Function to check recursively if dirname is exists in directory's tree
 *
 * @param string $dir_name
 * @param string [$path]
 * @return bool
 */
function dir_exists($dir_name = false, $path = './') {
    if (!$dir_name) return false;
    if (is_dir($path . $dir_name)) return true;
    $tree = glob($path . '*', GLOB_ONLYDIR);
    if ($tree && count($tree) > 0) {
        foreach ($tree as $dir) {
            if (dir_exists($dir_name, $dir . '/'))
                return true;
        }
    }
    return false;
}

function scan($folder) {
    scan_folder($folder);
}

/*
 * Function to scan the folder and create the output-files
 * @param string $folder
 */
function scan_folder($folder) {
    include_once PATH_TO_ADDONDIR . '/history/lmo-history_exclude.php';
    global $dirliga;
    global $diroutput;
    if (!is_dir(PATH_TO_LMO . '/' . $dirliga . $folder)) return;
    $dirlist = scandir(PATH_TO_LMO . '/' . $dirliga . $folder);

    // create the output directory once, so that the first file of a folder is handled in this run too
    if (!is_dir(PATH_TO_LMO . '/' . $diroutput . $folder)) {
        FtpMkdir($folder);
    }

    for ($iscan = 0; $iscan < count($dirlist); $iscan ++) {
        /*
         * check whether it is a directory,
         * if so, continue recursively
         * if no, create a file in the output directory
         */
        if ((is_dir(PATH_TO_LMO . '/' . $dirliga . $folder . '/' . $dirlist[$iscan]))) {
            if (!($dirlist[$iscan] == '.' OR $dirlist[$iscan] == '..')) {
                scan_folder($folder . '/' . $dirlist[$iscan]);
            }
        }
        else {
            /*
             * check whether the output dir is available
             * if not, then create it,
             * if yes, create file
             */
            if (is_dir(PATH_TO_LMO . '/' . $diroutput . $folder)) {
                //echo PATH_TO_LMO . '/' . $diroutput . $folder . " exists<br>";
                if (strpos($dirlist[$iscan], '.l98') !== false) {
                    $csvFile = PATH_TO_LMO . '/' . $diroutput . $folder . '/' . $dirlist[$iscan] . '-tab.csv';
                    // (re)create the CSV only if it does not exist or the league file is newer
                    // (the CSV is also recreated after an update of the addon, because the calculation may have changed)
                    if (!is_file($csvFile) || filemtime($csvFile) < max(filemtime(PATH_TO_LMO . '/' . $dirliga . $folder . '/' . $dirlist[$iscan]), filemtime(PATH_TO_ADDONDIR . '/history/lmo-historytab_create.php'), history_exclude_mtime())) {
                        $fileName = PATH_TO_LMO . '/' . $dirliga . $folder . '/' . $dirlist[$iscan];
                        include(PATH_TO_ADDONDIR . "/history/lmo-historytab_create.php");
                    }
                }
            }
            else {
                //echo PATH_TO_LMO . '/' . $diroutput . $folder . " does not exist<br>";
                FtpMkdir($folder);
            }
        }
    }
}

/*
 * Function to create a Directory with FTP
 * @param string $path
 * @return bool
 */
function FtpMkdir($path) {
    global $cfgarray;
    global $diroutput;
    // First try to create the directory directly (works on nearly every server, no FTP data needed)
    $target = PATH_TO_LMO . '/' . $diroutput . $path;
    if (is_dir($target) || @mkdir($target, 0775, true)) {
        return true;
    }
    // Fallback: FTP, only if the connection data were entered in the addon settings
    if (empty($cfgarray['history']['lmo_ftpserver'])) {
        echo getMessage('ERROR: ' . $diroutput . $path . ' could not be created. Please create the directory manually (write permission needed) or enter the FTP data in the addon settings.', TRUE);
        return false;
    }
    $connection = @ftp_connect($cfgarray['history']['lmo_ftpserver']); // connection
    if (!$connection) die('ERROR: FTP Connection failed.');
    $result = ftp_login($connection, $cfgarray['history']['lmo_ftpuser'], $cfgarray['history']['lmo_ftppass']);
    // check if connection was made
    if ((!$connection) || (!$result)) {
        return false;
        exit();
    }
    else {
        ftp_chdir($connection, $cfgarray['history']['lmo_ftpdir'] . '/' . $diroutput . '/') or die('ERROR: Changing Destination.');
        $dir = preg_split("/\//", $path);
        $path = "";
        $ret = true;
        for ($i = 0; $i < count($dir); $i ++) {
            $path = $dir[$i];
            if (!@ftp_chdir($connection, ftp_pwd($connection).'/'.$path.'/')) {
                if (!ftp_mkdir($connection, ftp_pwd($connection).'/'.$path.'/')) {
                    $ret = false;
                    break;
                }
                ftp_site($connection, "CHMOD 777 $path") or die("ERROR: FTP SITE CHMOD failed for " . $path);
                ftp_chdir($connection, ftp_pwd($connection) . '/' . $path . '/') or die("ERROR: <b>ftp_chdir</b> failed.");
            }
        }
        return $ret;
    }
}

?>