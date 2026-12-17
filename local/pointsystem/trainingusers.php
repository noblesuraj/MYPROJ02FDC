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
require_once('lib.php');
require_once('classes/manage_table.php');
$trainingid = optional_param('training', 0, PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
define('DEFAULT_PAGE_SIZE', 20);
$perpage = optional_param('perpage', DEFAULT_PAGE_SIZE, PARAM_INT);
global $DB, $PAGE, $USER;
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('training');
$PAGE->set_title(get_string('traininguser', 'local_pointsystem'));
$PAGE->set_url(new moodle_url('/local/pointsystem/trainingusers.php'));
$PAGE->navbar->add(get_string('leaderboard', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/leaderboard.php', ['training' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('traininguser', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/trainingusers.php', ['training' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
if ($download) {
    if (!$record = $DB->record_exists('training_user_report', ['trainingid' => $download, 'status' => 0])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->trainingid = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('training_user_report', $insertrecord);
        redirect($CFG->wwwroot . '/local/pointsystem/trainingusers.php?training='.$trainingid,
        get_string('downloadmessage', 'local_pointsystem'));
    } else {
        redirect($CFG->wwwroot . '/local/pointsystem/trainingusers.php?training='.$trainingid,
        get_string('downloadmessage', 'local_pointsystem'));
    }
}
 echo $OUTPUT->header();
 echo '<div class="mytraining-page-title text-center"><h2>Training Report</h2></div>';
 $trainingname = $DB->get_record('local_training', ['id' => $trainingid, 'visible' => 1]);
 \core\session\manager::write_close();
if ($trainingid && $trainingname) {
     echo '<div class="text-center"><h4>'.$trainingname->name.'</h2></div>';
     $backurl = $CFG->wwwroot . '/local/pointsystem/leaderboard.php?training='.$trainingid;
     echo html_writer::tag('div', html_writer::link($backurl, 'Go back',
     ['class' => 'btn btn-secondary']), ['class' => 'text-right']);
    $url = new moodle_url('/local/pointsystem/trainingusers.php', ['training' => $trainingid, 'perpage' => $perpage]);
    $trainingusers = new local_training_manage_table($trainingid);
    $trainingusers->define_baseurl($url);
    ob_start();
    $trainingusers->out($perpage, true);
    $traininguserhtml = ob_get_contents();
    ob_end_clean();
    echo html_writer::tag('p', get_string('participantscount', 'moodle', $trainingusers->totalrows));
    echo $traininguserhtml;
    $url = $CFG->wwwroot . '/local/pointsystem/trainingusers.php?training=' . $trainingid . '&download=' . $trainingid;
    echo '<form action="' . $url . '" method="post" id="unenrol_user">';
    if (is_siteadmin()) {
        list($filename, $url) = get_rainmaker_doc_url($trainingid, $USER->id, 'rainmaker_docs');
        $buttonname = isset($filename) ? 'Download Latest Report' : 'Download Report';
        $status = explode('_', $filename);
        if ($DB->record_exists('training_user_report', ['trainingid' => $trainingid, 'status' => 0])) {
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
} else {
     $message = 'This training not available now.';
     \core\notification::warning($message);
}
echo $OUTPUT->footer();
