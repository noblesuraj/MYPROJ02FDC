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
require_once($CFG->libdir . '/dataformatlib.php');
require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
require_once('../classes/program.class.php');
require_once('../lib.php');

$programid = optional_param('programid', '', PARAM_INT);
$format = optional_param('dataformat', '', PARAM_TEXT);
$sesskey = optional_param('sesskey', '', PARAM_ALPHANUMEXT);
require_sesskey();
require_login();
global $DB;

$params = [];
if ($format) {
    $program = new program_info($programid);
    $programinfo = $program->get();
    $programusers = $program->get_program_user($page = 0, $perpage = 0);
    $programusers = (object) $programusers;
    // Define the headers and columns.
    $headers = [];
    $headers[] = 'PF Number';
    $headers[] = get_string('fullname');
    $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
    foreach ($sets as $set) {
        $headers[] = $DB->get_record('course', ['id' => $set->courseid])->fullname;
    }

    $name = $programinfo->name . '-' . get_string('isreport', 'local_learningpointsystem');
    $filename = clean_filename($name);
    $user = new ArrayObject($programusers->users);
    $iterator = $user->getIterator();
    core\dataformat::download_data($filename, $format, $headers, $iterator, function($user) use(&$pointhours) {
        global $DB;
        $data = [];
        $data[] = $user->pfnumber;
        $data[] = $user->fullname;
        $sets = $DB->get_records('program_setisreportconfig', ['programid' => $user->program, 'active' => 1]);
        foreach ($sets as $set) {
            $data[] = check_user_enrol_or_not($set->setid, $set->courseid, $user->id);
        }
        return $data;
    });
    exit;
}
