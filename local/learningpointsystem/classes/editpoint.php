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
require_once('./forms/editpoint_form.php');
require_login();
$programid = optional_param('programid', 0, PARAM_INT);
$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/classes/editpoint.php', ['programid' => $programid]));
$PAGE->set_title(get_string('managepoint', 'local_learningpointsystem'));
$PAGE->navbar->add(get_string('manageprogram', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/editprogram.php', ['id' => $programid]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');
$PAGE->navbar->add(get_string('managerules', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/editruleset.php', ['programid' => $programid]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');
$PAGE->navbar->add(get_string('managepoint', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/editpoint.php', ['programid' => $programid]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');

$mform = new editpoint_form('', ['programid' => $programid]);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/learningpointsystem/classes/setrole.php', ['programid' => $programid]));
}
$setdata = point_setdata($programid);
$mform->set_data($setdata);
if ($data = $mform->get_data()) {
    global $DB;
    $sets = $data->set;
    foreach ($sets as $setid => $setconfig) {
        $setconfig = (object) $setconfig;
        if (!$records = $DB->get_record('set_learninghourspoint', ['programid' => $data->programid, 'setid' => $setid])) {
            $record = new stdClass();
            $record->learninghours = $setconfig->learninghours;
            $record->incompletionpoint = isset($setconfig->incompletionpoint) ? $setconfig->incompletionpoint : null;
            $record->learningpoint = isset($setconfig->learningpoint) ? $setconfig->learningpoint : null;
            $record->perhours = isset($setconfig->perhours) ? $setconfig->perhours : null;
            $record->point = isset($setconfig->point) ? $setconfig->point : null;
            $record->setid = $setid;
            $record->programid = $data->programid;
            $record->hourspointenable = $data->hourspointenable;
            $record->timemodified = time();
            $record->timecreated = time();
            $DB->insert_record('set_learninghourspoint', $record);
        } else {
            $records->learninghours = $setconfig->learninghours;
            $records->incompletionpoint = (isset($setconfig->incompletionpoint)) ? $setconfig->incompletionpoint : null;
            $records->learningpoint = isset($setconfig->learningpoint) ? $setconfig->learningpoint : null;
            $records->perhours = isset($setconfig->perhours) ? $setconfig->perhours : null;
            $records->point = isset($setconfig->point) ? $setconfig->point : null;
            $records->hourspointenable = $data->hourspointenable;
            $records->timemodified = time();
            $DB->update_record('set_learninghourspoint', $records);
        }
    }
    if (isset($data->submitbutton)) {
        redirect(new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid]));
    } else {
        redirect(new moodle_url('/local/learningpointsystem/classes/editpoint.php', ['programid' => $programid]));
    }
}
echo $OUTPUT->header();
program_tabs($programid, 'programsetpoint');
$mform->display();
echo $OUTPUT->footer();
