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
 * activelearners.php
 *
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
require_once($CFG->libdir . '/formslib.php');
/**
 * add learning hours
 */
class add_learninghours extends moodleform {
    /**
     * definition
     */
    public function definition() {
        $mform = $this->_form;
        $data = $this->_customdata;
        if ($data['id']) {
            $mform->addElement('header', '', get_string('updateconfigurelhs', 'local_learning_hours'));
            $mform->addElement('hidden', 'id', $data['id']);
            $mform->setType('id', PARAM_INT);
        } else {
             $mform->addElement('header', '', get_string('configurelhs', 'local_learning_hours'));
        }
        $mform->addElement('text', 'name', get_string('name'), 'size="30"');
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $programs = $this->get_training_program();
        if ($programs) {
            $select = $mform->addElement('select', 'programid', 'Select training program', $programs);
            $select->setMultiple(true);
        }
        $mform->addElement('textarea', 'description', get_string('description', 'local_learning_hours'), 'row="10" cols="60"');
        $mform->setType('description', PARAM_TEXT);
        if ($data['id']) {
            $this->add_action_buttons(true, get_string('update'));
        } else {
            $this->add_action_buttons(true, get_string('save'));
        }
    }
    /**
     * validation
     */
    public function validation($data, $files) {
        $errors = [];
        if (empty($data['name'])) {
            $errors['name'] = get_string('required');
        }
        return $errors;
    }
    /**
     * get training program
     */
    public function get_training_program() {
        global $DB;
        $programs = '';
        $dbman = $DB->get_manager();
        $table = "program";
        if ($dbman->table_exists($table)) {
            $programs = $DB->get_records_menu($table, ['visible' => 1]);
        }
        return $programs;
    }

}
