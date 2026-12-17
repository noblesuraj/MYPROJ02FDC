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

namespace local_learningpointsystem\task;
/**
 * An example of a scheduled task.
 */
class all_users_headsync_task extends \core\task\scheduled_task {

    /**
     * Return the task's name as shown in admin screens.
     *
     * @return string
     */
    public function get_name() {
        return get_string('alluserheadtask', 'local_learningpointsystem');
    }

    /**
     * Execute the task.
     */
    public function execute() {
        global $CFG, $DB, $pusharray;
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
        $userrecords = $DB->get_records('user', ['deleted' => '0', 'suspended' => '0'], '', 'id, idnumber');
        if (!empty($userrecords)) {
            foreach ($userrecords as $userrecord) {
                if (!empty($userrecord->idnumber)) {
                    if ($getuserdata = $DB->get_record('usershierarchy_records', ['userid' => $userrecord->id])) {
                        $pusharray = [];
                        $datarecords = all_userteam($userrecord->idnumber, $userrecord->id);
                        if (!empty($datarecords)) {
                            $childusers = implode(",", $datarecords);
                            $records = new \stdClass();
                            $records->id = $getuserdata->id;
                            $records->userid = $userrecord->id;
                            $records->childuserids = $childusers;
                            $records->totalchildusers = count($datarecords);
                            $records->timemodified = time();
                            $DB->update_record('usershierarchy_records', $records);
                            if ($DB->get_record('users_updatedhead_records', ['userhead' => $records->userid, 'updated' => 0])) {
                                $DB->execute(
                                    "UPDATE {users_updatedhead_records} SET updated = 1 WHERE userhead = :userid",
                                    ['userid' => $records->userid]
                                );
                            }
                        }
                    } else {
                        $pusharray = [];
                        $datarecords = all_userteam($userrecord->idnumber, $userrecord->id);
                        if (!empty($datarecords)) {
                            $childusers = implode(",", $datarecords);
                            $records = new \stdClass();
                            $records->userid = $userrecord->id;
                            $records->childuserids = $childusers;
                            $records->totalchildusers = count($datarecords);
                            $records->timemodified = time();
                            $records->timecreated = time();
                            $DB->insert_record('usershierarchy_records', $records);
                        }
                    }
                }
            }
        }
    }
}
