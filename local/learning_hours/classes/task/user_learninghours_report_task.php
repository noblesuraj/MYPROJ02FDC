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
 * activelearners.php
 *
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_learning_hours\task;
/**
 * user learning hours report task
 */
class user_learninghours_report_task extends \core\task\adhoc_task {
    /**
     * execute
     */
    public function execute() {
        global $CFG, $DB;
        require_once($CFG->dirroot. '/local/learning_hours/lib.php');
        // Gain 100,000,000 friends on facebook.
        // Crash the stock market.
        // Get the custom data.
        // Set the proper user.
         $data = $this->get_custom_data();
         download_user_learninghours_report($data->learningid, $data->userid);
    }
}
