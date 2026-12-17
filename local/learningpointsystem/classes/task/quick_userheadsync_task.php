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
 * user head sync
 */
class quick_userheadsync_task extends \core\task\adhoc_task {
    /**
     * execute function
     */
    public function execute() {
        global $CFG, $DB, $headteammembers, $pusharray;
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
        // Gain 100,000,000 friends on facebook.
        // Crash the stock market.
        // Get the custom data.
        // Set the proper user.
        $userrecord = $this->get_custom_data();
        if (!is_teams($userrecord->userheadidnumber, $userrecord->userhead)) {
            $DB->set_field("users_updatedhead_records", "updated", 1, ['userhead' => $userrecord->userhead]);
            $DB->execute("DELETE FROM mdl_usershierarchy_records WHERE userid = '$userrecord->userhead'");
        }
        if ($userrecord) {
            $headteammembers = [];
            $arrays = all_head_userteam($userrecord->userid);
            rsort($arrays);
            $recordsdata = new \stdClass();
            $recordsdata->id = $userrecord->userhead;
            $recordsdata->idnumber = $userrecord->userheadidnumber;
            // Check array exist or not checkarray_exist..
            if ($getdata = checkarray_exist($arrays, $recordsdata)) {
                if ($getuserdata = $DB->get_record('usershierarchy_records', ['userid' => $getdata->id])) {
                    $pusharray = [];
                    $datarecords = all_userteam($getdata->idnumber, $getdata->id);
                    if (empty($datarecords)) {
                        $updatedone = $DB->set_field("users_updatedhead_records", "updated", 1, ['userhead' => $getdata->id]);
                        if ($updatedone) {
                            // Old child heads delete.
                            $DB->execute("DELETE FROM mdl_users_updatedhead_records
                                        WHERE id IN (SELECT implicitTemp.id from
                                        (SELECT t1.id FROM mdl_users_updatedhead_records as t1,
                                        mdl_users_updatedhead_records as t2
                                        WHERE t1.userid = t2.userid AND t1.userhead != t2.userhead
                                        AND t1.userid = '$userrecord->userid' AND t1.userhead = '$userrecord->userhead'
                                        AND t1.userheadidnumber != t2.userheadidnumber AND
                                        t1.userheadidnumber = '$userrecord->userheadidnumber'
                                        AND t1.updated = '1' AND t2.updated = '1') implicitTemp)");
                        }
                    }
                    if (!empty($datarecords)) {
                        $childusers = implode(",", $datarecords);
                        $records = new \stdClass();
                        $records->id = $getuserdata->id;
                        $records->userid = $getdata->id;
                        $records->childuserids = $childusers;
                        $records->totalchildusers = count($datarecords);
                        $records->timemodified = time();
                        $DB->update_record('usershierarchy_records', $records);
                        $DB->set_field("users_updatedhead_records", "updated", 1, ['userhead' => $getdata->id]);
                        $headteammembers = [];
                        $arrays = all_head_userteam($userrecord->userid);
                        foreach ($arrays as $arraysdata) {
                            // Old child head delete.
                            $DB->execute("DELETE FROM mdl_users_updatedhead_records WHERE id IN
                            (SELECT implicitTemp.id from (SELECT t2.id FROM mdl_users_updatedhead_records as
                            t1,mdl_users_updatedhead_records as t2 WHERE t1.userid = t2.userid AND
                            t1.userhead != t2.userhead AND t1.userid= '$userrecord->userid' AND
                            t1.userhead = '$arraysdata->id' AND t1.userheadidnumber != t2.userheadidnumber AND
                            t1.userheadidnumber = '$arraysdata->idnumber' AND t2.updated = '1' ) implicitTemp)");
                        }
                    }
                }
            }

            if (!empty($arrays)) {
                foreach ($arrays as $data) {
                    if (!empty($data->idnumber && $data->id)) {
                        if ($getuserdata = $DB->get_record('usershierarchy_records', ['userid' => $data->id])) {
                            $pusharray = [];
                            $datarecords = all_userteam($data->idnumber, $data->id);
                            if (!empty($datarecords)) {
                                $childusers = implode(",", $datarecords);
                                $records = new \stdClass();
                                $records->id = $getuserdata->id;
                                $records->userid = $data->id;
                                $records->childuserids = $childusers;
                                $records->totalchildusers = count($datarecords);
                                $records->timemodified = time();
                                $datarecord = $DB->update_record('usershierarchy_records', $records);
                                $DB->set_field("users_updatedhead_records", "updated", 1, ["userhead" => $records->userid]);
                                $headteammembers = [];
                                $arrays = all_head_userteam($userrecord->userid);
                                foreach ($arrays as $arraysdata) {
                                    // Old child heads delete.
                                    $DB->execute("DELETE FROM mdl_users_updatedhead_records WHERE id IN
                                    (SELECT implicitTemp.id from (SELECT t2.id FROM mdl_users_updatedhead_records as t1,
                                    mdl_users_updatedhead_records as t2 WHERE t1.userid = t2.userid AND
                                    t1.userhead != t2.userhead AND t1.userid= '$userrecord->userid' AND
                                    t1.userhead = '$arraysdata->id' AND t1.userheadidnumber != t2.userheadidnumber AND
                                    t1.userheadidnumber = '$arraysdata->idnumber' AND t2.updated = '1' ) implicitTemp)");
                                }
                            }
                        } else {
                            $pusharray = [];
                            $datarecords = all_userteam($data->idnumber, $data->id);
                            if (!empty($datarecords)) {
                                $childusers = implode(",", $datarecords);
                                $records = new \stdClass();
                                $records->userid = $data->id;
                                $records->childuserids = $childusers;
                                $records->totalchildusers = count($datarecords);
                                $records->timemodified = time();
                                $records->timecreated = time();
                                $datarecord = $DB->insert_record('usershierarchy_records', $records);
                                $DB->set_field("users_updatedhead_records", "updated", 1, ["userhead" => $records->userid]);
                            }
                        }
                    }
                }
            }
        }
    }
}
