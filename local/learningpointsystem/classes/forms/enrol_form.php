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
defined('MOODLE_INTERNAL') || die();
/**
 * Form class for enrolling users into a program.
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class enrol_form extends moodleform {
    /**
     * Defines navigation buttons for the enrolment navigation form.
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;
        $id = $this->_customdata['programid'];
        $mform->addElement('html', '<div class="userenrol-btn">');
        $mform->addElement(
            'submit',
            'enroluser',
            get_string('enrolusers', 'local_learningpointsystem'),
            [
                'class'       => 'enrolusersbutton enrol_program',
                'data-toggle' => 'modal',
            ]
        );
        $url = new moodle_url('/local/learningpointsystem/classes/uploaduser.php', ['programid' => $id]);
        $mform->addElement('html', html_writer::link($url, get_string('uploaduser', 'local_learningpointsystem')). '<br>');
        $url = new moodle_url('/local/learningpointsystem/traininguser_template.csv', []);
        $mform->addElement('static', 'description', '', '<a href="'.$url.'">Download sample csv file(comma separated)</a>');
        $mform->addElement('hidden', 'programid', $id);
        $mform->setType('programid', PARAM_INT);
        $mform->addElement('html', '</div>');
    }

}
/**
 * Navigation form used in the enrolment process.
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class enrol_navigation_form extends moodleform {
    /**
     * Defines navigation buttons for the enrolment navigation form.
     *
     * @return void
     */
    public function definition() {
        $mform3 = $this->_form;
        $programid = $this->_customdata['programid'];
        $mform3->addElement('hidden', 'programid', $programid);
        $mform3->setType('programid', PARAM_INT);
        $classarray = ['class' => 'form-submit'];
        $action[] = $mform3->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform3->createElement('submit', 'next', get_string('saveandnext'), $classarray);
        $mform3->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * Checks if the 'Previous' button was clicked.
     *
     * @return bool True if clicked, false otherwise.
     */
    public function is_previous_clicked() {
        $mform3 = & $this->_form;
        if ($mform3->isSubmitted()) {
            if (optional_param('previous', 0, PARAM_RAW)) {
                return true;
            }
        }
        return false;
    }
    /**
     * Checks if the 'Next' button was clicked.
     *
     * @return bool True if clicked, false otherwise.
     */
    public function is_next_clicked() {
        $mform3 = & $this->_form;
        if ($mform3->isSubmitted()) {
            if (optional_param('next', 0, PARAM_RAW)) {
                return true;
            }
        }
        return false;
    }

}
