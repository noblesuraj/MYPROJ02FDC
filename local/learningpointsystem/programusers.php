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

require_once('../../config.php');
require_once('lib.php');
require_once('locallib.php');
require_once('./classes/program.class.php');
global $DB, $PAGE, $USER;
require_login();
$programid = optional_param('program', 0, PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
define('DEFAULT_PAGE_SIZE', 20);
$perpage = optional_param('perpage', DEFAULT_PAGE_SIZE, PARAM_INT);
$userid = optional_param('uid', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('pointdashboard');
$PAGE->set_title(get_string('programuser', 'local_learningpointsystem'));
$PAGE->set_url(new moodle_url('/local/learningpointsystem/programusers.php', ['program' => $programid]));
if (!is_siteadmin()) {
    throw new \moodle_exception(get_string('errormessage', 'local_learningpointsystem'));
}
if ($download) {
    $params = [];
    $params['programid'] = $programid;
    $params['download'] = $download;
    $params['userid'] = $USER->id;
    // Create an adhoc to generate the selection letter/Joining letter.
    $programreport = new \local_learningpointsystem\task\program_user_report_task();
    $programreport->set_custom_data($params);
    // Queue the task for the next run.
    \core\task\manager::queue_adhoc_task($programreport, true);
    if (!$record = $DB->record_exists('program_user_report',
        ['programid' => $programid, 'userid' => $USER->id, 'status' => 0, 'downloadtype' => SELECTED_TEAM_DOWNLOAD])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->programid = $programid;
        $insertrecord->downloadtype = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('program_user_report', $insertrecord);
        $redireturl = new moodle_url('/local/learningpointsystem/programusers.php', ['program' => $programid]);
        redirect($redireturl, get_string('downloadmessage', 'local_learningpointsystem'));
    }
    if (!$record = $DB->record_exists('program_user_report',
        ['programid' => $programid, 'userid' => $USER->id, 'status' => 0, 'downloadtype' => FULL_TEAM_DOWNLOAD])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->programid = $programid;
        $insertrecord->downloadtype = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('program_user_report', $insertrecord);
        $redireturl = new moodle_url('/local/learningpointsystem/programusers.php', ['program' => $programid]);
        redirect($redireturl, get_string('downloadmessage', 'local_learningpointsystem'));
    }
}
$userid = $userid ? $userid : $USER->id;
echo $OUTPUT->header();

// if (user_have_team($userid)) {
//     $myteamurl = new moodle_url('/local/learningpointsystem/myteamprogress.php');
//     echo html_writer::start_tag('div', ['class' => 'myteamprogress-btn text-right mb-2']);
//     echo html_writer::link($myteamurl, get_string('myteamprogress', 'local_learningpointsystem'),
//         ['class' => 'btn btn-warning']);
//     echo html_writer::end_tag('div');
// }
if (is_siteadmin()||user_have_team($userid)) {
    $trainigreporturl = '';
    if (empty($programid)) {
        $program = $DB->get_records('program', ['visible' => 1], 'sortorder ASC', 'id', 0, 1);
        $program = reset($program);
        $tempprogramid = $program->id;
        $trainigreporturl = new moodle_url('/local/learningpointsystem/programusers.php', ['program' => $tempprogramid]);
        $trainiglearnerurl = new moodle_url('/local/learningpointsystem/trainingactivelearners.php',
                            ['program' => $tempprogramid]);
    } else {
        $trainigreporturl = new moodle_url('/local/learningpointsystem/programusers.php', ['program' => $programid]);
        $trainiglearnerurl = new moodle_url('/local/learningpointsystem/trainingactivelearners.php',
                            ['program' => $programid]);
    }
    $activelearnerurl = new moodle_url('/local/learningpointsystem/activelearners.php');
    echo html_writer::start_tag('div', ['class' => 'users-training-report text-right mb-4 d-flex justify-content-center bg-light py-3']);
    if (is_siteadmin()) {
        echo html_writer::link($trainigreporturl, get_string('trainingreport', 'local_learningpointsystem'),
            ['class' => 'btn btn-header-custom active mr-2']);
        echo html_writer::link($trainiglearnerurl, get_string('traininglearnersbtn', 'local_learningpointsystem'),
            ['class' => 'btn btn-header-custom mr-2']);
        echo html_writer::link($activelearnerurl, get_string('activelearnerurl', 'local_learningpointsystem'),
            ['class' => 'btn btn-header-custom mr-2']);
    }
    if (user_have_team($userid)) {
    $myteamurl = new moodle_url('/local/learningpointsystem/myteamprogress.php');
        echo html_writer::link($myteamurl, get_string('myteamprogress', 'local_learningpointsystem'),
            ['class' => 'btn btn-header-custom']);
    }
    echo html_writer::end_tag('div');
}

echo '<div class="db-page-title text-center"><h2>'.get_string('admintrainingreport', 'local_learningpointsystem').'</h2></div>';
$backurl = new moodle_url('/local/learningpointsystem/dashboard.php');
echo html_writer::tag('div', html_writer::link($backurl, '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Dashboard'),
     ['class' => 'text-right mb-2 back-tabs']);
\core\session\manager::write_close();
if ($programid) {
    $program = new program_info($programid);
    $programinfo = $program->get();
    $url = new moodle_url('/local/learningpointsystem/programusers.php', ['program' => $programid, 'perpage' => $perpage]);
    $programusers = $program->get_program_user($page, $perpage);
    $programusers = (object) $programusers;
    $selectlp = program_dropdown();
    if ($selectlp && count($selectlp) > 1) {
        $html = '';
        $select = new single_select(new moodle_url('/local/learningpointsystem/programusers.php'),
        'program', $selectlp, $programid, []);
        $select->label = get_string('selecttraining', 'local_learningpointsystem');
        $select->formid = 'selectprogram';
        $content = $OUTPUT->container_start('db-selectprogrambox mt-3 mb-3 text-center');
        $content .= $OUTPUT->render($select);
        $content .= $OUTPUT->container_end();
        $html .= $content;
        echo $html;
    } else {
        echo '<div class="programname-heading text-center">' . $programinfo->name . '</div>';
    }
    if ($programusers->totalusers > 0) {
        $renderer = $PAGE->get_renderer('local_learningpointsystem');
        $renderer->program_reprot_filter($programid);
        echo html_writer::start_div('program-user-report');
        echo $renderer->program_report_display($programusers, $programid, $page, $perpage);
        echo html_writer::end_div();
        if ($programusers->totalusers <= 500) {
            $params = [];
            $params['programid'] = $programid;
            $params['sesskey'] = sesskey();
            $params['dataformat'] = 'excel';
            $baseurl = new moodle_url('/local/learningpointsystem/download/programuserdownload.php', $params);
            echo html_writer::tag('div', $renderer->download_buttons($baseurl), ['class' => 'text-white mt-3 mb-3']);
        } else {
            $renderer->display_downdoad_button($programid, SELECTED_TEAM_DOWNLOAD);
        }
        $renderer->display_downdoad_button($programid, FULL_TEAM_DOWNLOAD);
    } else {
        $message = 'No user enrolled in this training.';
        \core\notification::info($message);
    }
} else {
    $message = 'This program not available now.';
    \core\notification::warning($message);
}
$PAGE->requires->js_call_amd('local_learningpointsystem/userreport', 'setup');
echo $OUTPUT->footer();
