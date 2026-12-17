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


function local_course_completion_extend_navigation($root) {
    global $CFG,$PAGE,$USER;  
    
}

function local_course_completion_get_course_list() {
    global $DB;
    $courses  = get_courses('', "c.sortorder ASC");
    foreach($courses as $course) {
       if($course->id == 1) {
           continue;
       }
       $courses_list[0] = get_string('selectcourse', 'local_course_completion');
       $courses_list[$course->id] = $course->fullname;
    }    
    return $courses_list;
}



function local_course_completion_get_enrolled_users($courseid) {
    global $DB;
	$users_list[0] = get_string('user_selector', 'local_course_completion');
	if($courseid > 1) {
		$course = get_course($courseid);
		$context = context_course::instance($courseid);
		$users  = get_enrolled_users($context);
		foreach($users as $user) {		   
		   $users_list[0] = get_string('user_selector', 'local_course_completion');
		   $users_list[$user->id] = $user->firstname." ".$user->lastname. ' ('." $user->email". ' )';
		} 
	}	
    return $users_list;
}

function local_course_completion_setinflightcourse_completion($courseid, $users, $activitieslist) {
    global $DB, $SESSION, $USER;
    if(!empty($users)) {
        $course = get_course($courseid);
        $completioninfo = new completion_info($course);
        $activity_status = array();
        $users_completion_list = array();
        $u=0;
        if(!empty($users)) {
			foreach($users as $user) {
				$course_modules_completion_list = array();
				if(!empty($activitieslist)) {
					foreach($activitieslist as $activity) {
						$data = new stdClass();
						$cmc_record = $DB->get_record('course_modules_completion', 
						array('coursemoduleid'=>$activity, 'userid'=>$user));
						if($cmc_record) {
							$update = new stdClass();
							$update->id = $cmc_record->id;
							$update->completionstate = 1;
							$update->viewed = 1;
							$update->timemodified = time();
							$DB->update_record('course_modules_completion', $update);
							$data->id = $cmc_record->id;
                                                        $data->completionstate = 1;
						} else {
							$insert = new stdClass();
							$insert->coursemoduleid = $activity;
							$insert->userid = $user;
							$insert->completionstate = 1;
							$insert->viewed = 1;
							$insert->timemodified = time();
							$insertid = $DB->insert_record('course_modules_completion', $insert, true);
							$data->id = $insertid;
                                                        $data->completionstate = 1;
						}
                                                $cmcontext = context_module::instance($activity, MUST_EXIST);
                                                // Trigger an event for course module completion changed.
                                                $event = \core\event\course_module_completion_updated::create(array(
                                                    'objectid' => $data->id,
                                                    'context' => $cmcontext,
                                                    'relateduserid' => $user,
                                                    'other' => array(
                                                        'relateduserid' => $user,
                                                        'overrideby' => $USER->id,
                                                        'completionstate' => $data->completionstate
                                                    )
                                                ));
                                                $event->trigger();
					/*	$data->coursemoduleid = $activity;
						$data->userid = $user;
						$data->completionstate = 1;
						$data->viewed = 1;
						$data->timemodified = time(); For moodle 2.8.1 */
						// Reset completion cache for this user
						// reset modinfo for user (no need to call rebuild_course_cache())
					//	$SESSION->completioncache[$courseid][$activity] = $data;
					   // Reset completion cache for this user
                                               $completioncache = cache::make('core', 'completion');
                                               $completioncache->delete($user . '_' . $courseid);
                                          	// reset modinfo for user (no need to call rebuild_course_cache())
						get_fast_modinfo($courseid, 0, true);
						$activity_status['id']                     = $activity;
						$activity_status['completion_status']      = 1;
						$activity_status['viewed']                 = 1;
						$activity_status['userid']                 = $user;
						$course_modules_completion_list[]      	   = $activity_status;
					}					
				}
				$users_completion_list[$user] = $course_modules_completion_list;
			}
		}
    }
}

function local_course_completion_get_activities_array($courseid) {       
    $activities_list = array();
	$activities_list[0] = get_string('module_selector', 'local_course_completion');
	if($courseid > 1) {
		$modinfo = get_fast_modinfo($courseid);
		if (!empty($modinfo)) {
			foreach ($modinfo->get_cms() as $cm) {
				if ($cm->completion == COMPLETION_TRACKING_NONE) {
					continue;
				}
				$activities_list[$cm->id] = $cm->name;
			}
		}
	}
    return $activities_list;
}
