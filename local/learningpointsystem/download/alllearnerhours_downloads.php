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

require(__DIR__ . '../../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
require_once('../classes/program.class.php');
require_once('../lib.php');

$alluser = optional_param('alluser', '', PARAM_INT);
$format = optional_param('dataformat', '', PARAM_TEXT);
$sesskey = optional_param('sesskey', '', PARAM_ALPHANUMEXT);
require_sesskey();
require_login();
global $DB;

$params = [];
if ($format) {
    $activelearners = get_all_activelearner();
    $activelearners = (object) $activelearners;
    // Define the headers and columns.
    $headers = [];
    $headers[] = get_string('pfnumber', 'local_learningpointsystem');
    $headers[] = get_string('fullname');
    $headers[] = get_string('learninghours', 'local_learningpointsystem');
    $headers[] = get_string('completionstime', 'local_learningpointsystem');
    $name = "activelearners";
    $filename = clean_filename($name);
    $user = new ArrayObject($activelearners->users);
    $iterator = $user->getIterator();

    $countrecord = 0;
    core\dataformat::download_data($filename, $format, $headers, $iterator, function($user) {
        global $DB;
        $data = [];
        $data[] = $user->idnumber;
        $data[] = fullname($user);
        $data[] = display_hours_minutes($user->totalhours);
        $data[] = userdate($user->lastactivitytime, get_string('strtimeformat', 'local_learningpointsystem'));
        return $data;
    });
    exit;
}
