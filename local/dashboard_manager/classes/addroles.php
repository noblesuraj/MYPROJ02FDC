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

require_once('../../../config.php');
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('../lib.php');

/**
 * Page for creating or editing course category name/parent/description.
 *
 * When called with an id parameter, edits the category with that id.
 * Otherwise it creates a new category with default parent from the parent
 * parameter, which may be 0.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Gautam Sharma <gautam.sharma@gmail.com.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 */
class create_role_form extends moodleform {

    /**
     * Defines the form elements.
     */
    protected function definition() {
        global $DB;
        $mform = $this->_form;
        $id = $this->_customdata['id'];
        $page = $this->_customdata['page'];
        $mform->addElement('text', 'fullname', get_string('fullname', 'local_dashboard_manager'), ['size' => '50']);
        $mform->setType('fullname', PARAM_TEXT);
        $mform->addRule('fullname', get_string('errorfullname', 'local_dashboard_manager'), 'required', '', 'client', false, false);
        $mform->addElement('text', 'shortname', get_string('shortname', 'local_dashboard_manager'));
        $mform->setType('shortname', PARAM_TEXT);
        $mform->addHelpButton('shortname', 'shortname', 'local_dashboard_manager');
        $mform->addRule(
            'shortname',
            get_string('errorshortname', 'local_dashboard_manager'),
            'required',
            '',
            'client',
            false,
            false
        );
        $mform->addElement(
            'textarea',
            'description',
            get_string('roledescription', 'local_dashboard_manager'),
            'wrap="virtual" rows="5" cols="50"');
        $mform->setType('description', PARAM_TEXT);
        $mform->addHelpButton('description', 'roledescription', 'local_dashboard_manager');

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
     * Validates custom form data.
     *
     * @param array $data The form data.
     * @param array $files The uploaded files.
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
        if ($DB->get_records('dashboard_roles', ['shortname' => $data['shortname']])) {
            $error['shortname'] = "Shortname must be uniqure.";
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
$PAGE->set_title(get_string('addnewrole', 'local_dashboard_manager'));
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/dashboard_manager/classes/addroles.php'));
$PAGE->navbar->add(get_string('roles', 'local_dashboard_manager'), new moodle_url('/local/dashboard_manager/classes/addroles.php'));

require_login();
admin_externalpage_setup('local_dashboard_manager');
$dashboardroles = '';
if ($suspend) {
    $role = $DB->get_record('dashboard_roles', ['id' => $suspend]);
    if ($role->status == 1) {
        $role->status = 0;
        $DB->update_record('dashboard_roles', $role);
    }
    \core\notification::info(get_string('suspend', 'local_dashboard_manager'));
    redirect(new moodle_url('/local/dashboard_manager/classes/addroles.php',  ['page' => $page]));
}
if ($unsuspend) {
    $role = $DB->get_record('dashboard_roles', ['id' => $unsuspend]);
    if ($role->status == 0) {
        $role->status = 1;
        $DB->update_record('dashboard_roles', $role);
    }
    \core\notification::info(get_string('unsuspend', 'local_dashboard_manager'));
    redirect(new moodle_url('/local/dashboard_manager/classes/addroles.php', ['page' => $page]));
}

if ($delete) {
    $DB->delete_records('dashboard_roles', ['id' => $delete]);
    \core\notification::info(get_string('deletedroles', 'local_dashboard_manager'));
    redirect(new moodle_url('/local/dashboard_manager/classes/addroles.php', ['page' => $page]));
}
if ($id) {
    $dashboardroles = $DB->get_record('dashboard_roles', ['id' => $id]);
}
$mform = new create_role_form('', ['id' => $id, 'page' => $page]);
$mform->set_data($dashboardroles);
if ($mform->is_cancelled()) {
    // Handle form cancel operation, if cancel button is present on form.
    $url = new moodle_url('/local/dashboard_manager/classes/addroles.php');
    redirect($url);
} else if ($data = $mform->get_data()) {
    // In this case you process validated data. $mform->get_data() returns data posted in form.
    $url = '';
    if ($id) {
        if ($record = $DB->get_record('dashboard_roles', ['id' => $id])) {
            $record->fullname = $data->fullname;
            $record->shortname = $data->shortname;
            $record->description = $data->description;
            $record->timecreated = time();
            $DB->update_record('dashboard_roles', $record);
            \core\notification::info('Role updated');
            $url = new moodle_url('/local/dashboard_manager/classes/addroles.php', ['page' => $data->page]);
        }
    } else {
        // Insert record.
        $records = new stdClass();
        $sortorder = $DB->get_field('dashboard_roles', 'MAX(sortorder) + 1', []);
        $records->fullname = $data->fullname;
        $records->shortname = $data->shortname;
        $records->description = $data->description;
        $records->sortorder = !empty($sortorder) ? $sortorder : 1;
        $records->status = 1;
        $records->timecreated = time();
        $DB->insert_record('dashboard_roles', $records);
        \core\notification::info('Role created');
        $url = new moodle_url('/local/dashboard_manager/classes/addroles.php', ['page' => $data->page]);
    }

    redirect($url);
}
echo $OUTPUT->header();
$heading = empty($id) ? get_string('addnewrole', 'local_dashboard_manager') : get_string('updaterole', 'local_dashboard_manager');
echo html_writer::tag('h2', '<span>'.$heading.'</span>', ['class' => 'page-title clearfix mb-5']);
$mform->display();
$dashboardurl = $CFG->wwwroot . '/local/dashboard_manager/dashboard_manager.php';
$gotodash = html_writer::link(
    $dashboardurl,
    html_writer::tag(
        'b',
        get_string('gotodashbordmanager', 'local_dashboard_manager')
    ),
    ['class' => 'gotod']
);

echo $OUTPUT->heading(get_string('rolelist', 'local_dashboard_manager') . $gotodash);
$roles = $DB->get_records('dashboard_roles', [], '', '*', $page * $perpage, $perpage);
if ($roles) {
    $totalrecords = $DB->get_records('dashboard_roles', []);
    $wsoutput = $PAGE->get_renderer('local_dashboard_manager');
    echo $wsoutput->available_roles($roles, $page, $perpage, count($totalrecords));
} else {
    echo html_writer::tag(
        'div',
        get_string('nothingtodisplay', 'local_dashboard_manager'),
        ['class' => 'alert alert-info text-center mt-5']
    );
}

$PAGE->requires->js('/local/dashboard_manager/tab_creation.js');
echo $OUTPUT->footer();

