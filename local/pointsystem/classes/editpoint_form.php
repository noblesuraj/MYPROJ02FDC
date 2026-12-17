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
require_once($CFG->libdir . '/formslib.php');
/**
 * edit point form
 */
class editpoint_form extends moodleform {
    /**
     * definition
     */
    public function definition() {
        $mform = $this->_form;
        $trainingid = $this->_customdata['trainingid'];
        global $DB;
        if (!empty($trainingid)) {
            $mform->addElement('html', '<div id="setaccordion_point" class="set-accordion rulepoints mt-4">');
            $sets = $DB->get_records('local_training_set', ['training' => $trainingid], 'sortorder');
            foreach ($sets as $set) {
                $mform->addElement('html', '<div class="card" id="headername'.$set->set_identity.'">');
                $mform->addElement('html', '<div class="card-header" id="heading-'.$set->set_identity.'">
			    <h5 class="mb-0 collapsed" data-toggle="collapse" data-target="#collapse-'.
                $set->set_identity.'" aria-expanded="false" aria-controls="collapse-'.$set->set_identity.'">
                        '.$set->name.'
			    </h5>
		        </div>');
                $mform->addElement('html', '<div id="collapse-'.$set->set_identity.'" class="collapse"
                aria-labelledby="heading-'.$set->set_identity.'" data-parent="#setaccordion_point">');
                $mform->addElement('html', '<div class="card-body listofsets" id="'.$set->set_identity.'">');
                $setnamefield = $set->id;
                $setspoint = $DB->get_records('local_training_set_point', ['setid' => $set->id]);
                if (!empty($setspoint)) {
                    $incompletionpoint = $this->get_incompletionpoint($setspoint);
                    $mform->addElement('html', '<div class="incompletion-point ml-4 mr-4"><label>Incompletion point</label>
                    <input type="text" class="form-control " name="'.'set['.$set->id.'][Incompletionpoint]'.'"
                    id="'.$setnamefield.'" value="'.$incompletionpoint.'" ></div>');
                } else {
                    $mform->addElement('html', '<div class="incompletion-point ml-4 mr-4"><label>Incompletion point</label>
                    <input type="text" class="form-control " name="'.'set['.$set->id.'][Incompletionpoint]'.'"
                    id="'.$setnamefield.'" ></div>');
                }
                $mform->addElement('html', '<div id="setpointcontainer'.$set->id.'"
                class="completion-point-row mt-2 mb-3 ml-4 mr-4">');
                $tableheader = '';
                $tableheader .= "<div class='row heads'><div class='col-md-5 pt-2 pb-2'>";
                $tableheader .= "<h5>Completion Progress (%)</h4>";
                $tableheader .= "</div><div class='col-md-5 pt-2 pb-2'>";
                $tableheader .= "<h5>Completion point</h5></div><div class='col-md-2 text-center pt-2 pb-2'>
                <h5>Action</h5></div></div>";
                $mform->addElement('html', $tableheader);
                $this->show_sets_data($set);
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '<a class="setaddrow ml-4 mr-4"  onclick="addrow(' . $set->id . ')"
                href="#" >Add new progress row</a>');
                $mform->addElement('html', '</div>'); // Card body.
                $mform->addElement('html', '</div>');
                $mform->addElement('html', '</div>'); // Card.
            }
            $mform->addElement('hidden', 'trainingid', $trainingid);
            $mform->setType('trainingid', PARAM_INT);
            $mform->addElement('html', '</div>'); // Setaccordion_point.
        }

        $classarray = ['class' => 'form-submit'];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', get_string('save'), $classarray);
        $action[] = $mform->createElement('submit', 'submitbutton', get_string('saveandnext'), $classarray);
        $mform->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * Checks whether the 'previous' button was clicked on the form.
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
    /**
     * show sets data
     */
    public function show_sets_data($sets) {
        $mform = $this->_form;
        $training = $this->_customdata['trainingid'];
        global $DB;
        if (!empty($sets)) {
            $setspoint = $DB->get_records('local_training_set_point', ['setid' => $sets->id]);
            if (!empty($setspoint)) {
                foreach ($setspoint as $setpointrow) {
                    $tablerows = '';
                    $tablerows .= '<div class="row  fitem" id="' . $setpointrow->setidentity . '" >';
                    $tablerows .= '<div class="col-md-5 pt-2 pb-2">';
                    $tablerows .= '<input class="form-control" type="text" name="set[' . $setpointrow->setid . ']
                    [' . $setpointrow->setidentity . '][condition]" value="' . $setpointrow->completionprogress . '
                    " style= "width: 40%" >';
                    $tablerows .= '</div><div class="col-md-5 pt-2 pb-2">';
                    $tablerows .= '<input type="number" step="any" min="0" class="form-control"
                    name="set[' . $setpointrow->setid . '][' . $setpointrow->setidentity . '][point]"
                    value="' . $setpointrow->completionpoint . '"  style= "width: 50%"></div>';
                    $tablerows .= '<div class="col-md-2 text-center pt-2 pb-2"><a href="#" set-id="' .
                    $setpointrow->setidentity . '"  title="Remove Set" class="deletepointrow text-danger" >
                    <i class="fa fa-trash-o" aria-hidden="true"></i></a></div></div>';
                    $mform->addElement('html', $tablerows);
                }
            }
        }
    }

    /**
     * Custom validation should be added here
     */
    public function validation($data, $files) {
        return [];
    }
    /**
     * incompletion point
     */
    public function get_incompletionpoint($setspoint) {
        foreach ($setspoint as $point) {
            return $point->incompletionpoint;
        }
    }

}
