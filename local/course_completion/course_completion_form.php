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
 * @package    local-course_completion
 * @author     Surendra Prasad <surendra.prasad@ballisticlearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


require_once('../../config.php');
require_once("$CFG->libdir/formslib.php");

class course_completion_form extends moodleform {
    
    //Add elements to form
    public function definition() {
        global $CFG;
 
        $mform = $this->_form; // Don't forget the underscore!         
       
        if(!empty($this->_customdata)) {
            $courseid   = $this->_customdata['courseid']; // this contains the data of this form
        }       
			
        $courselist  =   local_course_completion_get_course_list();
        $courseselect      =   $mform->addElement('select', 'course', get_string('course_selector','local_course_completion'), $courselist);
		$courseselect->setSelected($courseid);

		$courselist  =   local_course_completion_get_enrolled_users($courseid);
        $select      =   $mform->addElement('select', 'users', get_string('user_selector','local_course_completion'), $courselist);
		$select->setMultiple(true);		
		
		
		$courselist  =   local_course_completion_get_activities_array($courseid);
        $select      =   $mform->addElement('select', 'modules', get_string('module_selector','local_course_completion'), $courselist); 
		$select->setMultiple(true);
        
        $this->add_action_buttons(true, 'Submit');
    }
    //Custom validation should be added here
    function validation($data, $files) {
        global $DB;
        $errors = parent::validation($data, $files);
		if(!($data['course'] > 1)) {
			$errors["course"] = get_string('selectcourse', 'local_course_completion');
		} else if(!$DB->record_exists('course', array('id'=>$data['course']))) {
            $errors["course"] = get_string('selectcourse', 'local_course_completion');
        } else {
			if(empty($data['users']) || (($data['users'][0]) < 2)) {
				$errors["users"] = "Please select user";
			}
			if(empty($data['modules']) || (($data['modules'][0]) < 1)) {
				$errors["modules"] = "Please select activity/activities";
			}
			if(!empty($errormsg)) {
				$errors["user"] = $errormsg;
			}
		}
        return $errors;
    }
    
}