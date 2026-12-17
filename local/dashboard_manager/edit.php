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
 * Edit tab modal content.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

require_login(); // Require user to be logged in.

$tabid = required_param('tabid', PARAM_INT);
global $DB;
$data = $DB->get_record('category_selector_tabs', ['id' => $tabid]);
$data->courseid = unserialize($data->courseid);
$out = '';
$out .= '<div class="modal-body">
               Tabs Name: <input type="text" id="name" name="fname" value="' . $data->name . '"><br>
         <fieldset><legend>Choose your interests</legend>';
$checkbox = '';
$courses = get_courses($data->categoryid);
$tabs = tabs_courses($data->categoryid);
$disable = 'disabled';
foreach ($courses as $course) {
    if (in_array($course->id, $data->courseid)) {
        $checkbox .= '<div>';
        $checkbox .= '<input type="checkbox" id="scale' . $course->id . '" name="course[]" value="' . $course->id . '" checked/>
        <label for="scales1">' . $course->fullname . '</label>
    </div>';
    } else {
        if (in_array($course->id, $tabs)) {
            $checkbox .= '<div>';
            $checkbox .= '<input type="checkbox" id="scale' . $course->id .
            '" name="course[]" value="' . $course->id . '"' . $disable . '/>
        <label for="scales1">' . $course->fullname . '</label></div>';
        } else {
            $checkbox .= '<div>';
            $checkbox .= '<input type="checkbox" id="scale' . $course->id . '" name="course[]" value="' . $course->id . '"/>
        <label for="scales1">' . $course->fullname . '</label></div>';
        }
    }
}

$out .= $checkbox;
$out .= '<div><input type="hidden" id="custId" name="catId" value="' . $data->categoryid . '">
            </div></div>';
echo $out;
