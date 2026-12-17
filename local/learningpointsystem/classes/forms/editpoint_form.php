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

require_once($CFG->libdir . '/formslib.php');
/**
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class editpoint_form extends moodleform {
    /**
     * Defines the form elements.
     *
     * This method is typically used in Moodle forms to add form fields and structure.
     */
    public function definition() {
        $mform = $this->_form;
        $programid = $this->_customdata['programid'];
        if (!empty($programid)) {
            $radioarray = [];
            $radioarray[] = $mform->createElement(
                'radio',
                'hourspointenable',
                '',
                get_string('learninghours', 'local_learningpointsystem'),
                0
            );
            $radioarray[] = $mform->createElement(
                'radio',
                'hourspointenable',
                '',
                get_string('learninghourspoint', 'local_learningpointsystem'),
                1
            );
            $mform->addGroup($radioarray, 'hourspoint', '', [' '], false);
            $mform->addElement('html', '<div id="setaccordion_point" class="courseset-accordion rulepoints-box mt-4">');
            $setclass = new program_set(null, $programid);
            $sets = $setclass->get_program_sets();
            foreach ($sets as $set) {
                $mform->addElement('html', '<div class="card" id="headername' . $set->set_identity . '">');
                $mform->addElement('html', '<div class="card-header" id="heading-' . $set->set_identity . '">
                <h5 class="mb-0 collapsed"
                    data-toggle="collapse"
                    data-target="#collapse-' . $set->set_identity . '"  
                    aria-expanded="false"
                    aria-controls="collapse-<?php echo $set->set_identity; ?>">
                            ' . $set->name . '
                </h5>
		    </div>');
                $mform->addElement(
                    'html',
                    '<div id="collapse-' . $set->set_identity . '"
                        class="collapse"
                        aria-labelledby="heading-' . $set->set_identity . '"
                        data-parent="#setaccordion_point">'
                );
                $mform->addElement('html', '<div class="card-body listofsets" id="' . $set->set_identity . '">');

                $mform->addElement('html', '<div class="incompletion-point">');
                $mform->addElement(
                    'text',
                    'set[' . $set->id . '][incompletionpoint]',
                    get_string('incompletionpoint', 'local_learningpointsystem')
                );
                $mform->setType('set['.$set->id.'][incompletionpoint]', PARAM_TEXT);
                $mform->hideIf('set['.$set->id.'][incompletionpoint]', 'hourspointenable', 0);
                $mform->addElement('html', '</div>');

                $mform->addElement('html', '<div id="setpointcontainer' . $set->id . '" class="completion-point-row text-center">');
                $mform->addElement('html', html_writer::start_div('row heads'));
                $mform->addElement(
                    'html',
                    html_writer::div(
                        html_writer::tag(
                            'h5',
                            get_string('maxlearninghours', 'local_learningpointsystem')
                        ),
                        'col-md-4 pt-2 pb-2'
                    )
                );
                $mform->addElement(
                    'html',
                    html_writer::div(
                        html_writer::tag(
                            'h5',
                            get_string('maxlearningpoint', 'local_learningpointsystem')
                        ),
                        'col-md-4 pt-2 pb-2'
                    )
                );
                $mform->addElement(
                    'html',
                    html_writer::div(
                        html_writer::tag(
                            'h5',
                            get_string('perhours', 'local_learningpointsystem') . ' = ' .
                            get_string('point', 'local_learningpointsystem')
                        ),
                        'col-md-4 pt-2 pb-2'
                    )
                );
                $mform->addElement('html', html_writer::end_div());
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '<div class="row fitem rulesetfields" id="' . $set->id . '" >');
                $mform->addElement('html', '<div class="col-md-4 pt-2 pb-2 border">');
                $mform->addElement('text', 'set['.$set->id.'][learninghours]', '', ['style' => "width: 40%"]);
                $mform->setType('set['.$set->id.'][learninghours]', PARAM_TEXT);
                $mform->addRule('set['.$set->id.'][learninghours]', null, 'required', null, 'client');
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '<div class="col-md-4 pt-2 pb-2 border">');
                $mform->addElement('text', 'set['.$set->id.'][learningpoint]', '', ['style' => "width: 40%"]);
                $mform->setType('set['.$set->id.'][learningpoint]', PARAM_TEXT);
                $mform->hideIf('set['.$set->id.'][learningpoint]', 'hourspointenable', 0);
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '<div class="col-md-4 pt-2 pb-2 border perhours-points">');
                $mform->addElement('text', 'set['.$set->id.'][perhours]', ' ', ['style' => ""]);
                $mform->setType('set['.$set->id.'][perhours]', PARAM_TEXT);
                $mform->hideIf('set['.$set->id.'][perhours]', 'hourspointenable', 0);
                $mform->addElement('text', 'set['.$set->id.'][point]', '', ['style' => ""]);
                $mform->setType('set['.$set->id.'][point]', PARAM_TEXT);
                $mform->hideIf('set['.$set->id.'][point]', 'hourspointenable', 0);
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '</div>'); // Card body.
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '</div>'); // Card.
            }
            $mform->addElement('hidden', 'programid', $programid);
            $mform->setType('programid', PARAM_INT);
            $mform->addElement('html', '</div>'); // Setaccordion_point.
        }

        $classarray = ['class' => 'form-submit'];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', get_string('save'), $classarray);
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
        $errors = [];
        foreach ($data['set'] as $setid => $setconfig) {
            if (empty($setconfig['learninghours'])) {
                $errors['set[' . $setid . '][learninghours]'] = "Please enter the Learning hours.";
            } else if (!is_numeric($setconfig['learninghours'])) {
                $errors['set[' . $setid . '][learninghours]'] = "Please enter only number value.";
            }
        }
        return $errors;
    }

}
