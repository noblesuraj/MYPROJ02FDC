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

defined('MOODLE_INTERNAL') || die();

/**
 * [Short description of what this file does].
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Gautam Sharma <gautam.sharma@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
require_login();
admin_externalpage_setup('local_dashboard_manager');
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->libdir . '/adminlib.php');
require_once('../lib.php');

/**
 * Form for editing course restrictions.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Gautam Sharma
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class edit_courserestrictions_form extends moodleform {

    /**
     * Defines the form fields for course restrictions.
     */
    protected function definition() {
        $mform = $this->_form;
        $catid = $this->_customdata['catid'];
        $page = $this->_customdata['page'];
        $perpage = $this->_customdata['perpage'];
        $tabid = $this->_customdata['tabid'];
        global $DB;
        $courses = [];
        $title = '';
        if ($tabid) {
             $courses = get_tabscourses($tabid, $catid);
        } else {
             $courses = get_cat_courses($catid, $page, $perpage);
        }
        $title = $DB->get_field('category_selector',  'name', ['categoryid' => $catid]);
        if ($tabid) {
            $title .= ' / '.$DB->get_field('category_selector_tabs', 'name', ['id' => $tabid]);
        }
        $mform->addElement('header', '', $title);
        $mform->addElement('header', 'rolerestriction', get_string('configurerole', 'local_dashboard_manager'));
        $header[] = & $mform->createElement('html', '<div><b>'.get_string('allow', 'local_dashboard_manager').'</b></div>', '');
        $header[] = & $mform->createElement('html', '<div><b>'.get_string('roles', 'local_dashboard_manager').'</b></div>', '');
        $mform->addGroup($header, 'headergroup', '<b>'.get_string('courses', 'local_dashboard_manager').'</b>', ' ', false);

        foreach ($courses as $course) {
            $availablefromgroup = [];
            $roles = $DB->get_field('category_selector', 'rolesids', ['suspended' => 0, 'categoryid' => $catid]);
            $options = [];
            $roles = json_decode($roles);
            foreach ($roles as $role) {
                $rolename = $DB->get_record('dashboard_roles', ['id' => $role]);
                if ($rolename) {
                    $options[$rolename->id] = $rolename->fullname;
                }
            }
            $availablefromgroup[] = & $mform->createElement('checkbox', 'allowroles['.$course->id.']', '');
            $select = & $mform->createElement('select', 'customrole_'.$course->id, 'Select roles', $options, ['size' => 5]);
            $availablefromgroup[] = $select;
            $select->setMultiple(true);
            $mform->addGroup($availablefromgroup, 'availablefromgroup1_' . $course->id, $course->fullname, ' ', false);
            $mform->disabledIf('customrole_'.$course->id.'[]', 'allowroles['.$course->id.']', 'notchecked');
        }
        $mform->addElement('hidden', 'catid', $catid);
        $mform->setType('catid', PARAM_INT);
        $mform->addElement('hidden', 'tabid', $tabid);
        $mform->setType('tabid', PARAM_INT);
        $mform->addElement('hidden', 'page', $page);
        $mform->setType('page', PARAM_INT);
        $mform->addElement('hidden', 'perpage', $perpage);
        $mform->setType('perpage', PARAM_INT);
        $this->add_action_buttons(true, 'Save');
    }
    // Perform some extra moodle validation.
    /**
     * Custom validation for the form.
     *
     * @param array $data Form data.
     * @param array $files Files uploaded with the form.
     * @return array An array of errors, or an empty array if none.
     */
    public function validation($data, $files) {
        global $DB, $CFG;
        $errors = parent::validation($data, $files);
        if (isset($data['allowroles'])) {
            foreach ($data['allowroles'] as $k => $v) {
                $key = 'customrole_'.$k;
                if (empty($data[$key])) {
                    $select = $key.'[]';
                    $errors['availablefromgroup1_'.$k] = "Please selct at least one role.";
                }
            }
        }
        return $errors;
    }
}
