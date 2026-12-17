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

defined('MOODLE_INTERNAL') || die;
require_once($CFG->libdir . '/formslib.php');
/**
 * Form class for editing a program in the Learning Point System.
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class editprogram_form extends moodleform {
    /**
     * Defines the form elements for the edit program form.
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;
        $data = $this->_customdata;

        $mform->addElement('text', 'name', get_string('name'), 'size="30"');
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addElement('textarea', 'description', get_string('description', 'local_learningpointsystem'), 'row="10" cols="60"');
        $mform->setType('description', PARAM_TEXT);
        $mform->addElement(
            'textarea',
            'interactions',
            get_string('interactions', 'local_learningpointsystem'),
            ['rows' => 10, 'cols' => 60]
        );
        $mform->setType('interactions', PARAM_TEXT);
        $mform->addElement('hidden', 'id', $data['id'], ['id' => 'programid']);
        $mform->setType('id', PARAM_INT);
        $this->add_action_buttons(false, get_string('saveandnext'));
    }
    /**
     * Custom validation for the edit program form.
     *
     * @param array $data The form data.
     * @param array $files The files submitted.
     * @return array An array of validation errors, if any.
     */
    public function validation($data, $files) {

        $errors = [];
        global $DB;
        if (empty($data['name'])) {
            $errors['name'] = get_string('required');
        }
        return $errors;
    }

}
