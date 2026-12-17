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
    $programusers = $program->get_enrol_activelearner($page = 0, $perpage = 0);
    $programusers = (object) $programusers;
    // Define the headers and columns.
    $headers = [];
    $headers[] = 'PF Number';
    $headers[] = get_string('fullname');
    $headers[] = get_string('status');
    $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
    $pointhours = false;
    if (is_learningpointenable($programid)) {
        foreach ($sets as $set) {
            $headers[] = $set->name . '(Learning hours)';
            $headers[] = $set->name . '(Point)';
            $headers[] = $set->name . '(Status)';
            $pointhours = true;
        }
    } else {
        foreach ($sets as $set) {
            $headers[] = $set->name . '(Hours)';
            $headers[] = $set->name . '(Status)';
        }
    }
    $headers[] = get_string('learninghours', 'local_learningpointsystem');
    $headers[] = get_string('completionstime', 'local_learningpointsystem');
    $name = $programinfo->name;
    $filename = clean_filename($name);
    $user = new ArrayObject($programusers->users);
    $iterator = $user->getIterator();

    $countrecord = 0;
    core\dataformat::download_data($filename, $format, $headers, $iterator, function($user) use(&$pointhours) {
        global $DB;
        $data = [];
        $data[] = $user->pfnumber;
        $data[] = $user->fullname;
        $status = program_completion_status($user->program, $user->userid);
        $data[] = ($status) ? "Completed" : "Not Completed";
        $sets = $DB->get_records('program_set', ['program' => $user->program, 'parentsetidentity' => 0]);
        $completedhours = 0;
        foreach ($sets as $set) {
            $userset = $DB->get_record('program_set_completion', ['setid' => $set->id, 'userid' => $user->userid]);
            if (empty($userset)) {
                $userscore = get_set_score($set, $user->userid);
            } else {
                $userscore = json_decode($userset->score);
            }
            $setstatus = '';
            $params = [];
            $params['setid'] = $set->id;
            $params['programid'] = $set->program;
            $sethours = $DB->get_record('set_learninghourspoint', $params);
            $userhours = 0;
            if ($pointhours) {
                $data[] = display_hours_minutes($userscore->hours);
                $data[] = $userscore->point->earnedpoint;
                $userhours = hours_formating($userscore->hours);
                $completedhours += $userscore->hours;
            } else {
                $userminutes = set_usercompleted_hours($set, $user->userid);
                $data[] = display_hours_minutes($userminutes);// Here completedhours is in the minutes.
                $userhours = ($userminutes > 0) ? floor($userminutes / 60) : 0;
                $completedhours += $userminutes;
            }
            $data[] = ($userhours >= $sethours->learninghours) ? "Completed" : 'Not completed';
        }
        $data[] = display_hours_minutes($completedhours);
        $data[] = userdate($user->lastactivitytime, get_string('strtimeformat', 'local_learningpointsystem'));
        return $data;
    });
    exit;
}
