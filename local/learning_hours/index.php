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
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @author     Deependra Kumar Singh (deependra.singh@ballisticlearning.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('add_learninghours.php');
require_once('lib.php');
$id = optional_param('id', 0, PARAM_INT);
$suspend = optional_param('hide', 0, PARAM_INT);
$unsuspend = optional_param('show', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_url('/local/learning_hours/index.php');
require_login();
admin_externalpage_setup('addlearninghours');
$PAGE->set_context($context);
$PAGE->set_title('Learning hours');
$PAGE->set_pagelayout('admin');
$PAGE->set_heading(get_string('learninghoursmanage', 'local_learning_hours'));
// For hide/show.
if ($suspend) {
    $learninghour = $DB->get_record('learning_hours', ['id' => $suspend]);
    if ($learninghour->visible == 1) {
        $learninghour->visible = 0;
        $DB->update_record('learning_hours', $learninghour);
    }
    \core\notification::info(get_string('lhshide', 'local_learning_hours', $learninghour->name));
    redirect(new moodle_url('/local/learning_hours/index.php'));
}
if ($unsuspend) {
    $learninghour = $DB->get_record('learning_hours', ['id' => $unsuspend]);
    if ($learninghour->visible == 0) {
        $learninghour->visible = 1;
        $DB->update_record('learning_hours', $learninghour);
    }
    \core\notification::info(get_string('lhsshow', 'local_learning_hours', $learninghour->name));
    redirect(new moodle_url('/local/learning_hours/index.php'));
}
if ($delete) {
    $DB->delete_records('learning_hours', ['id' => $delete]);
    \core\notification::info(get_string('lhsdelete', 'local_learning_hours'));
    redirect(new moodle_url('/local/learning_hours/index.php'));
}
$mform = new add_learninghours('', ['id' => $id]);
if ($id) {
    $learninghours = $DB->get_record('learning_hours', ['id' => $id]);
    $learninghours->description = $learninghours->intro;
    if (!empty($learninghours->programid)) {
        $learninghours->programid = json_decode($learninghours->programid, true);
    } else {
        $learninghours->programid = [];
    }
    $mform->set_data($learninghours);
}
$url = new moodle_url('/local/learning_hours/index.php');
if ($mform->is_cancelled()) {
     redirect($url);
} else if ($data = $mform->get_data()) {
    $learnighours = new stdClass();
    $learnighours->name = $data->name;
    $learnighours->intro = $data->description;
    $learnighours->visible = 1;
    $learnighours->timemodified = time();
    if (!empty($data->programid)) {
        $learnighours->programid = json_encode($data->programid);
    }
    if (empty($data->id)) {
        // Add new training.
        $learnighours->timecreated = time();
        $DB->insert_record('learning_hours', $learnighours);
    } else {
        // Update existing training info.
        $learnighours->id = $data->id;
        $DB->update_record('learning_hours', $learnighours);
    }
    redirect($url);
}
echo $OUTPUT->header();
echo $mform->display();
$records = $DB->get_records('learning_hours');
if ($records) {
    $lhoutput = $PAGE->get_renderer('local_learning_hours');
    $lhoutput->learning_hours($records);
}
echo $OUTPUT->footer();
