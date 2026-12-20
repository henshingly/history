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
  * Update: 20. December 2026
  * 1.7.2: New file. Teams that are not to be counted in the all-time table for a season
  * (e.g. Arminia Bielefeld 1971/72, licence withdrawn, all games counted only from the opponents' point of view).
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
 * Time of the last change of the list (0 if it does not exist), used to recreate the CSV files
 *
 * @return int
 */
function history_exclude_mtime()
{
    $file = history_exclude_file();

    return is_file($file) ? (int)filemtime($file) : 0;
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
                    $list[] = array(strtolower(basename(trim($parts[0]), '.l98')), mb_strtolower(trim($parts[1]), 'UTF-8'));
                }
            }
        }
    }
    $league = strtolower(basename($leagueFile, '.l98'));
    $team = mb_strtolower(trim($team), 'UTF-8');
    foreach ($list as $entry) {
        if ($entry[0] === $league && $entry[1] === $team) {
            return true;
        }
    }

    return false;
}
