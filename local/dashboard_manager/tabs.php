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
 * Index page for the Dashboard Manager plugin.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_login();

$name = required_param('fname', PARAM_TEXT);
$catid = required_param('catid', PARAM_INT);
$tabid = optional_param('tabid', '', PARAM_INT);
global $DB;
$url = $CFG->wwwroot . '/local/dashboard_manager/dashboard_manager.php';
if ($tabid) {
    if (!isset($_POST['course'])) {
        echo 'Please select at least one course';
    } else {
        $data = new stdClass();
        $data->id = $tabid;
        $data->name = $name;
        $data->categoryid = $catid;
        $data->courseid = serialize($_POST['course']);
        $sql = 'UPDATE {category_selector_tabs} SET name=:name , courseid=:courseid WHERE id=:id';
        $updated = $DB->execute($sql, ['name' => $name, 'courseid' => $data->courseid, 'id' => $tabid]);
        if ($updated) {
            redirect($url);
        }
    }
} else if (!empty($name) && empty($tabid)) {
    if (!isset($_POST['course'])) {
        echo 'Please select at least one course';
    } else {
        $data = new stdClass();
        $data->name = $name;
        $data->categoryid = $catid;
        $data->tileid = $catid;
        $data->courseid = serialize($_POST['course']);
        $insert = $DB->insert_record('category_selector_tabs', $data);
        if ($insert) {
            redirect($url, 'Sucessfully Inserted');
        }
    }
} else {
    echo 'Name can\'t empty.';
}
