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
require_once('./forms/setrole_form.php');
require_login();
$programid = optional_param('programid', 0, PARAM_INT);
$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/classes/setrole.php', ['programid' => $programid]));
$PAGE->set_title(get_string('manageroles', 'local_learningpointsystem'));
$PAGE->navbar->add(
    get_string('manageprogram', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/editprogram.php',
        ['id' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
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
    get_string('manageroles', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/setrole.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);

if (!$roles = $DB->get_records('program_roles')) {
    echo $OUTPUT->header();
    program_tabs($programid, 'programsetroles');
    $url = new moodle_url('/local/learningpointsystem/configurerole.php');
    echo html_writer::link($url, 'Please configure role', ['style' => 'text-align: center;']);
    echo $OUTPUT->footer();
    die;
}
$mform = new setrole_form('', ['programid' => $programid]);
$setdata = get_setroledata($programid);
$mform->set_data($setdata);

if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/learningpointsystem/classes/editruleset.php', ['programid' => $programid]));
}
if ($data = $mform->get_data()) {
    global $DB;
    $setconfig = $data->set;
    if ($setconfig) {
        foreach ($setconfig as $setid => $courses) {
            foreach ($courses as $cid => $roles) {
                $params = [];
                $params['setid'] = $setid;
                $params['courseid'] = $cid;
                $params['programid'] = $data->programid;
                if (!$record = $DB->get_record('program_setroleconfig', $params)) {
                    $record = new stdClass();
                    $record->programid = $data->programid;
                    $record->setid = $setid;
                    $record->courseid = $cid;
                    $record->roles = implode(',', $roles);
                    $record->active = isset($data->allowroles[$setid][$cid]) ? $data->allowroles[$setid][$cid] : 0;
                    $record->timemodified = time();
                    $record->timecreated = time();
                    $DB->insert_record('program_setroleconfig', $record);
                } else {
                    $record->courseid = $cid;
                    $record->roles = implode(',', $roles);
                    $record->active = isset($data->allowroles[$setid][$cid]) ? $data->allowroles[$setid][$cid] : 0;
                    $record->timemodified = time();
                    $DB->update_record('program_setroleconfig', $record);
                }
            }
        }
    }
    if (isset($data->save)) {
        redirect(new moodle_url('/local/learningpointsystem/classes/setrole.php', ['programid' => $programid]));
    } else {
        redirect(new moodle_url('/local/learningpointsystem/classes/editpoint.php', ['programid' => $programid]));
    }
}
echo $OUTPUT->header();
program_tabs($programid, 'programsetroles');
$mform->display();
echo $OUTPUT->footer();
