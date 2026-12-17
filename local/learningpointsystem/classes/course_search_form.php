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
class course_search_form extends moodleform {
    /**
     * Defines the form elements.
     *
     * This method is typically used in Moodle forms to add form fields and structure.
     */
    public function definition() {
        global $DB;
        $mform = $this->_form;
        $searchcourses = $DB->get_records('course', ['enablecompletion' => 1, 'visible' => 1]);
        $courseslist = [];
        foreach ($searchcourses as $course) {
            $courseslist[$course->id] = $course->fullname;
        }
        $options = [
            'multiple' => true,
            'noselectionstring' => get_string('allcourses', 'search'),
        ];
        $mform->addElement('autocomplete', 'courseids', '', $courseslist, $options);
    }

}
