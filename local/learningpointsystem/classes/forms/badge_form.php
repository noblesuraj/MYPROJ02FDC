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
 * Form class for creating and editing badges in the Learning Point System.
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class badge_form extends moodleform {
    /**
     * Defines the form elements for the badge form.
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;
        $programid = $this->_customdata['programid'];
        $editid = $this->_customdata['id'];
        global $DB;
        $sets = $DB->get_records_menu('program_set', ['parentsetidentity' => 0, 'program' => $programid], '', 'id,name');
        $setslist = ['Select'] + $sets;
        $mform->addElement('select', 'setid', 'Select set', $setslist);
        $mform->addElement('text', 'badgename', 'Badge name');
        $mform->setType('badgename', PARAM_TEXT);
        $imageoptions = ['maxbytes' => 262144, 'accepted_types' => ['web_image']];
        $mform->addElement(
            'filemanager',
            'setbadgeimage_filemanager',
            get_string('image', 'local_learningpointsystem'),
            null,
            $imageoptions
        );
        $mform->addRule('setbadgeimage_filemanager', null, 'required');

        $mform->addElement('hidden', 'programid', $programid);
        $mform->setType('programid', PARAM_INT);
        $mform->addElement('hidden', 'id', $editid);
        $mform->setType('id', PARAM_INT);
        $classarray = ['class' => 'form-submit'];
        $action = [];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', get_string('save'), $classarray);
        $action[] = $mform->createElement('submit', 'submitbutton', get_string('saveandnext'), $classarray);
        $mform->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * Checks whether the 'Previous' button was clicked.
     *
     * @return bool True if 'Previous' was clicked, false otherwise.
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
    /**
     * Custom validation for the badge form.
     *
     * @param array $data The form data.
     * @param array $files The files submitted.
     * @return array An array of errors, or empty if none.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        return $errors;
    }

}
