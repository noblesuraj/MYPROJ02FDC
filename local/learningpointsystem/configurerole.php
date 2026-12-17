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
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('lib.php');
/**
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class create_role_form extends moodleform {
    /**
     * Defines the elements of the form.
     *
     * This function is called by Moodle automatically when building the form.
     * Use it to add form elements, set default values, and add validation rules.
     *
     * @return void
     */
    public function definition() {
        global $DB;
        $mform = $this->_form;
        $id = $this->_customdata['id'];
        $page = $this->_customdata['page'];
        $mform->addElement('text', 'fullname', get_string('fullname', 'local_learningpointsystem'), ['size' => '50']);
        $mform->setType('fullname', PARAM_TEXT);
        $mform->addRule('fullname', get_string('errorfullname', 'local_learningpointsystem'),
                'required', '', 'client', false, false);
        $mform->addElement('text', 'shortname', get_string('shortname', 'local_learningpointsystem'));
        $mform->setType('shortname', PARAM_TEXT);
        $mform->addHelpButton('shortname', 'shortname', 'local_learningpointsystem');
        $mform->addRule('shortname', get_string('errorshortname', 'local_learningpointsystem'),
                'required', '', 'client', false, false);
        $mform->addElement('textarea', 'description', get_string('roledescription', 'local_learningpointsystem'),
                'wrap="virtual" rows="5" cols="50"');
        $mform->setType('description', PARAM_TEXT);
        $mform->addHelpButton('description', 'roledescription', 'local_learningpointsystem');

        $mform->addElement('hidden', 'page', $page);
        $mform->setType('page', PARAM_INT);
        $mform->addElement('hidden', 'id', $id);
        $mform->setType('id', PARAM_INT);
        if ($id) {
            $this->add_action_buttons(true, get_string('update'));
        } else {
            $this->add_action_buttons(true, get_string('save'));
        }
    }

    // Custom validation should be added here.
    /**
     * Performs server-side validation of the form data.
     *
     * This function is called after form submission to validate the input.
     * Return an array of errors, where the key is the element name and the value is the error message.
     *
     * @param array $data Submitted form data.
     * @param array $files Submitted files.
     * @return array An array of error messages, or an empty array if no errors.
     */
    public function validation($data, $files) {
        global $DB;
        $error = parent::validation($data, $files);
        if (empty($data['fullname'])) {
            $error['fullname'] = "Please insert full name.";
        }
        if (empty($data['shortname'])) {
            $error['shortname'] = "Please insert short name.";
        }
        return $error;
    }
}
global $DB;
$id = optional_param('id', 0, PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 10, PARAM_INT);
$suspend = optional_param('hide', 0, PARAM_INT);
$unsuspend = optional_param('show', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_title(get_string('addnewrole', 'local_learningpointsystem'));
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/configurerole.php'));
$PAGE->navbar->add(get_string('roles', 'local_learningpointsystem'),
new moodle_url('/local/learningpointsystem/configurerole.php'));

require_login();
$dashboardroles = '';
if ($suspend) {
    $role = $DB->get_record('program_roles', ['id' => $suspend]);
    if ($role->status == 1) {
        $role->status = 0;
        $DB->update_record('program_roles', $role);
    }
    \core\notification::info(get_string('suspend', 'local_learningpointsystem'));
    redirect(new moodle_url('/local/learningpointsystem/configurerole.php',  ['page' => $page]));
}
if ($unsuspend) {
    $role = $DB->get_record('program_roles', ['id' => $unsuspend]);
    if ($role->status == 0) {
        $role->status = 1;
        $DB->update_record('program_roles', $role);
    }
    \core\notification::info(get_string('unsuspend', 'local_learningpointsystem'));
    redirect(new moodle_url('/local/learningpointsystem/configurerole.php', ['page' => $page]));
}

if ($delete) {
    $DB->delete_records('program_roles', ['id' => $delete]);
    \core\notification::info(get_string('deletedroles', 'local_learningpointsystem'));
    redirect(new moodle_url('/local/learningpointsystem/configurerole.php', ['page' => $page]));
}
if ($id) {
    $dashboardroles = $DB->get_record('program_roles', ['id' => $id]);
}
$mform = new create_role_form('', ['id' => $id, 'page' => $page]);
$mform->set_data($dashboardroles);
if ($mform->is_cancelled()) {
    // Handle form cancel operation, if cancel button is present on form.
    $url = new moodle_url('/local/learningpointsystem/configurerole.php');
    redirect($url);
} else if ($data = $mform->get_data()) {
    // In this case you process validated data. $mform->get_data() returns data posted in form.
    $url = '';
    if ($id) {
        if ($record = $DB->get_record('program_roles', ['id' => $id])) {
            $record->fullname = clean_param($data->fullname, PARAM_TEXT);
            $record->shortname = clean_param($data->shortname, PARAM_TEXT);
            $record->description = clean_param($data->description, PARAM_TEXT);
            $record->timecreated = time();
            $DB->update_record('program_roles', $record);
            \core\notification::info('Role updated');
            $url = new moodle_url('/local/learningpointsystem/configurerole.php', ['page' => $data->page]);
        }
    } else {
        // Insert record.
        $records = new stdClass();
        $sortorder = $DB->get_field('program_roles', 'MAX(sortorder) + 1', []);
        $records->fullname = clean_param($data->fullname, PARAM_TEXT);
        $records->shortname = clean_param($data->shortname, PARAM_TEXT);
        $records->description = clean_param($data->description, PARAM_TEXT);
        $records->sortorder = !empty($sortorder) ? $sortorder : 1;
        $records->status = 1;
        $records->timecreated = time();
        $DB->insert_record('program_roles', $records);
        \core\notification::info('Role created');
        $url = new moodle_url('/local/learningpointsystem/configurerole.php', ['page' => $data->page]);
    }

    redirect($url);
}
echo $OUTPUT->header();
$heading = empty($id)
    ? get_string('addnewrole', 'local_learningpointsystem')
    : get_string('updaterole', 'local_learningpointsystem');
echo html_writer::tag('h2', '<span>'.$heading.'</span>', ['class' => 'page-title clearfix mb-5']);
$mform->display();
$programurl = $CFG->wwwroot . '/local/learningpointsystem/index.php';
$gotodash = html_writer::link($programurl, html_writer::tag('b', 'Go to Training'), ['class' => 'gotod']);
echo $OUTPUT->heading(get_string('rolelist', 'local_learningpointsystem') . $gotodash);
$roles = $DB->get_records('program_roles', [], '', '*', $page * $perpage, $perpage);
if ($roles) {
    $totalrecords = $DB->get_records('program_roles', []);
    $wsoutput = $PAGE->get_renderer('local_learningpointsystem');
    echo $wsoutput->program_roles($roles, $page, $perpage, count($totalrecords));
} else {
    echo html_writer::tag('div', get_string('nothingtodisplay', 'local_learningpointsystem'),
    ['class' => 'alert alert-info text-center mt-5']);
}
echo $OUTPUT->footer();
