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
 * @package    local_pointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
/**
 * enrol form
 */
class enrol_form extends moodleform {
    /**
     * definition
     */
    public function definition() {
        $mform = $this->_form;
        $id = $this->_customdata['trainingid'];
        $mform->addElement('html', '<div class="userenrol-btn">');
        $mform->addElement('button', 'enroluser', get_string('enrolusers', 'local_pointsystem'),
        ['class' => 'btn btn-secondary', 'data-toggle' => 'modal']);
        $mform->addElement('button', 'enrolcohort', get_string('enrolcohorts', 'local_pointsystem'),
        ['class' => 'btn btn-secondary', 'data-toggle' => 'modal']);
        $mform->addElement('hidden', 'trainingid', $id);
        $mform->setType('trainingid', PARAM_INT);
        $mform->addElement('html', '</div>');
    }

}
/**
 * enrol navigation form
 */
class enrol_navigation_form extends moodleform {
    /**
     * definition
     */
    public function definition() {
        $mform3 = $this->_form;
        $trainingid = $this->_customdata['trainingid'];
        $mform3->addElement('hidden', 'trainingid', $trainingid);
        $mform3->setType('trainingid', PARAM_INT);
        $classarray = ['class' => 'form-submit'];
        $action[] = $mform3->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform3->createElement('submit', 'next', get_string('saveandnext'), $classarray);
        $mform3->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * previous click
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
     * next click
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
