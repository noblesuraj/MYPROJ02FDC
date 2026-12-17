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
require_once('lib.php');
require_once($CFG->dirroot . '/local/learning_hours/classes/task/user_learninghours_report_task.php');
$id = optional_param('learningid', 0, PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 20, PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_url('/local/learning_hours/userlearninghours.php');
require_login();
$PAGE->set_context($context);
$PAGE->set_title('Learning hours');
$PAGE->set_pagelayout('standard');
$PAGE->set_heading(get_string('learninghoursmanage', 'local_learning_hours'));
if ($download) {
    $params = [];
    $params['learningid'] = $download;
    $params['userid'] = $USER->id;
    // Create an adhoc to generate the user learning hours report.
    $generatefile = new \local_learning_hours\task\user_learninghours_report_task();
    $generatefile->set_custom_data($params);
    // Queue the task for the next run.
    \core\task\manager::queue_adhoc_task($generatefile);
    set_config('user_report_'.$USER->id, USER_DOWNLOAD_REQUEST);
    $url = new moodle_url('/local/learning_hours/userlearninghours.php');
    $message = get_string('message', 'local_learning_hours');
    \core\notification::info($message);
    redirect($url);
}
echo $OUTPUT->header();
echo '<div class="mytraining-page-title text-center"><h2>'.get_string('userlearninghours', 'local_learning_hours').'</h2></div>';
$learninghours = $DB->get_records('learning_hours', ['visible' => 1]);
if ($learninghours) {
    if (is_siteadmin()) {
        if (count($learninghours) > 1) {
            $options = [];
            $options += learning_hours_list($learninghours);
            if (!$id) {
                $learninghours = reset($learninghours);
                $id = $learninghours->id;
            }
            $select = new single_select(new moodle_url('/local/learning_hours/userlearninghours.php'),
            'learningid', $options, $id, []);
            $select->label = get_string('selectlearning', 'local_learning_hours');
            echo html_writer::tag('div', $OUTPUT->render($select), ['class' => 'roledropdown text-center mb-3']);
        } else {
            $learninghours = end($learninghours);
            $id = $learninghours->id;
        }
        $renderer = $PAGE->get_renderer('local_learning_hours');
        echo $renderer->get_all_user_learninghours($id, $page, $perpage);
    }
} else {
    echo html_writer::tag('div', get_string('nothingtodisplay', 'local_learning_hours'),
    ['class' => 'alert alert-info text-center mt-5']);
}
list($filename, $fileurl) = get_report_doc_url($id, $USER->id, 'learning_hours_report');
$url = new moodle_url('/local/learning_hours/userlearninghours.php', ['download' => $id]);
echo '<form action="' . $url . '" method="post" id="teamdownload">';
$buttonname = isset($filename) ? 'Download Latest Report' : 'Download Report';
if (is_string($filename) && !empty($filename)) {
    $status = explode('_', $filename);
} else {
    $status = [];
}
$reportstatus = $DB->get_field('config', 'value', ['name' => 'user_report_' . $USER->id]);
if (($reportstatus == USER_DOWNLOAD_REQUEST)) {
    $filename = isset($filename) ? $filename . ' (older)' : $filename;
    echo html_writer::start_div('form-group row fitem mt-4');
    echo html_writer::start_div('col-md-3 text-right');
    echo html_writer::tag('input', '', ['class' => 'btn btn-secondary', 'value' => $buttonname]);
    echo html_writer::end_div();
    echo html_writer::start_div('col-md-9');
    if (!empty($filename)) {
        echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') . html_writer::link($fileurl,
        $filename), ['class' => 'mt-2']);
    }
    echo html_writer::end_div();
    echo html_writer::end_div();
} else if ($reportstatus == REQUEST_COMPLETED) {
    echo html_writer::start_div('form-group row fitem mt-4');
    echo html_writer::start_div('col-md-3 text-right');
    echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download', 'class' => 'btn btn-secondary',
        'value' => 'Download']);
    echo html_writer::end_div();
    echo html_writer::start_div('col-md-9');
    echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') . html_writer::link($fileurl, $filename),
    ['class' => 'mt-2']);
    echo html_writer::end_div();
    echo html_writer::end_div();
} else {
    echo html_writer::start_div('form-group row fitem mt-4');
    echo html_writer::start_div('col-md-3 text-right');
    echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download', 'class' => 'btn btn-secondary',
        'value' => 'Download']);
    echo html_writer::end_div();
    echo html_writer::end_div();
}

echo $OUTPUT->footer();
