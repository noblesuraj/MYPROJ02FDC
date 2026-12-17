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

defined('MOODLE_INTERNAL') || die;
require_once($CFG->libdir . '/formslib.php');
/**
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class supervisorpoint_form extends moodleform {
    /**
     * Defines the form elements.
     *
     * This method is typically used in Moodle forms to add form fields and structure.
     */
    public function definition() {
        $mform = $this->_form;
        $programid = $this->_customdata['programid'];
        $header = [];
        $header[] = & $mform->createElement('html', '<b>'.get_string('completionpoint', 'local_learningpointsystem').'</b>', '');
        $mform->addGroup(
            $header,
            'availablefromgroup1',
            '<b>' . get_string('completioprogress', 'local_learningpointsystem') . '</b>',
            ' ',
            false
        );
        $availablefromgroup = [];
        $availablefromgroup[] = & $mform->createElement('text', 'ninetoten', '');
        $mform->setType('ninetoten', PARAM_INT);
        $mform->addGroup(
            $availablefromgroup,
            'availablefromgroup1',
            get_string('ninetoten', 'local_learningpointsystem'),
            ' ',
            false
        );
        $availablefromgroup1 = [];
        $availablefromgroup1[] = & $mform->createElement('text', 'seventoeight', '');
        $mform->setType('seventoeight', PARAM_INT);
        $mform->addGroup(
            $availablefromgroup1,
            'availablefromgroup2',
            get_string('seventoeight', 'local_learningpointsystem'),
            ' ',
            false
        );
        $availablefromgroup2 = [];
        $availablefromgroup2[] = & $mform->createElement('text', 'fivetosix', '');
        $mform->setType('fivetosix', PARAM_INT);
        $mform->addGroup(
            $availablefromgroup2,
            'availablefromgroup3',
            get_string('fivetosix', 'local_learningpointsystem'),
            ' ',
            false
        );
        $availablefromgroup3 = [];
        $availablefromgroup3[] = & $mform->createElement('text', 'twentyfivetofifty', '');
        $mform->setType('twentyfivetofifty', PARAM_INT);
        $mform->addGroup(
            $availablefromgroup3,
            'availablefromgroup4',
            get_string('twentyfivetofifty', 'local_learningpointsystem'),
            ' ',
            false
        );
        $availablefromgroup4 = [];
        $availablefromgroup4[] = & $mform->createElement('text', 'lessthantwentyfive', '');
        $mform->setType('lessthantwentyfive', PARAM_INT);
        $mform->addGroup(
            $availablefromgroup4,
            'availablefromgroup5',
            get_string('lessthantwentyfive', 'local_learningpointsystem'),
            ' ',
            false
        );
        $mform->addElement('hidden', 'programid', $programid);
        $mform->setType('programid', PARAM_INT);
        $classarray = ['class' => 'form-submit'];
        $action = [];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', 'Save', $classarray);
        $action[] = $mform->createElement('submit', 'submitbutton', get_string('saveandnext'), $classarray);
        $mform->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * Checks if the "Previous" button was clicked on the form.
     *
     * @return bool True if the previous button was clicked, false otherwise.
     */
    public function is_previous_clicked() {
        $mform = & $this->_form;
        if ($mform->isSubmitted()) {
            if (optional_param('previous', 0, PARAM_RAW)) {
                return true;
            }
        }
        return false;
    }

    // Custom validation should be added here.
    /**
     * Custom form validation logic.
     *
     * @param array $data The submitted form data.
     * @param array $files The submitted files.
     * @return array An array of validation error messages, if any.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if ($data['ninetoten'] < $data['seventoeight']) {
            $errors['availablefromgroup2'] = get_string('valuerror', 'local_learningpointsystem');
        }
        if ($data['seventoeight'] < $data['fivetosix']) {
            $errors['availablefromgroup3'] = get_string('valuerror', 'local_learningpointsystem');
        }
        if ($data['fivetosix'] < $data['twentyfivetofifty']) {
            $errors['availablefromgroup4'] = get_string('valuerror', 'local_learningpointsystem');
        }
        if ($data['twentyfivetofifty'] < $data['lessthantwentyfive']) {
            $errors['availablefromgroup5'] = get_string('valuerror', 'local_learningpointsystem');
        }

        return $errors;
    }

}
