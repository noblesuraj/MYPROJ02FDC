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
require_once('program.class.php');
require_once('./forms/editruleset_form.php');
require_once('course_search_form.php');
global $CFG, $DB, $OUTPUT;

require_login();
$programid = required_param('programid', PARAM_INT);
$setid = optional_param('setid', 0, PARAM_INT);
$move = optional_param('moveup', 0, PARAM_INT);
$down = optional_param('down', 0, PARAM_INT);
$programinfo = new program_info($programid);
$program = $programinfo->get();

$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/classes/editruleset.php', ['programid' => $program->id]));
$PAGE->set_title(get_string('managerules', 'local_learningpointsystem'));
$PAGE->requires->js_call_amd('local_learningpointsystem/learningpointsystem', 'setup');
$PAGE->navbar->add(get_string('manageprogram', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/editprogram.php', ['id' => $program->id]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');
$PAGE->navbar->add(get_string('managerules', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/editruleset.php', ['programid' => $program->id]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');
$mform = new editruleset_form('', ['program' => $program->id]);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/learningpointsystem/classes/editprogram.php', ['id' => $program->id]));
}
if ($move && !empty($program)) {
    $up = 'up';
    $tablename = "program_set";
    $tilestatus = set_program_swaprecords($tablename, $move, $program->id, $setid, $up);
    redirect(new moodle_url('/local/learningpointsystem/classes/editruleset.php?programid='.$programid));
}
if ($down && !empty($program)) {
    $dwn = 'down';
    $tablename = "program_set";
    $tilestatus = set_program_swaprecords($tablename, $down, $program->id, $setid, $dwn);
    redirect(new moodle_url('/local/learningpointsystem/classes/editruleset.php?programid='.$programid));
}
if ($data = $mform->get_data()) {
    $sets = clean_param_array($_POST['programsets'], PARAM_ALPHANUMEXT);
    $setsdata = clean_param_array($_POST['set'], PARAM_RAW_TRIMMED, true);
    $subsetsdata = '';
    if (isset($_POST['subset'])) {
        $subsetsdata = clean_param_array($_POST['subset'], PARAM_RAW_TRIMMED, true);
    }
    $submitbutton = false;

    if (isset($data->submitbutton)) {
        $submitbutton = true;
    }
    foreach ($sets as $setidentity) {
        $setdata = (object) $setsdata[$setidentity];
        $subsetsetdata = isset($subsetsdata[$setidentity]) ? $subsetsdata[$setidentity]['parentsetid'] : 0;
        if ($setdata) {
            $transaction = $DB->start_delegated_transaction();
            $programset = new program_set();
            $newset = new stdClass();
            $newset->name              = clean_param($setdata->name, PARAM_TEXT);
            $newset->set_identity      = $setidentity;
            $newset->parentsetidentity = $subsetsetdata;
            $newset->program           = $program->id;
            $newset->timemodified      = time();
            $newset->mandatory         = isset($setdata->mandatory) ? 1 : 0;
            $newset->instruction       = clean_param($setdata->instruction, PARAM_TEXT);
            if (!$data = $DB->get_record('program_set', ['set_identity' => $setidentity, 'program' => $program->id])) {
                // Add new set.
                $parentsetidentity = $subsetsetdata ? $subsetsetdata : 0;
                $sortorder = $DB->get_field('program_set', 'MAX(sortorder) + 1',
                ['program' => $program->id, 'parentsetidentity' => $parentsetidentity]);
                $newset->sortorder = !empty($sortorder) ? $sortorder : 1;
                $newset->timecreated = time();
                $programsetid = $programset->add($newset);
            } else {
                // Update set.
                $newset->id = $data->id;
                $programset->update($newset);
                $programsetid = $data->id;
            }
              $transaction->allow_commit();
            if ($programsetid) {
                // Add rule: Complete no. of activities out of course activities.
                if (isset($setdata->any) && is_array($setdata->any) && $setdata->any) {
                    foreach ($setdata->any as $courseid => $value) {
                        if ($value != '') {
                            $setitem = new stdClass();
                            $setitem->setid = $programsetid;
                            $setitem->type = ANY_SELECTED_ACTIVITY_RULE;
                            $setitem->course = $courseid;
                            $setitem->total_activities = $setdata->totalactivities[$courseid];
                            $setitem->complete_any = $value;
                            $setitem->activities = implode(',', $setdata->allactivities[$courseid]);
                            $setitem->complete_activities = 0;
                            $setitem->timemodified = time();
                            $params = ['setid' => $programsetid, 'course' => $courseid];
                            if (!$data = $DB->get_record('program_rule_set', $params)) {  // Adding new rule set.
                                 $sortorder = $DB->get_field('program_rule_set',
                                 'MAX(sortorder) + 1', ['setid' => $programsetid]);
                                 $setitem->sortorder = !empty($sortorder) ? $sortorder : 1;
                                 $setitem->timecreated = time();
                                 $programset->add_rule($setitem);
                            } else {
                                // Update existing rule set.
                                $setitem->id = $data->id;
                                $programset->update_rule($setitem);
                            }
                        }
                    }
                }
                // Add rule: need to complete all the selected activities.
                if (isset($setdata->activities) && is_array($setdata->activities) && $setdata->activities) {
                    foreach ($setdata->activities as $courseid => $activites) {
                        if ($activites) {
                            $setitem = new stdClass();
                            $setitem->setid = $programsetid;
                            $setitem->type = SELECTED_ACTIVITY_RULE;
                            $setitem->course = $courseid;
                            $setitem->total_activities = $setdata->totalactivities[$courseid];
                            $setitem->activities = implode(',', $setdata->allactivities[$courseid]);
                            $setitem->complete_activities = implode(',', $activites);
                            $setitem->complete_any = 0;
                            $setitem->timemodified = time();
                            $params = ['setid' => $programsetid, 'course' => $courseid];
                            if (!$data = $DB->get_record('program_rule_set', $params)) {  // Adding new rule set.
                                $sortorder = $DB->get_field('program_rule_set',
                                'MAX(sortorder) + 1', ['setid' => $programsetid]);
                                $setitem->sortorder = !empty($sortorder) ? $sortorder : 1;
                                $setitem->timecreated = time();
                                $programset->add_rule($setitem);
                            } else {
                                // Update existing rule set.
                                $setitem->id = $data->id;
                                $programset->update_rule($setitem);
                            }
                        }
                    }
                }
            }

        }
    }
    if ($submitbutton) {
        redirect(new moodle_url('/local/learningpointsystem/classes/setrole.php', ['programid' => $program->id]));
    } else {
        redirect(new moodle_url('/local/learningpointsystem/classes/editruleset.php', ['programid' => $program->id]));
    }
}
echo $OUTPUT->header();
program_tabs($programid, 'programset');
echo html_writer::start_tag('div', ['class' => 'program-setup-container']);
echo html_writer::start_tag('div', ['class' => 'tab-content']);
$mform->display();
$courses = $DB->get_records('course', ['enablecompletion' => 1, 'visible' => 1]);
$datalist = new ArrayIterator();
foreach ($courses as $course) {
    if ($course->category > 0) {
        $courseslist['courseid'] = $course->id;
        $courseslist['fullname'] = $course->fullname;
        $datalist[] = $courseslist;
    }
}
$mform2 = new course_search_form();
ob_start();
$mform2->display();
$data = ob_get_contents();
ob_end_clean();
echo $OUTPUT->render_from_template('local_learningpointsystem/courses_modal', ['courses_search' => $data]);
echo html_writer::end_tag('div');
echo html_writer::end_tag('div');
echo $OUTPUT->footer();
