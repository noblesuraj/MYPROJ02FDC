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

require_once('../../../config.php');
require_once('../lib.php');
require_once('training.class.php');
require_once('enrol_user_form.php');
require_once('enrol_form.php');
require_once('manage_table.php');
require_once($CFG->libdir . '/formslib.php');
require_login();
define('DEFAULT_PAGE_SIZE', 20);
$trainingid = optional_param('trainingid', 0, PARAM_INT);
$perpage = optional_param('perpage', DEFAULT_PAGE_SIZE, PARAM_INT); // How many per page.
$context = context_system::instance();
require_capability('local/pointsystem:manage_training', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/pointsystem/classes/enrol.php', ['trainingid' => $trainingid, 'perpage' => $perpage]));
$PAGE->set_title(get_string('trainingenrollment', 'local_pointsystem'));
$PAGE->navbar->add(get_string('managetraining', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/edittraining.php', ['id' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('managerules', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/editruleset.php', ['trainingid' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('managepoint', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/editpoint.php', ['trainingid' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('trainingenrollment', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/enrol.php', ['trainingid' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->requires->js_call_amd('local_pointsystem/enrolment', 'setup');
$PAGE->requires->js_call_amd('local_pointsystem/manage', 'init');
$mform3 = new enrol_navigation_form('', ['trainingid' => $trainingid]);

if ($mform3->is_previous_clicked()) {
    redirect(new moodle_url('/local/pointsystem/classes/editpoint.php', ['trainingid' => $trainingid]));
}
if ($mform3->is_next_clicked()) {
    redirect(new moodle_url('/local/pointsystem/classes/supervisorpoint.php', ['trainingid' => $trainingid]));
}
 core_php_time_limit::raise();
 // Increase memory limit.
raise_memory_limit(MEMORY_EXTRA);
$mform = new enrol_form('', ['trainingid' => $trainingid]);
echo $OUTPUT->header();
echo html_writer::start_tag('div', ['class' => 'training-setup-container']);
show_tabs('assigntraining');
echo html_writer::start_tag('div', ['class' => 'tab-content']);
$mform->display();
echo '<ul class="nav nav-tabs" id="tileTab" role="tablist">
         <li class="nav-item">
         <a class="nav-link active" id="tab1-tab" data-toggle="tab" href="#tab1" role="tab"
         aria-controls="tab1" aria-selected="true">Enrolled User</a>
         </li>
       <li class="nav-item">
        <a class="nav-link" id="tab2-tab" data-toggle="tab" href="#tab2" role="tab"
        aria-controls="tab2" aria-selected="false">Enrolled Cohorts</a>
       </li>
      </ul>';
echo '<div class="tab-content" id="tileTabContent">
        <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
	<div class="user-list">';
        $url = new moodle_url('/local/pointsystem/classes/enrol.php', ['trainingid' => $trainingid, 'perpage' => $perpage]);
        $participanttable = new local_pointsystem_manage_table($trainingid);
        $participanttable->define_baseurl($url);
        ob_start();
        $participanttable->out($perpage, true);
        $participanttablehtml = ob_get_contents();
        ob_end_clean();
        echo html_writer::tag('p', get_string('participantscount', 'local_pointsystem', $participanttable->totalrows));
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
echo $OUTPUT->help_icon('withselectedusers', 'local_pointsystem');
echo html_writer::tag('label', get_string("withselectedusers"), ['for' => 'formactionid']);
echo html_writer::select($displaylist, 'formaction', '', ['' => 'choosedots'], ['id' => 'formactionid']);

echo '<input type="hidden" name="training" value="' . $trainingid . '" />';
echo '<noscript style="display:inline">';
echo '<div><input type="submit" value="' . get_string('ok') . '" /></div>';
echo '</noscript>';
echo '</div></div>';
echo '</form>';
echo '</div>';
$PAGE->requires->js_call_amd('local_pointsystem/manage', 'init');
echo '</div>';
echo '<div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">';
$renderer = $PAGE->get_renderer('local_pointsystem');
echo $renderer->cohort_enrolment_list($trainingid);
echo '</div></div>';
$mform3->display();
$mform2 = new enrol_user_in_set_form('', ['trainingid' => $trainingid]);
ob_start();
$mform2->display();
$data = ob_get_contents();
ob_end_clean();
echo $OUTPUT->render_from_template('local_pointsystem/user_modal', ['user_search' => $data]);
echo html_writer::end_tag('div');
echo html_writer::end_tag('div');
echo $OUTPUT->footer();
