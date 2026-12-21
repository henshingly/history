[<img src="https://www.liga-manager-online.org/forum_files/addon_history.svg">](https://www.liga-manager-online.org/forum/viewforum.php?f=1)

[![GitHub release](https://img.shields.io/github/release/henshingly/history?include_prereleases=&sort=semver&color=blue)](https://github.com/henshingly/history/releases/)
[![download-badge](https://img.shields.io/github/downloads/henshingly/history/total.svg?style=flat-square "Download status")](https://github.com/henshingly/history/releases/latest "Download status")
[![Donate](https://img.shields.io/badge/-Buy%20me%20a%20coffee-brown.svg)](https://paypal.me/LMOforum)

# History (deutsch)

Addon für den LMO.

> [!NOTE]
> __Systemvoraussetzung:__  
> Lauffähiger Liga Manager Online [(LMO-klassisch)](https://github.com/henshingly/lmo_php8)  
> PHP: 8.2 bis 8.4 (wie der LMO)

Mit diesem Addon erstellst Du aus Ligadateien des LMO, aus mehreren Spielzeiten, eine History Tabelle.

## Installation

Die vier Verzeichnisse des Downloads in den root Ordner des LMO kopieren.

Es werden dabei keine Dateien des LMO's geändert, sondern nur neue hinzugefügt.

Nach dem Kopieren in der Administration des LMOs unter (1.rot)`Optionen` (2.grün)`Addons` (3.blau)`history` die notwendigen Angaben machen, um die csv-Dateien zu erstellen (siehe Bild 01).

![Alt-Text](https://www.vest-sport.de/forum_files/history_01_ger.png "Bild 01")

* `lmo_ftpdir`, `lmo_ftpuser`, `lmo_ftpserver`, `lmo_ftppass` - __optional.__ Die Ausgabeordner (`output/…`) werden zuerst direkt angelegt. Nur wenn das nicht möglich ist (keine Schreibrechte für PHP), wird der FTP-Zugang als Rückfall genutzt. Dann den FTP-Pfad zum LMO-Ordner, Benutzername, Server und Passwort eintragen.
* `lmo_autocreate` - lass vorerst die '1' dort stehen

Aufrufen des Scripts mit `<iframe>` oder `include()`. Es kann der komplette Archivordner, oder bestimmte Unterordner im Archivordner, verwendet werden.

Außerdem können konkrete Ligen benannt werden, die in die Auswertung einfliessen.

Beim Aufruf, per `<iframe>` oder `include()`, wird im Ordner `output` die gleiche Ordnerstruktur wie im Ligenverzeichnis erstellt.

Anschließend werden die Ordner mit CSV Dateien der gescannten Ligen gefüllt.

URL-Parameter:

* `his_liga`  //Dateiname der aktuellen Liga
* `his_ligen`  //Ligen die zur Berechnung der ewigen Tabelle genutzt werden sollen, außer die aktuelle Liga. //nur im Notfall nutzen
* `his_folder`  //Ordner mit dem Ligenarchiv
* `his_sort`  //Sortiervorgabe der ewigen Tabelle
  * 0   //Standartsortierung nach Punkten
  * 1   //Sortierung nach Siegen
  * 2   //Sortierung nach Unentschieden
  * 3   //Sortierung nach Niederlagen
  * 4   //Sortierung nach Spielen
  * 5   //Sortierung nach +Toren
  * 6   //Sortierung nach Diff. +Tore/-Tore
  * 7   //Sortierung nach Ø Punkte pro Spiel
  * 8   //Sortierung nach Diff. +Punkte/-Punkte
  * 9   //Sortierung nach +Punkte
  * 10  //Sortierung nach Meisterschaften
  * 11  //Sortierung nach Abstiegen
  * 12  //Sortierung nach Spielzeiten

* `his_template` - Template, das benutzt werden soll
  * `history` //Standard, kompakte Tabelle
  * `history_mid` //mittlere Ansicht
  * `history_all` //alle Spalten
  * `history_modern` //modernes, responsives Layout (Dunkelmodus, Top 3 farbig markiert, weniger wichtige Spalten werden auf kleinen Bildschirmen ausgeblendet)
* `his_logo` - Name des Ligalogos in `img/liga/big` und `img/liga/small` (ohne Dateiendung), optional
* `his_headline` - Überschrift die in der Tabelle erscheinen soll

#### HTML
```html
<iframe src="<url_to_lmo>/addon/history/lmo-history.php?his_liga=xyz.l98&his_folder=archiv/bundesliga"></iframe>
<iframe src="<url_to_lmo>/addon/history/lmo-history.php?his_liga=xyz.l98&his_ligen=abc.l98,def.l98,ghi.l98,jkl.l98"></iframe>
```

#### PHP
```php
<?php
require_once("PfadZumLMO/init.php");  //bearbeite PfadZumLMO
$his_liga = "xyz.l98";  //die erste LMO Ligadatei
$his_folder = "archiv/bundesliga";  //der Pfad zu den l98 Dateien aus den alten Spielzeiten
$his_headline = "ÜBERSCHRIFT_DER_HISTORY_TABELLE";  //die Überschrift die in der Tabbele stehen soll
// wird $his_headline nicht angegeben wird "History Tabelle" als Default Wert ausgegeben
include (PATH_TO_ADDONDIR."/history/lmo-history.php");
?>
```
```php
<?php
require_once("PfadZumLMO/init.php");
$his_liga = "xyz.l98";
$his_ligen = "abc.l98,def.l98,ghi.l98,jkl.l98";
include (PATH_TO_ADDONDIR."/history/lmo-history.php");
?>
```

Optional kann noch das zu nutzende Template mitgegeben werden
#### HTML
```html
his_template=mytemplate
```
#### PHP
```php
<?php
...
$his_template='mytemplate'
...
?>
```

___
### Hinweise

* Die Ordner unter `output/` müssen für PHP beschreibbar sein (typisch Rechte 775).
* Die CSV-Dateien werden nur neu berechnet, wenn die Ligadatei neuer ist als die vorhandene CSV.
* Bei Gleichstand gilt für jede Sortierung: Punkte, Tordifferenz, erzielte Tore, dann Teamname (A–Z).
* Unterordner des Archivordners werden mit ausgewertet.
* Ligalogo: Die Templates `history_all` (groß) und `history_modern` (klein, im Titel) zeigen ein Logo nur an, wenn es gefunden wird. Gesucht wird wie bei den Teamlogos nach Namen in `img/liga/big` und `img/liga/small` (SVG, PNG, …), nacheinander mit `his_logo`, dem Namen des Archivordners (letzter Teil von `his_folder`) und dem Namen der Ligadatei (ohne `.l98`).
* `his_folder`, `his_liga`, `his_ligen` und `his_template` werden geprüft (keine `..`, nur vorhandene Templates).

### Änderungen

* __1.7.5__ – Zentrale Teamtabelle des LMO (`config/teams.php`, ab LMO 4.5.0): Die Teamnamen in der ewigen Tabelle kommen aus der Tabelle, sodass ein Verein über alle Saisons unter einem Namen zusammengefasst wird. Die CSV-Dateien werden neu erzeugt, wenn sich die Teamtabelle ändert. Die Ausschlussliste `exclude.txt` vergleicht die Namen ebenfalls über die Tabelle, alte Schreibweisen müssen dort nicht mehr einzeln stehen. Ohne Teamtabelle ändert sich nichts.
* __1.7.4__ – PHP 8.4: `fgetcsv()` wird mit dem Parameter `$escape` aufgerufen, damit keine Deprecated-Meldungen mehr im Error-Log stehen.
* __1.7.3__ – Template `history_modern`: Der Titelbalken ist so breit wie die Tabelle, auch wenn die Tabelle auf schmalen Bildschirmen seitlich gescrollt wird.
* __1.7.2__ – Minuspunkte werden auch für Ligen ohne Minuspunkte (3-Punkte-Regel) berechnet, und zwar wie im LMO bei Ligen mit Minuspunkten (Punkte der Gegner, einschließlich Grüne-Tisch-Entscheidungen, Sonderpunkte und Strafpunkte aus der Ligadatei). Damit sind „Punkte minus“, Differenz und Quotient für alle Mannschaften gefüllt. Neu: Mannschaften können für eine Saison von der Wertung ausgenommen werden (`config/history/exclude.txt`, z. B. Arminia Bielefeld 1971/72 nach dem Lizenzentzug: alle Spiele zählen nur aus Sicht der Gegner, Spiele, Tore, Spieljahre usw. von Bielefeld bleiben außen vor). Die CSV-Dateien werden nach dem Update und nach Änderungen an der Liste automatisch neu erzeugt.
* __1.7.1__ – Mannschaften mit nur einer Saison in einer Liga ohne Minuspunkte (3-Punkte-Regel) zeigen in den Spalten Minuspunkte und Differenz keine leeren Felder mehr, sondern 0 wie bei Mannschaften mit mehreren Saisons.
* __1.7.0__ – Neues Template `history_modern`; Ligalogo wird nach Namen in `img/liga/big|small` gesucht (Parameter `his_logo`) und nur angezeigt, wenn vorhanden; Spaltenüberschrift „Mannschaft“ nutzt den richtigen Sprachtext (vorher stand dort „Wechsel in den Adminbereich“).
* __1.6.0__ – Läuft mit aktuellem LMO/PHP 8 (Syntaxfehler, `fgetcsv`, Ordner per `mkdir`, FTP nur noch als Rückfall), Parameterprüfung, einheitliche Gleichstandsregel, CSV-Cache, HTML5/UTF-8, Meldungen bei fehlender Liga bzw. fehlendem Archiv, responsive Templates, korrigierte Sortiernummern in der README.

## Beispiele
[Beispielseite](http://lmo8.bplaced.net/history.php) für die Einbindung per `ìnclude()`

Der Code dieser PHP-Beispielseite lautet

```php
<?php
require_once("./history/init.php");
$his_liga = "1l_2024-25.l98";
$his_folder = "national/1Bundesliga";
$his_template = "history_all";
$his_headline = ".: Ewige Tabelle der 1. Fussball Bundesliga 1963/64 - 2024/25 :.";
include (PATH_TO_ADDONDIR."/history/lmo-history.php");
?>
```

___
[Beispielseite](http://lmo8.bplaced.net/history.html) für die Einbindung per `<iframe>`

Der Code dieser HTML-Beispielseite lautet

```html
<center>
<iframe width=1012 height=600 align=center src="http://lmo8.bplaced.net/history/addon/history/lmo-history.php?his_liga=1l_2024-25.l98&his_template=history_all&his_headline=.: Ewige Tabelle der 1. Fussball Bundesliga 1963/64 - 2024/25 :.&his_folder=national/1Bundesliga"></iframe>
</center>
```

___
___
# History (english)

Addon for the LMO.

With this addon you can create a history table from LMO league files from several seasons.

> [!NOTE]
> **System requirements:**  
> A working Liga Manager Online [(LMO-classic)](https://github.com/henshingly/lmo_php8)  
> PHP: 8.2 to 8.4 (as for the LMO)

## Installation

Copy the four directories of the download into the root folder of the LMO.

No files of the LMO will be changed, only new ones will be added.

After copying via FTP, make the necessary entries in the administration of the LMO under (1.red)`Options` (2.green)`Add-ons` (3.blue)`history` to create the csv files (see Fig. 01).

![Alt-Text](https://www.vest-sport.de/forum_files/history_01_eng.png "Fig. 01")

* `lmo_ftpdir`, `lmo_ftpuser`, `lmo_ftpserver`, `lmo_ftppass` - __optional.__ The output folders (`output/…`) are created directly first. Only if that is not possible (PHP has no write permission), the FTP access is used as a fallback. In that case enter the FTP path to the LMO folder, user name, server and password.
* `lmo_autocreate` - leave the ‘1’ there for the time being

Call the script with `<iframe>` or `include()`. The complete archive folder or certain subfolders in the archive folder can be used.

In addition, specific leagues can be named which are included in the evaluation.

When called via `<iframe>` or `include()`, the same folder structure is created in the `output` folder as in the leagues directory.

The folders are then filled with CSV files of the scanned leagues.

URL parameter:

* `his_liga` //filename of the current league
* `his_ligen` //Leagues to be used to calculate the perpetual table, except the current league //only use in an emergency
* `his_folder` //Folder with the league archive
* `his_sort` //Sort default of the perpetual table
  * 0  //Sorting by points (default)
  * 1  //Sorted by victories
  * 2  //Sorted by draw
  * 3  //Sorted by defeats
  * 4  //Sorting by games
  * 5  //Sorting by +goals
  * 6  //Sorting by diff. +goals/goals
  * 7  //Sorting by average points per game
  * 8  //Sorting by diff. +points/points
  * 9  //Sorting by +points
  * 10 //Sorting by championships
  * 11 //Sorting by relegations
  * 12 //Sorting by seasons

* `his_template` - Template that should be used
  * `history` //default, compact table
  * `history_mid` //medium view
  * `history_all` //all columns
  * `history_modern` //modern, responsive layout (dark mode, top 3 highlighted, less important columns are hidden on small screens)
* `his_logo` - Name of the league logo in `img/liga/big` and `img/liga/small` (without file extension), optional
* `his_headline` - Headline that should appear in the table

#### HTML
```html
<iframe src=‘<url_to_lmo>/addon/history/lmo-history.php?his_liga=xyz.l98&his_folder=archiv/bundesliga’></iframe>
<iframe src=‘<url_to_lmo>/addon/history/lmo-history.php?his_liga=xyz.l98&his_ligen=abc.l98,def.l98,ghi.l98,jkl.l98’></iframe>
```

#### PHP
```php
<?php
require_once(‘PathToLMO/init.php’); //edit PathToLMO
$his_liga = ‘xyz.l98’; //the first LMO league file
$his_folder = ‘archiv/bundesliga’; //the path to the l98 files from the old seasons
$his_headline = ‘HEADLINE_OF_THE_HISTORY_TABLE’; //the headline that should be in the table
// if $his_headline is not specified, ‘History table’ is output as the default value
include (PATH_TO_ADDONDIR.‘/history/lmo-history.php’);
?>
```
```php
<?php
require_once(‘PathToLMO/init.php’);
$his_liga = ‘xyz.l98’;
$his_ligen = ‘abc.l98,def.l98,ghi.l98,jkl.l98’;
include (PATH_TO_ADDONDIR.‘/history/lmo-history.php’);
?>
```

Optionally, the template to be used can also be specified
#### HTML
```html
his_template=mytemplate
```
#### PHP
```php
<?php
...
$his_template=‘mytemplate’
...
?>
```

___

### Notes

* The folders below `output/` must be writable for PHP (typically permissions 775).
* The CSV files are only recalculated if the league file is newer than the existing CSV.
* For ties every sort order uses: points, goal difference, goals scored, then team name (A–Z).
* Subfolders of the archive folder are included.
* League logo: the templates `history_all` (big) and `history_modern` (small, in the title) only show a logo if one is found. As with the team logos it is searched by name in `img/liga/big` and `img/liga/small` (SVG, PNG, …), one after the other with `his_logo`, the name of the archive folder (last part of `his_folder`) and the name of the league file (without `.l98`).
* `his_folder`, `his_liga`, `his_ligen` and `his_template` are validated (no `..`, existing templates only).

### Changes

* __1.7.5__ – Central team table of the LMO (`config/teams.php`, from LMO 4.5.0): the team names in the all-time table come from it, so a club is combined under one name across all seasons. The CSV files are recreated when the team table changes. The exclusion list `exclude.txt` also compares names via the table, so old spellings no longer need separate entries. Nothing changes without the team table.
* __1.7.4__ – PHP 8.4: `fgetcsv()` is called with the `$escape` parameter, so no deprecation messages appear in the error log any more.
* __1.7.3__ – Template `history_modern`: the title bar is as wide as the table, also when the table is scrolled sideways on narrow screens.
* __1.7.2__ – Minus points are now also calculated for leagues without minus points (3-point rule), the way the LMO does it for leagues with minus points (points of the opponents, including decisions at the green table, special points and penalty points from the league file). "Points minus", difference and quotient are therefore filled for all teams. New: teams can be excluded for a season (`config/history/exclude.txt`, e.g. Arminia Bielefeld 1971/72 after the licence withdrawal: all games count only from the opponents' point of view, games, goals, seasons etc. of Bielefeld are left out). The CSV files are recreated automatically after the update and after changes to the list.
* __1.7.1__ – Teams with only one season in a league without minus points (3-point rule) no longer show empty minus-points and difference columns but 0, like teams with several seasons.
* __1.7.0__ – New template `history_modern`; league logo is searched by name in `img/liga/big|small` (parameter `his_logo`) and only shown if it exists; the team column header uses the correct language text (it showed "Change to the admin area" before).
* __1.6.0__ – Runs with current LMO/PHP 8 (syntax error, `fgetcsv`, folders via `mkdir`, FTP only as fallback), parameter validation, uniform tie-break, CSV cache, HTML5/UTF-8, messages for missing league or archive, responsive templates.

## Examples
[Example page](http://lmo8.bplaced.net/history_eng.php?lmouserlang=English) for integration via `ìnclude()`

The code of this PHP-example page is

```php
<?php
require_once(‘./history/init.php’);
$his_liga = ‘1l_2024-25.l98’;
$his_folder = ‘national/1Bundesliga’;
$his_template = ‘history_all’;
$his_headline = ‘: Perpetual table of the 1st Bundesliga 1963/64 - 2024/25 :.’;
include (PATH_TO_ADDONDIR.‘/history/lmo-history.php’);
?>
```

___
[Example page](http://lmo8.bplaced.net/history_eng.html) for integration via `<iframe>`

The code of this HTML-example page is

```html
<center>
<iframe width=1012 height=600 align=center src=‘http://lmo8.bplaced.net/history/addon/history/lmo-history.php?his_liga=1l_2024-25.l98&his_template=history_all&his_headline=.: Perpetual table of the 1st Bundesliga 1963/64 - 2024/25 :.&his_folder=national/1Bundesliga’></iframe>
</centre>
```
