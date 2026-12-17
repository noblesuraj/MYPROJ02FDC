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

defined('MOODLE_INTERNAL') || die;
require_once($CFG->libdir . '/formslib.php');
/**
 * edit ruleset form
 */
class editruleset_form extends moodleform {
    /**
     * definition
     */
    public function definition() {
        $mform = $this->_form;
        $training = $this->_customdata['training'];
        $mform->addElement('button', 'addset', get_string('addset', 'local_pointsystem'));
        if ($training) {
            $mform->addElement('hidden', 'trainingid', $training);
            $mform->setType('trainingid', PARAM_INT);
        }
        $mform->addElement('html', '<hr>');
        $mform->addElement('html', '<div id="setcontainer">');
        $mform->addElement('html', '<div id="setaccordion" class="set-accordion">');
        $this->show_sets_data();
        $mform->addElement('html', '</div>');
        $mform->addElement('html', '</div>');
        $classarray = ['class' => 'form-submit'];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', get_string('save'), $classarray);
        $action[] = $mform->createElement('submit', 'submitbutton', get_string('saveandnext'), $classarray);
        $mform->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * previous clicked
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
     * show sets data
     */
    public function show_sets_data() {
        $mform = $this->_form;
        $training = $this->_customdata['training'];
        $setclass = new training_set(null, $training);

        $sets = $setclass->get_training_sets();

        if ($sets) {
            $i = 0;
            $totalsets = count($sets);
            foreach ($sets as $set) {
                $i++;
                $setnamefield = 'set[' . $set->set_identity . '][name]';
                $mform->addElement('html', '<div class="card" id="' . $set->set_identity . '">');
                if ($set->mandatory) {
                    $mandatoryset = '<input class="form-check-input" type="checkbox" name="set['.
                    $set->set_identity.'][mandatory]" id="'.$set->set_identity.'" checked="">';
                } else {
                    $mandatoryset = '<input class="form-check-input" type="checkbox" name="set['.
                    $set->set_identity.'][mandatory]" id="'.$set->set_identity.'"  >';
                }
                $urlup = new moodle_url('/local/pointsystem/classes/editruleset.php',
                ['trainingid' => $training, 'moveup' => $set->sortorder]);
                $urldown = new moodle_url('/local/pointsystem/classes/editruleset.php',
                ['trainingid' => $training, 'down' => $set->sortorder]);
                $setup = "";
                $setdown = "";
                if ($i == 1 && $totalsets != 1) {
                    $setdown = '<a href="' . $urldown . '" set-id="' . $set->set_identity . '
                    " title="Down" class="setmove"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
                } else if ($totalsets == $i && $totalsets != 1) {
                    $setup = '<a href="' . $urlup . '" set-id="' . $set->set_identity . '
                    " title= "Moveup" class="setmove"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
                } else if ($totalsets != 1) {
                    $setup = '<a href="' . $urlup . '" set-id="' . $set->set_identity . '
                    " title= "Moveup" class="setmove uparrow"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
                    $setdown = '<a href="' . $urldown . '" set-id="' . $set->set_identity . '
                    " title="Down" class="setmove"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
                }
                $mform->addElement('html', '<div class="card-header" id="heading-'.$set->set_identity.'">
		    	<h5 class="mb-0 collapsed" data-toggle="collapse" data-target="#collapse-'.$set->set_identity.'
                " aria-expanded="false" aria-controls="collapse-'.$set->set_identity.'">
                            <div class="form-inline">
                                <div class="form-group">
                                    <label for="'.$setnamefield.'">'.get_string('set', 'local_pointsystem').': </label>
                                    <input type="text" class="form-control" name="'.$setnamefield.'" id="'.
                                    $setnamefield.'" value="'.$set->name.'" >
                                </div>
                                <div class="checkbox">
                                    <label>'.$mandatoryset.' Mandatory</label>
                                </div>
                            </div>
                            <a href="#" set-id='.$set->set_identity.' title= "'.
                            get_string('removeset', 'local_pointsystem').'" class="removesetedit text-danger">
                            <i class="fa fa-trash-o" aria-hidden="true"></i></a>
                            '.$setup . $setdown.'
			    </h5>
		        </div>');
                $mform->addElement('html', '<div id="collapse-'.$set->set_identity.'
                " class="collapse" aria-labelledby="heading-'.$set->set_identity.'
                " data-parent="#setaccordion"><div class="card-body">');
                $mform->addElement('textarea', 'set['.$set->set_identity.'][instruction]',
                'Instruction: ', ['class' => 'set-instruction']);
                $mform->setDefault('set['.$set->set_identity.'][instruction]',  $set->instruction);
                $mform->addElement('text', 'set['.$set->set_identity.'][completeany]',
                'Complete any course:', ['class' => 'complete-set-courses']);
                $mform->setType('set['.$set->set_identity.'][completeany]', PARAM_INT);
                $mform->setDefault('set['.$set->set_identity.'][completeany]',  $set->completeany);
                $mform->addElement('text', 'set['.$set->set_identity.'][completeactivities]',
                'Complete total activites:', ['class' => 'complete-set-courses']);
                $mform->setType('set['.$set->set_identity.'][completeactivities]', PARAM_INT);
                $mform->setDefault('set['.$set->set_identity.'][completeactivities]',  $set->completeactivities);
                $mform->addElement('html', '<div class = "loadcourses'.$set->set_identity.'" id = '.$set->set_identity.'>');
                $mform->addElement('html', '<div class="set_courses">');
                $hiddensetidentity = '<input type="hidden" name="trainingsets[]" value='.$set->set_identity.'>';
                $mform->addElement('html', $hiddensetidentity);
                $rules = $setclass->get_rules($set->id);
                $coursecount = count($rules);
                $mform->addElement('html', 'No of Courses: '.$coursecount);
                if ($rules) {
                    $noofcourse = count($rules);
                    $j = 0;
                    foreach ($rules as $rule) {
                        $j++;
                        $mform->addElement('html', show_course_rule($rule, $noofcourse, $j));
                    }
                }
                $mform->addElement('html', '</div>');
                $mform->addElement('button', 'addcourse', get_string('addcourses', 'local_pointsystem'),
                ['set-id' => $set->set_identity, 'data-toggle' => "modal"]);
                $mform->addElement('html', '</div></div></div></div>');
            }
        }
    }
}
