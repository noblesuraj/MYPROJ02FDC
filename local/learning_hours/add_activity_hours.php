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

require_once('../../config.php');
$id = optional_param('id', 0, PARAM_INT);
$catid = optional_param('catid', 0, PARAM_INT);
require_once($CFG->dirroot.'/local/dashboard_manager/lib.php');
require_once('edit_activity_hours.php');
require_once('lib.php');
require_once($CFG->dirroot . '/course/lib.php');
require_once($CFG->libdir . '/completionlib.php');
$context = context_system::instance();
$PAGE->set_url('/local/learning_hours/add_activity_hours.php');
require_login();
$PAGE->set_context($context);
$PAGE->set_title('Activity Learning hours');
$PAGE->set_pagelayout('admin');
$PAGE->set_heading(get_string('learninghoursmanage', 'local_learning_hours'));
$editrecords = new stdClass();
if ($savedlhs = $DB->get_records('learning_hours_activities', ['categoryid' => $catid, 'learninghoursid' => $id])) {
    foreach ($savedlhs as $courseactivity) {
        $activityarray = (array) json_decode($courseactivity->activities_hours);
        $editactivity = [];
        $enable = [];
        foreach ($activityarray as $k => $value) {
            $editactivity[$k] = $value->hours;
            $enable[$k] = $value->enable;
        }
        $editrecords->hours[$courseactivity->courseid] = $editactivity;
        $editrecords->enablehours[$courseactivity->courseid] = $enable;
    }
}
$mform = new edit_activity_hours('', ['catid' => $catid, 'id' => $id]);
$mform->set_data($editrecords);

global $DB;
if ($mform->is_cancelled()) {
    $url = new moodle_url('/local/learning_hours/index.php');
    redirect($url);
} else if ($formdata = $mform->get_data()) {
    if (isset($formdata->hours)) {
        $data = new stdClass();
        foreach ($formdata->hours as $courseid => $activity) {
            $data->learninghoursid = $formdata->id;
            $data->categoryid = $formdata->catid;
            $data->courseid = $courseid;
            $activitystatus = [];
            foreach ($activity as $id => $act) {
                $enable = $formdata->enablehours[$courseid][$id];
                $activitystatus[$id] = ['hours' => $act, 'enable' => $enable];
            }
            if (!$record = $DB->get_record('learning_hours_activities', ['learninghoursid' => $formdata->id,
                'categoryid' => $formdata->catid, 'courseid' => $courseid])) {
                $data->activities_hours = json_encode($activitystatus);
                $data->timecreated = time();
                $data->timemodified = time();
                $DB->insert_record('learning_hours_activities', $data);
            } else {
                $record->activities_hours = json_encode($activitystatus);
                $record->timemodified = time();
                $DB->update_record('learning_hours_activities', $record);
            }
        }
    }
    $params = [];
    $params['id'] = $formdata->id;
    $params['catid'] = $formdata->catid;
    $url = new moodle_url('/local/learning_hours/add_activity_hours.php', $params);
    redirect($url, get_string('updatesettings', 'local_learning_hours'));
}
echo $OUTPUT->header();
$category = core_course_category::make_categories_list('moodle/category:manage');
$options = ['0' => 'Select'];
$options += visible_category_list($category);
$select = new single_select(new moodle_url('/local/learning_hours/add_activity_hours.php',
['id' => $id]), 'catid', $options, $catid, []);
$select->label = html_writer::tag('b', get_string('selectcat', 'local_learning_hours'));
echo html_writer::tag('div', $OUTPUT->render($select), ['class' => 'bg-light p-3 text-center']);
echo html_writer::start_div('activity-hours-container');
$mform->display();
echo html_writer::end_div();
echo $OUTPUT->footer();
