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

require_once('../../../config.php');
require_once('../lib.php');
require_once('../locallib.php');
require_once('program.class.php');
require_once('./forms/enrol_user_form.php');
require_once('./forms/enrol_form.php');
require_once('manage_table.php');
require_login();
define('DEFAULT_PAGE_SIZE', 20);
$programid = required_param('programid', PARAM_INT);
$perpage = optional_param('perpage', DEFAULT_PAGE_SIZE, PARAM_INT); // How many per page.
$usersync = optional_param('sync', 0, PARAM_INT);

$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(
    new moodle_url(
        '/local/learningpointsystem/classes/enrol.php',
        [
            'programid' => $programid,
            'perpage' => $perpage,
        ]
    )
);
$PAGE->set_title(get_string('programenrollment', 'local_learningpointsystem'));
$PAGE->navbar->add(get_string(
    'manageprogram', 'local_learningpointsystem'),
    new moodle_url('/local/learningpointsystem/classes/editprogram.php',
    ['id' => $programid]), navigation_node::TYPE_CUSTOM, 'myprogram');
$PAGE->navbar->add(
    get_string('managerules', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/editruleset.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->navbar->add(
    get_string('managepoint', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/editpoint.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->navbar->add(
    get_string('programenrollment', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/enrol.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->requires->js_call_amd('local_learningpointsystem/manage', 'init');

if ($usersync) {
    // Task.
    // $params = [);.
    // $params['programid'] = $programid;.
    // Create an adhoc to generate the selection letter/Joining letter.
    // $usersync = new \local_learningpointsystem\task\user_enrolment_sync();.
    // $usersync->set_custom_data($params);.
    // Queue the task for the next run.
    // \core\task\manager::queue_adhoc_task($usersync, true);.

    if ($synstatus = $DB->get_record('program_enrolment_sync', ['programid' => $programid, 'syncstatus' => 1])) {
        $synstatus->syncstatus = 0;
        $synstatus->timemodified = time();
        $DB->update_record('program_enrolment_sync', $synstatus);
    } else {
        // Create log.
        $record = new stdClass();
        $record->programid = $programid;
        $record->syncstatus = 0;
        $record->timemodified = time();
        $record->timecreated = time();
        $DB->insert_record('program_enrolment_sync', $record);
    }
    $url = new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid]);
    $message = get_string('usersyncinfo', 'local_learningpointsystem');
    \core\notification::info($message);
    redirect($url);
}
$mform3 = new enrol_navigation_form('', ['programid' => $programid]);

if ($mform3->is_previous_clicked()) {
    redirect(new moodle_url('/local/learningpointsystem/classes/editpoint.php', ['programid' => $programid]));
}
if ($mform3->is_next_clicked()) {
    redirect(new moodle_url('/local/learningpointsystem/classes/supervisorpoint.php', ['programid' => $programid]));
}

core_php_time_limit::raise();
// Increase memory limit.
raise_memory_limit(MEMORY_EXTRA);
$mform = new enrol_form('', ['programid' => $programid]);
echo $OUTPUT->header();
echo html_writer::start_tag('div', ['class' => 'program-setup-container']);
program_tabs($programid, 'assignprogram');
echo html_writer::start_tag('div', ['class' => 'tab-content']);
$mform->display();
if ($synstatus = $DB->get_record('program_enrolment_sync', ['programid' => $programid, 'syncstatus' => 0])) {
    echo html_writer::span(
        get_string('synccontinue', 'local_learningpointsystem'),
        'btn btn-info',
        [
            'class' => 'btn btn-info',
            'role' => 'button',
        ]
    );
} else {
    $url = new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid, 'sync' => 1]);
    echo html_writer::link(
        $url,
        get_string('enrolsync', 'local_learningpointsystem'),
        [
            'class' => 'btn btn-info',
            'role'  => 'button',
        ]
    );
}
echo '<div class="tab-content" id="tileTabContent">
        <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
	<div class="user-list">';
$url = new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid, 'perpage' => $perpage]);
$participanttable = new local_learningpointsystem_manage_table($programid);
$participanttable->define_baseurl($url);
ob_start();
$participanttable->out($perpage, true);
$participanttablehtml = ob_get_contents();
ob_end_clean();
echo html_writer::tag('p', get_string('participantscount', 'local_learningpointsystem', $participanttable->totalrows));
echo '<form action="../unenroluser.php" method="post" id="unenrol_user">';
echo '<div>';
echo '<input type="hidden" name="sesskey" value="' . sesskey() . '" />';
echo '<input type="hidden" name="returnto" value="' . s($PAGE->url->out(false)) . '" />';

echo $participanttablehtml;
echo '<br /><div class="buttons">';
echo html_writer::start_tag('div', ['class' => 'btn-group']);
echo html_writer::tag('input', "", ['type' => 'button', 'id' => 'checkallonpage', 'class' => 'btn btn-secondary',
    'value' => get_string('selectall')]);
echo html_writer::tag('input', "", ['type' => 'button', 'id' => 'checknone', 'class' => 'btn btn-secondary',
    'value' => get_string('deselectall')]);
echo html_writer::end_tag('div');
$displaylist = [];

$displaylist['deleteselectedusers'] = 'Delete selected user enrolments';
echo $OUTPUT->help_icon('withselectedusers', 'local_learningpointsystem');
echo html_writer::tag('label', get_string("withselectedusers"), ['for' => 'formactionid']);
echo html_writer::select($displaylist, 'formaction', '', ['' => 'choosedots'], ['id' => 'formactionid']);

echo '<input type="hidden" name="program" value="' . $programid . '" />';
echo '<noscript style="display:inline">';
echo '<div><input type="submit" value="' . get_string('ok') . '" /></div>';
echo '</noscript>';
echo '</div></div>';
echo '</form>';
echo '</div>';
$PAGE->requires->js_call_amd('local_learningpointsystem/manage', 'init');
echo '</div>';
echo '</div>';
$mform3->display();
$context = context_system::instance();
$arguments = ['contextid' => $context->id, 'programid' => $programid];
$PAGE->requires->js_call_amd('local_learningpointsystem/userenrolment', 'init', [$arguments]);
echo html_writer::end_tag('div');
echo html_writer::end_tag('div');
echo $OUTPUT->footer();
