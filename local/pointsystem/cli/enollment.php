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
 * @package    local_pointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/enrollib.php');
global $DB;

// Now get cli options.
list($options, $id) = cli_get_params(['id' => 'id']);

if (count($id) > 1) {
    cli_error('Please input only one argument.');
}

if (!$record = $DB->get_record('local_training', ['id' => $id[0]])) {
    cli_error('Record not Found.');
}
$trainingid = $id[0];
$trainingsets = $DB->get_records('local_training_set', ['training' => $id[0]]);
$courseids = [];

foreach ($trainingsets as $sets) {
    $courses = $DB->get_records('local_training_rule_set', ['setid' => $sets->id]);
    foreach ($courses as $course) {
        $courseids[] = $course->course;
    }
}
$courseids = array_unique($courseids);
foreach ($courseids as $key => $cid) {
    $context = context_course::instance($cid);
    enrole_userintotraining($cid, $trainingid);
}
/**
 * enrol user into training
 */
function enrole_userintotraining($cid, $trainingid) {
    global $DB;
    $users = $DB->get_records('user', ['deleted' => 0, 'suspended' => 0], '', 'id');
    foreach ($users as $uid) {
        if (!$self = enrol_selfenrol_available($cid)) {
            $context = context_course::instance($cid);
            if (!is_enrolled($context, $uid->id)) {
                enrol_try_internal_enrol($cid, $uid->id, 5);
            }
        }
        if (!$DB->record_exists('training_user_enrolment', ['training' => $trainingid, 'userid' => $uid->id])) {
            $record = new stdClass();
            $record->training = $trainingid;
            $record->status = 0;
            $record->userid = $uid->id;
            $record->cohortid = 0;
            $record->roleid = 5;
            $record->timecreated = time();
            $record->timemodified = time();
            $DB->insert_record('training_user_enrolment', $record);
        }
    }
}
