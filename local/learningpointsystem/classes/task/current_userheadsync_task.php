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
 * users head syncing
 */
class current_userheadsync_task extends \core\task\adhoc_task {
    /**
     * execute function
     */
    public function execute() {
        global $CFG, $DB, $headteammembers, $pusharray;
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
        // Gain 100,000,000 friends on facebook.
        // crash the stock market.
        // Get the custom data.
        // Set the proper user.
        $userrecord = $this->get_custom_data();
        if (!is_teams($userrecord->userheadidnumber, $userrecord->userhead)) {
            $DB->execute("DELETE FROM mdl_usershierarchy_records WHERE userid = '$userrecord->userhead'");
        }
        if (!empty($userrecord->userheadidnumber && $userrecord->userhead)) {
            if ($getuserdata = $DB->get_record('usershierarchy_records', ['userid' => $userrecord->userhead])) {
                $pusharray = [];
                $datarecords = all_userteam($userrecord->userheadidnumber, $userrecord->userhead);
                if (!empty($datarecords)) {
                    $childusers = implode(",", $datarecords);
                    $records = new \stdClass();
                    $records->id = $getuserdata->id;
                    $records->userid = $userrecord->userhead;
                    $records->childuserids = $childusers;
                    $records->totalchildusers = count($datarecords);
                    $records->timemodified = time();
                    $datarecord = $DB->update_record('usershierarchy_records', $records);
                }
            } else {
                $pusharray = [];
                $datarecords = all_userteam($userrecord->userheadidnumber, $userrecord->userhead);
                if (!empty($datarecords)) {
                    $childusers = implode(",", $datarecords);
                    $records = new \stdClass();
                    $records->userid = $userrecord->userhead;
                    $records->childuserids = $childusers;
                    $records->totalchildusers = count($datarecords);
                    $records->timemodified = time();
                    $records->timecreated = time();
                    $datarecord = $DB->insert_record('usershierarchy_records', $records);
                }
            }
        }
    }
}
