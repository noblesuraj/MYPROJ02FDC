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
 * edit acitivity hour
 */
class edit_activity_hours extends moodleform {
    /**
     * definition
     */
    public function definition() {
        $mform = $this->_form;
        $catid = $this->_customdata['catid'];
        $id = $this->_customdata['id'];
        $courses = get_cat_courses($catid);
        $activityflag = 0;
        if ($courses && $catid) {
            $header[] = & $mform->createElement('html', '<div><b>'.get_string('learningtime',
            'local_learning_hours').'</b></div>', '');
            $mform->addGroup($header, 'headergroup', '<b>' . get_string('courses', 'local_learning_hours') . '</b>', ' ', false);
            foreach ($courses as $course) {
                $completion = new completion_info($course);
                $cmactivities = $completion->get_activities();
                $availablefromgroup = [];
                if (count($cmactivities) > 0) {
                    foreach ($cmactivities as $activity) {

                        $availablefromgroup[] = & $mform->createElement(
                            'html',
                            '<div class="activity-box d-flex align-items-center">'
                        );

                        $availablefromgroup[] = & $mform->createElement(
                            'advcheckbox',
                            'enablehours['.$course->id.']['.$activity->id.']',
                            '',
                            '',
                            '',
                            [0, 1]
                        );
                        $mform->setType(
                            'enablehours['.$course->id.']['.$activity->id.']',
                            PARAM_BOOL
                        );

                        $availablefromgroup[] = & $mform->createElement(
                            'text',
                            'hours['.$course->id.']['.$activity->id.']',
                            $activity->name
                        );
                        $mform->setType(
                            'hours['.$course->id.']['.$activity->id.']',
                            PARAM_FLOAT
                        );

                        $availablefromgroup[] = & $mform->createElement(
                            'static',
                            'name['.$activity->id.']',
                            '',
                            $activity->name
                        );

                        $mform->disabledIf(
                            'hours['.$course->id.']['.$activity->id.']',
                            'enablehours['.$course->id.']['.$activity->id.']',
                            'notchecked'
                        );

                        $availablefromgroup[] = & $mform->createElement(
                            'html',
                            '</div>'
                        );
                    }

                    $mform->addGroup(
                        $availablefromgroup,
                        'courseactivity['.$course->id.']',
                        $course->fullname,
                        ' ',
                        false
                    );
                    $activityflag++;
                }
            }
        }
        if ($activityflag > 0) {
            $mform->addElement('hidden', 'id', $id);
            $mform->setType('id', PARAM_INT);
            $mform->addElement('hidden', 'catid', $catid);
            $mform->setType('catid', PARAM_INT);
            $this->add_action_buttons(true, get_string('save'));
        }
    }
    /**
     * Custom validation should be added here
     */
    public function validation($data, $files) {
        return [];
    }
}
