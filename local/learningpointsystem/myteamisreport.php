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
require_once('./classes/program.class.php');
global $DB, $PAGE, $USER;
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/learningpointsystem/myteamisreport.php'));
$programid = optional_param('programid', 0, PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
$PAGE->set_title('My Team');
$PAGE->set_pagelayout('pointdashboard');
$PAGE->requires->js_call_amd('local_learningpointsystem/dashboard', 'setup');
$user = $USER;
$html = '';
$renderer = $PAGE->get_renderer('local_learningpointsystem');
$selectlp = program_dropdown();
if (!$programid) {
    $program = $DB->get_records('program', ['visible' => 1], '', '*', 0, 1);
    $program = reset($program);
    $programid = $program->id;
}
if ($selectlp) {
    $select = new single_select(new moodle_url('/local/learningpointsystem/myteamisreport.php'),
              'programid', $selectlp, $programid, []);
    $select->label = get_string('selecttraining', 'local_learningpointsystem');
    $select->formid = 'selectprogram';
    $content = $OUTPUT->container_start('db-selectprogrambox mt-3 mb-3 text-center');
    $content .= $OUTPUT->render($select);
    $content .= $OUTPUT->container_end();
    $html .= $content;
}
if ($download) {
    $params = [];
    $params['programid'] = $programid;
    $params['download'] = $download;
    $params['userid'] = $USER->id;
    // Create an adhoc to generate the selection letter/Joining letter.
    $teamreport = new \local_learningpointsystem\task\team_user_isreport_download();
    $teamreport->set_custom_data($params);
    // Queue the task for the next run.
    \core\task\manager::queue_adhoc_task($teamreport, true);
    if (!$record = $DB->record_exists('program_teamuser_is_report',
        ['programid' => $programid, 'userid' => $USER->id,
        'status' => 0, 'downloadtype' => SELECTED_TEAM_DOWNLOAD])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->programid = $programid;
        $insertrecord->downloadtype = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('program_teamuser_is_report', $insertrecord);
        redirect($CFG->wwwroot . '/local/learningpointsystem/myteamisreport.php?programid=' .
                $programid, get_string('downloadmessage', 'local_learningpointsystem'));
    }
    if (!$record = $DB->record_exists('program_teamuser_is_report',
        ['programid' => $programid, 'userid' => $USER->id,
        'status' => 0, 'downloadtype' => FULL_TEAM_DOWNLOAD])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->programid = $programid;
        $insertrecord->downloadtype = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('program_teamuser_is_report', $insertrecord);
        redirect($CFG->wwwroot . '/local/learningpointsystem/myteamisreport.php?programid=' .
                $programid, get_string('downloadmessage', 'local_learningpointsystem'));
    }
}
echo $OUTPUT->header();
$backurl = new moodle_url('/local/learningpointsystem/dashboard.php');
echo html_writer::tag('div', html_writer::link($backurl, '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back to Dashboard'),
     ['class' => 'text-right mb-2 back-tabs']);
echo '<div class="db-page-title text-center"><h2>' . get_string('myteamisreport', 'local_learningpointsystem') . '</h2></div>';
echo $html;
if ($interactions = $DB->get_record('program', ['id' => $programid])->interactions && is_courseisreport_enable($programid)) {
    echo html_writer::div($interactions, 'alert alert-info');
}
$getuserschild = $DB->get_record('usershierarchy_records', ['userid' => $user->id]);
$getusersrecords = explode(",", $getuserschild->childuserids);
$useridata = [];
foreach ($getusersrecords as $useriddata) {
    if (user_have_program($useriddata , $programid) && is_courseisreport_enable($programid)) {
        $useridata[] = $useriddata;
    }
}
if ($useridata) {
    echo html_writer::tag('div', get_string('nofomemebers', 'local_learningpointsystem',
         count($useridata)), ['class' => 'text-white text-right mb-2']);
    $renderer->display_myteamisreport($useridata, $programid, $page, count($useridata));
    $renderer->display_teamdowndoad_isreport_button($programid);
} else {
    echo html_writer::tag('div', get_string('notenrolledorisreportteam', 'local_learningpointsystem'),
         ['class' => 'alert alert-info mt-5']);
}
echo $OUTPUT->footer();
