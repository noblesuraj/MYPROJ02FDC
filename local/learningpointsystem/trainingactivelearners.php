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
$PAGE->set_url(new moodle_url('/local/learningpointsystem/trainingactivelearners.php', ['program' => $programid]));
if (!is_siteadmin()) {
    throw new \moodle_exception(get_string('errormessage', 'local_learningpointsystem'));
}
if ($download) {
    learner_download_request($programid, $download);
}

if (empty($programid)) {
    $programid = get_first_enrolled_program();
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
            ['class' => 'btn btn-header-custom mr-2']);
        echo html_writer::link($trainiglearnerurl, get_string('traininglearnersbtn', 'local_learningpointsystem'),
            ['class' => 'btn btn-header-custom active mr-2']);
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

echo '<div class="db-page-title text-center"><h2>'.get_string('traininglearnersreport', 'local_learningpointsystem').'</h2></div>';
$backurl = new moodle_url('/local/learningpointsystem/dashboard.php');
echo html_writer::tag('div', html_writer::link($backurl,
     '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Dashboard'),
     ['class' => 'text-right mb-2 back-tabs']);
\core\session\manager::write_close();
if ($programid) {
    $program = new program_info($programid);
    $programinfo = $program->get();
    $url = new moodle_url('/local/learningpointsystem/trainingactivelearners.php',
           ['program' => $programid, 'perpage' => $perpage]);
    $programusers = $program->get_enrol_activelearner($page, $perpage);
    $programusers = (object) $programusers;
    $selectlp = program_dropdown();
    if ($selectlp && count($selectlp) > 1) {
        $html = '';
        $select = new single_select(new moodle_url('/local/learningpointsystem/trainingactivelearners.php'),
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
        echo html_writer::start_div('program-user-report');
        echo $renderer->program_activelearners_display($programusers, $programid, $page, $perpage);
        echo html_writer::end_div();
        if ($programusers->totalusers <= 500) {
            $params = [];
            $params['programid'] = $programid;
            $params['sesskey'] = sesskey();
            $params['dataformat'] = 'excel';
            $baseurl = new moodle_url('/local/learningpointsystem/download/training_learners_download.php', $params);
            echo html_writer::tag('div', $renderer->download_buttons($baseurl), ['class' => 'text-white mt-3 mb-3']);
        } else {
            $renderer->training_learner_downdoad_button($programid, SELECTED_TEAM_DOWNLOAD);
        }
        $renderer->training_learner_downdoad_button(0, FULL_TEAM_DOWNLOAD);
    } else {
        $message = 'No user enrolled in this training.';
        echo html_writer::tag('p', $message, ['class' => "alert alert-info alert-block fade in "]);
    }
} else {
    $message = 'This program not available now.';
      echo html_writer::tag('p', $message, ['class' => "alert alert-info alert-block fade in "]);
}
echo $OUTPUT->footer();
