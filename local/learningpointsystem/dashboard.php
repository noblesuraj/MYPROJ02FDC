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
$programid = optional_param('programid', 0, PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
$userid = optional_param('userid', 0, PARAM_INT);

global $DB, $PAGE, $USER, $OUTPUT;
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('pointdashboard');
$PAGE->set_title(get_string('dashboard', 'local_learningpointsystem'));
$PAGE->set_url(new moodle_url('/local/learningpointsystem/dashboard.php'));
$renderer = $PAGE->get_renderer('local_learningpointsystem');
$userid = $userid ? $userid : $USER->id;
$programname = '';

if (empty($programid)) {
    $programid = get_first_enrolled_program();
}
if ($programid) {
    $programinfo = new program_info($programid);
    $program = $programinfo->get();
    $programname = $program->name;
}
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

$pageheading = html_writer::start_tag('div', ['class' => 'db-page-title text-center']);
$pageheading .= html_writer::tag('h2', get_string('browsecourse', 'local_learningpointsystem'));
$pageheading .= html_writer::tag('p', get_string('browsecoursesub', 'local_learningpointsystem'));
$pageheading .= html_writer::end_tag('div');
echo $pageheading;

$html = '';
$userprograms = get_user_program_dropdown($userid);
if (count($userprograms) > 1) {
    $programname = '';
    $select = new single_select(new moodle_url('/local/learningpointsystem/dashboard.php'),
             'programid', $userprograms, $programid, []);
    $select->label = get_string('selecttraining', 'local_learningpointsystem');
    $select->formid = 'selectprogram';
    $content = $OUTPUT->container_start('db-selectprogrambox mb-4 text-center');
    $content .= $OUTPUT->render($select);
    $content .= $OUTPUT->container_end();
    $html .= $content;
    echo $html;
}


if ($programid) {
    echo $renderer->dashboarddisplay($programid, $userid, true);
} else {
    echo html_writer::tag('div', get_string('notenrolled', 'local_learningpointsystem'), ['class' => 'alert alert-info']);
}

// Show popup notification when user login.
echo popup_notification_plugin();


$PAGE->requires->js_call_amd('local_learningpointsystem/dashboard', 'setup');
echo $OUTPUT->footer();
