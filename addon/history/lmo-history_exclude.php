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
  *
  * Update: 21. December 2026
  * 1.7.2: New file. Teams that are not to be counted in the all-time table for a season
  * (e.g. Arminia Bielefeld 1971/72, licence withdrawn, all games counted only from the opponents' point of view).
  * 1.7.5: Team names are compared via the central team table of the LMO (config/teams.php), if it exists; the CSV files are also recreated when it changes.
  *
  * @author <a href="https://github.com/dwblmo">DwB</a> and <a href="https://github.com/henshingly">Henshingly</a>
  *
  */

/**
 * Path of the list of excluded team seasons
 *
 * @return string
 */
function history_exclude_file()
{
    return PATH_TO_LMO . '/config/history/exclude.txt';
}

/**
 * Time of the last change of the list of excluded team seasons or of the central team table
 * config/teams.php of the LMO (0 if neither exists), used to recreate the CSV files
 *
 * @return int
 */
function history_exclude_mtime()
{
    $file = history_exclude_file();
    $time = is_file($file) ? (int)filemtime($file) : 0;
    $teams = PATH_TO_LMO . '/config/teams.php';
    if (is_file($teams)) {
        $time = max($time, (int)filemtime($teams));
    }

    return $time;
}

/**
 * Lower case team name for comparing. With the central team table of the LMO (config/teams.php)
 * old spellings and the table name are the same (e.g. Arm. Bielefeld = Arminia Bielefeld).
 *
 * @param  string $team  Team name
 * @return string
 */
function history_team_key($team)
{
    static $table = null;

    if ($table === null) {
        $table = false;
        if (is_file(PATH_TO_LMO . '/config/teams.php') && is_file(PATH_TO_LMO . '/includes/lmo-teamtable.class.php')) {
            require_once PATH_TO_LMO . '/includes/lmo-teamtable.class.php';
            $table = function_exists('lmo_teamtable_name');
        }
    }
    $team = trim($team);
    if ($table) {
        $team = lmo_teamtable_name($team);
    }

    return mb_strtolower($team, 'UTF-8');
}

/**
 * Is the team not to be counted in the all-time table for this league (season)?
 * The list config/history/exclude.txt has one entry per line: league file|team name
 *
 * @param  string $leagueFile  File name of the league, e.g. 1l_1971-72.l98
 * @param  string $team        Long name of the team as written in the league file
 * @return bool
 */
function history_excluded($leagueFile, $team)
{
    static $list = null;

    if ($list === null) {
        $list = array();
        $file = history_exclude_file();
        if (is_file($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || $line[0] === '#') {
                    continue;
                }
                $parts = explode('|', $line, 2);
                if (count($parts) === 2) {
                    $list[] = array(strtolower(basename(trim($parts[0]), '.l98')), history_team_key($parts[1]));
                }
            }
        }
    }
    $league = strtolower(basename($leagueFile, '.l98'));
    $team = history_team_key($team);
    foreach ($list as $entry) {
        if ($entry[0] === $league && $entry[1] === $team) {
            return true;
        }
    }

    return false;
}
