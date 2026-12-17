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
require_once('./forms/supervisorpoint_form.php');
require_login();
$programid = optional_param('programid', 0, PARAM_INT);
$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/classes/supervisorpoint.php', ['programid' => $programid]));
$PAGE->set_title(get_string('supervisorpoint', 'local_learningpointsystem'));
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
$PAGE->navbar->add(get_string('programenrollment', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');
$PAGE->navbar->add(get_string('supervisorpoint', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/supervisorpoint.php', ['programid' => $programid]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');
global $DB;
$point = $DB->get_record('program_supervisorpoint', ['program' => $programid]);
$mform = new supervisorpoint_form('', ['programid' => $programid]);
$mform->set_data($point);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid]));
}
if ($data = $mform->get_data()) {
    $submitbutton = false;
    if (isset($data->submitbutton)) {
        $submitbutton = true;
    }
    if (!$supervisor = $DB->get_record('program_supervisorpoint', ['program' => $data->programid])) {
        $records = new stdClass();
        $records->ninetoten = $data->ninetoten;
        $records->program = $data->programid;
        $records->seventoeight = $data->seventoeight;
        $records->fivetosix = $data->fivetosix;
        $records->twentyfivetofifty = $data->twentyfivetofifty;
        $records->lessthantwentyfive = $data->lessthantwentyfive;
        $DB->insert_record('program_supervisorpoint', $records);
        if ($submitbutton) {
            redirect(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
        } else {
             \core\notification::info(get_string('insertrecord', 'local_learningpointsystem'));
            redirect(new moodle_url('/local/learningpointsystem/classes/supervisorpoint.php', ['programid' => $programid]));
        }
    } else {
        $records = new stdClass();
        $records->id = $supervisor->id;
        $records->ninetoten = $data->ninetoten;
        $records->program = $data->programid;
        $records->seventoeight = $data->seventoeight;
        $records->fivetosix = $data->fivetosix;
        $records->twentyfivetofifty = $data->twentyfivetofifty;
        $records->lessthantwentyfive = $data->lessthantwentyfive;
        $DB->update_record('program_supervisorpoint', $records);
        if ($submitbutton) {
            redirect(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
        } else {
             \core\notification::info(get_string('updaterecord', 'local_learningpointsystem'));
            redirect(new moodle_url('/local/learningpointsystem/classes/supervisorpoint.php', ['programid' => $programid]));
        }
    }
}
echo $OUTPUT->header();
program_tabs($programid, 'supervisorpoint');
$mform->display();
echo $OUTPUT->footer();
