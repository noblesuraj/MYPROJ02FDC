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
require_once('locallib.php');
require_once('./classes/program.class.php');
require_once($CFG->libdir . '/completionlib.php');
global $DB, $OUTPUT, $PAGE;
$context = context_system::instance();
$setid = optional_param('setid', '', PARAM_RAW);
$delete = optional_param('delete', '', PARAM_RAW);
$action = optional_param('action', '', PARAM_RAW);
$courseid = optional_param('courseid', '', PARAM_RAW);
$move = optional_param('courseaction', '', PARAM_RAW);
$sortorder = optional_param('sortorder', '', PARAM_RAW);
$PAGE->set_context($context);
global $DB;
require_login();
switch ($action) {
    case 'deletesetcourse':
        if (!empty($delete) && $courseid) {
            $set = $DB->get_record('program_set', ['set_identity' => $delete], 'id');
            $DB->delete_records('program_rule_set', ['setid' => $set->id, 'course' => $courseid]);
            $param = ['setid' => $set->id];
            fix_program_sortorder('program_rule_set', $param);
        }
        break;
    case 'deleteset':
        if (!empty($delete)) {
            delete_program_set($delete);
        }
        break;
    case 'movecourse':
        if (!empty($move)) {
               $tablename = 'program_rule_set';
               programset_course_swap($tablename, $sortorder, $setid, $move);
        }
       break;
    case 'showsetcourses':
            $programid = optional_param('programid', 0, PARAM_INT);
            $userid = required_param('userid', PARAM_INT);
            $renderer = $PAGE->get_renderer('local_learningpointsystem');
            echo $renderer->dashboard_setdetails($programid, $setid, $userid);
            break;
    default:
}
