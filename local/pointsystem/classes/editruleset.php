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
require_once('editruleset_form.php');
require_once('course_search_form.php');
global $CFG, $DB, $OUTPUT;

require_login();
$training = required_param('trainingid', PARAM_INT);
$move = optional_param('moveup', 0, PARAM_INT);
$down = optional_param('down', 0, PARAM_INT);
$traininginfo = new training_info($training);
$training = $traininginfo->get();

$context = context_system::instance();
require_capability('local/pointsystem:manage_training', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/pointsystem/classes/editruleset.php', ['trainingid' => $training->id]));
$PAGE->set_title(get_string('managerules', 'local_pointsystem'));
$PAGE->requires->js_call_amd('local_pointsystem/pointsystem', 'setup');
$PAGE->navbar->add(get_string('managetraining', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/edittraining.php', ['id' => $training->id]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('managerules', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/editruleset.php', ['trainingid' => $training->id]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$mform = new editruleset_form('', ['training' => $training->id]);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/pointsystem/classes/edittraining.php', ['id' => $training->id]));
}
if ($move && !empty($training)) {
    $up = 'up';
    $tablename = "local_training_set";
    $tilestatus = set_swaprecords($tablename, $move, $training->id, $up);
}
if ($down && !empty($training)) {
    $dwn = 'down';
    $tablename = "local_training_set";
    $tilestatus = set_swaprecords($tablename, $down, $training->id, $dwn);
}
if ($data = $mform->get_data()) {
    $sets = clean_param_array($_POST['trainingsets'], PARAM_ALPHANUMEXT);
    $setsdata = clean_param_array($_POST['set'], PARAM_RAW_TRIMMED, true);
    $submitbutton = false;
    if (isset($data->submitbutton)) {
        $submitbutton = true;
    }
    foreach ($sets as $setidentity) {
        $setdata = (object) $setsdata[$setidentity];
        if ($setdata) {
            $transaction = $DB->start_delegated_transaction();
            $trainingset = new training_set();
            $newset = new stdClass();
            $newset->name = $setdata->name;
            $newset->set_identity = $setidentity;
            $newset->training = $training->id;
            $newset->timemodified = time();
            $newset->mandatory = isset($setdata->mandatory) ? 1 : 0;
            $newset->completeany = isset($setdata->completeany) ? $setdata->completeany : 0;
            $newset->completeactivities = isset($setdata->completeactivities) ? $setdata->completeactivities : 0;
            $newset->instruction = $setdata->instruction;
            if (!$data = $DB->get_record('local_training_set', ['set_identity' => $setidentity,
                'training' => $training->id])) {
                // Add new set.
                $sortorder = $DB->get_field('local_training_set', 'MAX(sortorder) + 1', ['training' => $training->id]);
                $newset->sortorder = !empty($sortorder) ? $sortorder : 1;
                $newset->timecreated = time();
                $trainingsetid = $trainingset->add($newset);
            } else {
                // Update set.
                $newset->id = $data->id;
                $trainingset->update($newset);
                $trainingsetid = $data->id;
            }
            if ($trainingsetid) {
                // Add rule: Complete no. of activities out of course activities.
                if (is_array($setdata->any) && $setdata->any) {
                    foreach ($setdata->any as $courseid => $value) {
                        if ($value != '') {
                            $coursconditon = 'courseconditionbtw_' . $courseid;
                            $setitem = new stdClass();
                            $setitem->setid = $trainingsetid;
                            $setitem->type = ANY_RULE;
                            $setitem->course = $courseid;
                            $setitem->total_activities = $setdata->totalactivities[$courseid];
                            $setitem->complete_any = $value;
                            $setitem->activities = implode(',', $setdata->allactivities[$courseid]);
                            $setitem->complete_activities = 0;
                            $setitem->cousecondition = $setdata->$coursconditon;
                            $setitem->timemodified = time();
                            $params = ['setid' => $trainingsetid, 'course' => $courseid];
                            if (!$data = $DB->get_record('local_training_rule_set', $params)) {  // Adding new rule set.
                                 $sortorder = $DB->get_field('local_training_rule_set', 'MAX(sortorder) + 1',
                                 ['setid' => $trainingsetid]);
                                 $setitem->sortorder = !empty($sortorder) ? $sortorder : 1;
                                 $setitem->timecreated = time();
                                $trainingset->add_rule($setitem);
                            } else {
                                // Update existing rule set.
                                $setitem->id = $data->id;
                                $trainingset->update_rule($setitem);
                            }
                        }
                    }
                }
                // Add rule: need to complete all the selected activities.
                if (isset($setdata->activities) && is_array($setdata->activities) && $setdata->activities) {
                    foreach ($setdata->activities as $courseid => $activites) {
                        if ($activites) {
                            $coursconditon = 'courseconditionbtw_' . $courseid;
                            $setitem = new stdClass();
                            $setitem->setid = $trainingsetid;
                            $setitem->type = ACTIVITY_RULE;
                            $setitem->course = $courseid;
                            $setitem->total_activities = $setdata->totalactivities[$courseid];
                            $setitem->activities = implode(',', $setdata->allactivities[$courseid]);
                            $setitem->complete_activities = implode(',', $activites);
                            $setitem->complete_any = 0;
                            $setitem->cousecondition = $setdata->$coursconditon;
                            $setitem->timemodified = time();
                            $params = ['setid' => $trainingsetid, 'course' => $courseid];
                            if (!$data = $DB->get_record('local_training_rule_set', $params)) {  // Adding new rule set.
                                $sortorder = $DB->get_field('local_training_rule_set', 'MAX(sortorder) + 1',
                                ['setid' => $trainingsetid]);
                                $setitem->sortorder = !empty($sortorder) ? $sortorder : 1;
                                $setitem->timecreated = time();
                                $trainingset->add_rule($setitem);
                            } else {
                                // Update existing rule set.
                                $setitem->id = $data->id;
                                $trainingset->update_rule($setitem);
                            }
                        }
                    }
                }
            }
            $transaction->allow_commit();
        }
    }
    if ($submitbutton) {
         redirect(new moodle_url('/local/pointsystem/classes/editpoint.php', ['trainingid' => $training->id]));
    } else {
         redirect(new moodle_url('/local/pointsystem/classes/editruleset.php', ['trainingid' => $training->id]));
    }
}
echo $OUTPUT->header();
show_tabs('trainingset');
echo html_writer::start_tag('div', ['class' => 'training-setup-container']);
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
echo $OUTPUT->render_from_template('local_pointsystem/courses_modal', ['courses_search' => $data]);
echo html_writer::end_tag('div');
echo html_writer::end_tag('div');
echo $OUTPUT->footer();
