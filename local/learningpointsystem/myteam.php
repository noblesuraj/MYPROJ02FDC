<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');
require_once('./classes/program.class.php');

$userid = required_param('userid', PARAM_INT);
$programid = required_param('programid', PARAM_INT);
$idnumber = required_param('pfnumber', PARAM_INT);
global $DB, $OUTPUT, $PAGE;
require_login();
$out = '';
if ($userid) {
    $userobje = new stdClass();
    $userobje->id = $userid;
    $userobje->idnumber = $idnumber;
    if (is_learningpointenable($programid)) {
           $teamtable = program_teammembers_points($userobje, $programid);
    } else {
        $teamtable = program_teammembers_list($userobje, $programid);
    }
    echo $teamtable;
}
