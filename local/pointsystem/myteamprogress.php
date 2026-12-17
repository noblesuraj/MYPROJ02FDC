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
 * @package    local_pointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
global $DB, $PAGE, $USER;
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/pointsystem/myteamprogress.php'));
$trainingid = optional_param('training', '', PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
$PAGE->set_title('My Team');
$PAGE->set_pagelayout('training');
$PAGE->navbar->add(get_string('leaderboard', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/leaderboard.php', ['training' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
if (!is_siteadmin()) {
        $PAGE->navbar->add(get_string('leaderboard', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/leaderboard.php', ['training' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
}
$PAGE->navbar->add(get_string('myteam', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/myteamprogress.php', ['training' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->requires->js('/local/pointsystem/addrow.js');
if ($download) {
    if (!$record = $DB->record_exists('training_teamuser_report',
    ['trainingid' => $trainingid, 'userid' => $USER->id, 'status' => 0])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->trainingid = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('training_teamuser_report', $insertrecord);
        redirect($CFG->wwwroot . '/local/pointsystem/myteamprogress.php?training='.$trainingid,
        get_string('downloadmessage', 'local_pointsystem'));
    } else {
        redirect($CFG->wwwroot . '/local/pointsystem/myteamprogress.php?training='.$trainingid,
        get_string('downloadmessage', 'local_pointsystem'));
    }
}
echo $OUTPUT->header();
$user = $USER;
$html = '';
$renderer = $PAGE->get_renderer('local_pointsystem');
if (is_siteadmin()) {
    $selectlp = training_dropdown();
} else {
    $selectlp = get_user_training_dropdown($user->id);
}
if ($selectlp) {
    $select = new single_select(new moodle_url('/local/pointsystem/myteamprogress.php'),
    'training', $selectlp, $trainingid, []);
    $select->label = get_string('selectprogram', 'local_pointsystem') . ': ';
    $select->formid = 'selecttraining';
    $content = $OUTPUT->container_start('selecttrainingbox mb-4');
    $content .= $OUTPUT->render($select);
    $content .= $OUTPUT->container_end();
    $html .= $content;
}
if (is_team()) {
    $teampoint = get_yourteam_based_point($user, $trainingid);
    if (!$teampoint) {
        \core\notification::info(get_string('notenrolledteam', 'local_pointsystem'));
    }
}
$backurl = $CFG->wwwroot.'/local/pointsystem/leaderboard.php';
echo html_writer::tag('div', html_writer::link($backurl, 'Go back',
['class' => 'btn btn-secondary']), ['class' => 'text-right']);
echo '<div class="mytraining-page-title text-center"><h2>'.get_string('myteamprogress', 'local_pointsystem').'</h2></div>';
echo $html;
$url = new moodle_url('/local/pointsystem/myteamprogress.php', ['training' => $trainingid, 'download' => $trainingid]);
echo $renderer->display_myteam($trainingid, $page);
if (have_team($USER)) {
    echo '<form action="' . $url . '" method="post" id="teamdownload">';
    list($filename, $url) = get_rainmaker_doc_url($trainingid, $USER->id, 'team_report');
    $buttonname = isset($filename) ? 'Download Latest Report' : 'Download Report';
    $status = explode('_', $filename);
    if ($DB->record_exists('training_teamuser_report', ['trainingid' => $trainingid, 'userid' => $USER->id, 'status' => 0])) {
        $filename = isset($filename) ? $filename . ' (older)' : $filename;
        echo html_writer::start_div('form-group row fitem mt-4');
        echo html_writer::start_div('col-md-3 text-right');
        echo html_writer::tag('input', '', ['class' => 'btn btn-secondary', 'value' => $buttonname]);
        echo html_writer::end_div();
        echo html_writer::start_div('col-md-9');
        if (!empty($filename)) {
            echo html_writer::tag('p', get_string('instruction', 'local_pointsystem').
            html_writer::link($url, $filename), ['class' => 'mt-2']);
        }
        echo html_writer::end_div();
        echo html_writer::end_div();
    } else if (!empty($filename)) {
        echo html_writer::start_div('form-group row fitem mt-4');
        echo html_writer::start_div('col-md-3 text-right');
        echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download', 'class' => 'btn btn-secondary',
            'value' => 'Download']);
        echo html_writer::end_div();
        echo html_writer::start_div('col-md-9');
        echo html_writer::tag('p', get_string('instruction', 'local_pointsystem').
        html_writer::link($url, $filename), ['class' => 'mt-2']);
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
}
echo $OUTPUT->footer();
