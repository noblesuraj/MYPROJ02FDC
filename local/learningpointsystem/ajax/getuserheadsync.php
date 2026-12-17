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
 * @author     Rakesh
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
global $DB, $CFG;

require_login();

use local_learningpointsystem\task;
if (!isloggedin()) {
    redirect($return);
}

$selectvalues = optional_param_array('select', null, PARAM_INT);
if (!empty($selectvalues)) {
     sort($selectvalues);
    foreach ($selectvalues as $selectvalue) {
        $data = $DB->get_record('users_updatedhead_records', ['id' => $selectvalue]);
        $adhocgradesync = new task\quick_userheadsync_task();
        $adhocgradesync->set_component('quick_userhead_sync');
        $adhocgradesync->set_custom_data([
            'id' => $data->id,
            'userid' => $data->userid,
            'userhead' => $data->userhead,
            'userheadidnumber' => $data->userheadidnumber,
        ]);
        \core\task\manager::queue_adhoc_task($adhocgradesync, true);
    }
}


