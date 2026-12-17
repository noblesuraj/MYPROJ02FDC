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
require_once($CFG->dirroot . '/local/pointsystem/lib.php');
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

$enrolledusers = $DB->get_records('training_user_enrolment', ['training' => $trainingid]);
foreach ($enrolledusers as $user) {
    foreach ($trainingsets as $set) {
        $usercompletionpercentage = set_completion_status($set->id, $user->userid);
        $setdata = new stdClass();
        $setdata->setid = $set->id;
        $setdata->training = $trainingid;
        $setdata->userid = $user->userid;
        if (!$record = $DB->get_record('training_set_completion', ['userid' => $user->userid,
        'setid' => $set->id, 'training' => $trainingid])) {
            if ($usercompletionpercentage == 100) {
                $setdata->status = 1;
                $setdata->timecreated = time(); // Todo.
                $setdata->timemodified = time();
                $setdata->timecreated = time();
                $DB->insert_record('training_set_completion', $setdata);
            } else {
                $setdata->status = 0;
                $setdata->timemodified = time();
                $setdata->timecreated = time();
                $DB->insert_record('training_set_completion', $setdata);
            }
        }
    }
    list($status[0], $status[1]) = user_training_completion_status($trainingid, $user->userid);
    if (!$trecord = $DB->get_record('training_completion', ['userid' => $user->userid, 'trainingid' => $trainingid])) {
        $data = new stdClass();
        $data->userid = $user->userid;
        $data->trainingid = $trainingid;
        $data->status = $status[0];
        $DB->insert_record('training_completion', $data);
    }
}
