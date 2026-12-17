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
require_once($CFG->libdir . '/formslib.php');
/**
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setrole_form extends moodleform {
    /**
     * Defines navigation buttons for the enrolment navigation form.
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;
        $programid = $this->_customdata['programid'];
        global $DB;
        $setclass = new program_set(null, $programid);
        $sets = $setclass->get_program_sets();
        $roles = $DB->get_records_menu('program_roles');
        $mform->addElement('html', '<div id="setaccordion_point" class="courseset-accordion rulepoints-box mt-4">');
        foreach ($sets as $set) {
            $rules = $setclass->get_rules($set->id);
            $mform->addElement('html', '<div class="card" id="headername' . $set->set_identity . '">');
            $mform->addElement(
            'html',
            '<div class="card-header" id="heading-' . $set->set_identity . '">' .
                '<h5 class="mb-0 collapsed" ' .
                    'data-toggle="collapse" ' .
                    'data-target="#collapse-' . $set->set_identity . '" ' .
                    'aria-expanded="false" ' .
                    'aria-controls="collapse-' . $set->set_identity . '">' .
                        $set->name .
                '</h5>' .
            '</div>'
            );
            $mform->addElement(
                'html',
                '<div id="collapse-' . $set->set_identity . '" class="collapse" ' .
                'aria-labelledby="heading-' . $set->set_identity . '" ' .
                'data-parent="#setaccordion_point">'
            );
            $mform->addElement('html', '<div class="card-body listofsets" id="' . $set->set_identity . '">');
            if ($rules) {
                $header = [];
                $header[] = & $mform->createElement(
                    'html',
                    '<b>' . get_string('selectroles', 'local_learningpointsystem') . '</b>',
                    ''
                );
                $mform->addGroup(
                    $header,
                    'headergroup',
                    '<b>' . get_string('courses', 'local_dashboard_manager') . '</b>',
                    ' ',
                    false
                );

                $this->display_courserole($set, $rules, $roles);
            }
            $subsets = $setclass->get_program_subsets($set->set_identity);
            if ($subsets) {
                foreach ($subsets as $subset) {
                    $rules = $setclass->get_rules($subset->id);
                    $mform->addElement('html', html_writer::start_div("card", ['id' => "headername" . $subset->set_identity]));
                    $mform->addElement(
                        'html',
                        '<div class="card-header" id="heading-' . $subset->set_identity . '">' .
                            '<h5 class="mb-0 collapsed" ' .
                                'data-toggle="collapse" ' .
                                'data-target="#collapse-' . $subset->set_identity . '" ' .
                                'aria-expanded="false" ' .
                                'aria-controls="collapse-' . $subset->set_identity . '">' .
                                    $subset->name .
                            '</h5>' .
                        '</div>'
                    );
                    $mform->addElement(
                        'html',
                        '<div id="collapse-' . $subset->set_identity . '" class="collapse" ' .
                        'aria-labelledby="heading-' . $subset->set_identity . '" ' .
                        'data-parent="#headername' . $subset->set_identity . '">'
                    );
                    $mform->addElement('html', '<div class="card-body listofsets" id="' . $subset->set_identity . '">');
                    $header = [];
                    $header[] = & $mform->createElement(
                        'html',
                        '<b>' . get_string('selectroles', 'local_learningpointsystem') . '</b>',
                        ''
                    );
                    $mform->addGroup(
                        $header,
                        'headergroup',
                        '<b>' . get_string('courses', 'local_learningpointsystem') . '</b>',
                        ' ',
                        false
                    );

                    $this->display_courserole($subset, $rules, $roles);
                    $mform->addElement('html', '</div>'); // Card body.
                    $mform->addElement('html', '</div>');
                    $mform->addElement('html', '</div>'); // Card.
                }
            }
            $mform->addElement('html', '</div>'); // Card body.
            $mform->addElement('html', '</div>');
            $mform->addElement('html', '</div>'); // Card.
        }
        $mform->addElement('html', '</div>');
        $mform->addElement('hidden', 'programid', $programid);
        $mform->setType('programid', PARAM_INT);
        $classarray = ['class' => 'form-submit'];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', get_string('save'), $classarray);
        $action[] = $mform->createElement('submit', 'submitbutton', get_string('saveandnext'), $classarray);
        $mform->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * Checks if the 'Previous' button was clicked.
     *
     * @return bool True if clicked, false otherwise.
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
     * Displays role assignment checkboxes for each course in the given rule set.
     *
     * @param array $set The current set of courses or configurations.
     * @param array $rules The list of rules containing course and set IDs.
     * @param array $roles The list of roles to be considered for assignment.
     * @return void
     */
    protected function display_courserole($set, $rules, $roles) {
        $mform = $this->_form;
        global $DB;
        foreach ($rules as $rule) {
            $courseobj = get_course($rule->course);
            $availablefromgroup = [];
            $availablefromgroup[] = & $mform->createElement('checkbox', 'allowroles['.$rule->setid.'][' . $rule->course . ']', '');
            $select = & $mform->createElement(
                'select',
                'set[' . $rule->setid . '][' . $rule->course . ']',
                'Select roles',
                $roles,
                ['size' => 5]
            );
            $availablefromgroup[] = $select;
            $select->setMultiple(true);
            $mform->addGroup($availablefromgroup, 'availablefromgroup1_' . $rule->setid, $courseobj->fullname, ' ', false);
            $mform->disabledIf(
                'set[' . $rule->setid . '][' . $rule->course . '][]',
                'allowroles[' . $rule->setid . '][' . $rule->course . ']',
                'notchecked'
            );
        }
    }

}
