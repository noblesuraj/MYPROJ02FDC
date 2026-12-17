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
define("ANY_RULE", 1);
define("ACTIVITY_RULE", 2);
/**
 * show tabs
 */
function show_tabs($active = '') {

    $tabs = [];
    $tab1title = get_string('managetraining', 'local_pointsystem');
    $tab2title = get_string('managerules', 'local_pointsystem');
    $tab3title = get_string('managepoint', 'local_pointsystem');
    $tab4title = get_string('trainingenrollment', 'local_pointsystem');
    $tab5title = get_string('supervisorpoint', 'local_pointsystem');
    $tab6title = get_string('notification', 'local_pointsystem');
    switch ($active) {

        case 'training':
            $tab1title = '<strong>' . get_string('traininginfo', 'local_pointsystem') . '</strong>';
            break;
        case 'trainingset':
            $tab2title = '<strong>' . get_string('managerules', 'local_pointsystem') . '</strong>';
            break;
        case 'trainingsetpoint':
            $tab3title = '<strong>' . get_string('managepoint', 'local_pointsystem') . '</strong>';
            break;
        case 'assigntraining':
            $tab4title = '<strong>' . get_string('trainingenrollment', 'local_pointsystem') . '</strong>';
            break;
        case 'supervisorpoint':
            $tab5title = '<strong>' . get_string('supervisorpoint', 'local_pointsystem') . '</strong>';
            break;
        case 'notification':
            $tab6title = '<strong>' . get_string('notification', 'local_pointsystem') . '</strong>';
            break;
    }
    $tabs[] = new tabobject('training', null, $tab1title, 'Manage training', true);
    $tabs[] = new tabobject('trainingset', null, $tab2title, 'Manage rules', true);
    $tabs[] = new tabobject('trainingsetpoint', null, $tab3title, 'Manage points', false);
    $tabs[] = new tabobject('assigntraining', null, $tab4title, 'Manage enrollments', false);
    $tabs[] = new tabobject('supervisorpoint', null, $tab5title, 'Manage supervisor point', false);
    $tabs[] = new tabobject('notification', null, $tab6title, 'Training Notification Settings', false);

    print_tabs([$tabs], $active);
}
/**
 * get course modal
 */
function get_course_modal() {

    $html = '';
}
/**
 * generate unique id
 */
function generate_unique_id() {
    return uniqid(rand());
}
/**
 * show course rule
 */
function show_course_rule($setdata, $nofocourse, $currentcourse) {

    global $DB, $CFG;
    require_once($CFG->libdir . '/completionlib.php');
    $course = $DB->get_record('course', ['id' => $setdata->course, 'visible' => 1]);

    if (!$course) { // Don't need to show the rule set for the course which is in hidden mode.
        return '';
    }

    $completion = new completion_info($course);
    $cmactivities = $completion->get_activities();

    $setid = '';

    $trainingsetinstance = new training_set($setdata->setid);
    $setinfo = $trainingsetinstance->get();
    $setid = $setinfo->set_identity;
    $completedactivites = $setdata->complete_activities ? explode(',', $setdata->complete_activities) : 0;
    $courseid = $course->id;
    $setdata->activities = explode(',', $setdata->activities);
    if ($setdata->activities) {

        $html = '';
        $up = '';
        $down = '';
        $html .= html_writer::start_tag('div', ['class' => 'course_actvitiy_container',
        'id' => 'container-' . $setid . '-' . $courseid]);
        $html .= html_writer::start_tag('div', ['class' => 'course-box']);
        $deletecoursebox = '<a href="#" remove-set-course ="container-' . $setid . '-' .
        $courseid . '"  title= "' . get_string('removecourse', 'local_pointsystem') . '"
        class="removesetcourseedit text-danger"><i class="fa fa-times" aria-hidden="true"></i></a>';
        if ($currentcourse == 1 && $nofocourse != 1) {
            $down = '<a href="#" move-set-course ="container-' . $setdata->setid . '-' .
            $courseid . '-' . $setdata->sortorder . '"  action="down"  title= "down"
            class="movesetcourseedit coursemove"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
        } else if ($nofocourse == $currentcourse && $nofocourse != 1) {
            $up = '<a href="#" move-set-course ="container-' . $setdata->setid . '-' .
            $courseid . '-' . $setdata->sortorder . '"  action="up"  title= "Up"
            class="movesetcourseedit coursemove"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
        } else if ($nofocourse != 1) {
            $up = '<a href="#" move-set-course ="container-' . $setdata->setid . '-' .
            $courseid . '-' . $setdata->sortorder . '"  action="up"  title= "Up"
            class="movesetcourseedit coursemove uparrow"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
            $down = '<a href="#" move-set-course ="container-' . $setdata->setid . '-' .
            $courseid . '-' . $setdata->sortorder . '"  action="down"  title= "down"
            class="movesetcourseedit coursemove"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
        }

        $html .= html_writer::tag('h5', $course->fullname . '' . $up.$down.$deletecoursebox, ['class' => 'course-box-title']);
        $html .= html_writer::start_tag('div', ['class' => 'row']);
        $html .= html_writer::start_tag('div', ['class' => 'col-4']);
        $totalactivies = range(1, $setdata->total_activities);
        if ($totalactivies) {
            if ($total = $setdata->total_activities) {
                $html .= "<input type='hidden' value=$total name=set[$setid][totalactivities][$courseid] />";
            }
            $html .= '<label>Select any: </label>';
            $html .= "<select name='set[$setid][any][$courseid]' class='numberofactivityitems' course-set = '$setid#$courseid'>";
            $html .= "<option value=''>" . get_string("select") . "</option>";
            foreach ($totalactivies as $value) {
                $selected = '';
                if ($setdata->complete_any == $value) {
                    $selected = 'selected="selected"';
                }
                $html .= '<option value=' . $value . ' ' . $selected . '>' . $value . '</option>';
            }
            $html .= '</select>';
        }
        $html .= html_writer::end_tag('div');
        $html .= html_writer::start_tag('div', ['class' => 'col-2 text-center']);
        $html .= html_writer::tag('h5', get_string("or", "local_pointsystem"));
        $html .= html_writer::end_tag('div');
        $html .= html_writer::start_tag('div', ['class' => 'col-6']);
        $html .= html_writer::start_tag('ul', ['class' => 'activitiesitemslist', 'set-id' => $setid,
        'course-set' => $setid . '#' . $courseid]);
        $disabled = '';
        if ($setdata->complete_any) {
            $disabled = 'disabled="disabled"';
        }
        $html .= html_writer::start_tag('li');
        $html .= "<input type='checkbox' $disabled set-id = '$setid' class='checkall'
        course-set = '$setid#$courseid' />&nbsp;" . get_string('all');
        $html .= html_writer::end_tag('li');
        foreach ($setdata->activities as $activity) {
            if (!array_key_exists($activity, $cmactivities)) {
                continue;
            }
            $checked = '';
            if (is_array($completedactivites) && in_array($activity, $completedactivites)) {
                $checked = "checked='checked'";
            }
            $html .= '<input type="hidden" value=' . $activity . ' name=set[' . $setid . '][allactivities][' . $courseid . '][]/>';
            $html .= html_writer::start_tag('li');
            $html .= "<input type='checkbox' $disabled $checked class = 'activityitem-$setid'
            name='set[$setid][activities][$courseid][]' value='$activity' > &nbsp;";
            $html .= $cmactivities[$activity]->name;
            $html .= html_writer::end_tag('li');
        }
        $html .= html_writer::end_tag('ul');
        $html .= html_writer::end_tag('div');
        $html .= html_writer::end_tag('div');
        $html .= html_writer::end_tag('div');

        $html .= html_writer::start_tag('div', ['class' => 'text-center mt-3 mb-3']);
        $html .= '<select class="btn dropdown-toggle"  name=set[' . $setid . '][courseconditionbtw_' . $courseid . ']">';
        if ($setdata->cousecondition == 1) {
            $html .= '<option value="1" selected>AND</option><option value="0" >OR</option></select>';
        } else if ($setdata->cousecondition == 0) {
            $html .= '<option value="1" >AND</option><option value="0" selected>OR</option></select>';
        }
        $html .= html_writer::end_tag('div');
        $html .= html_writer::end_tag('div');
    }
    return $html;
}
/**
 * point system extend navigation
 */
function local_pointsystem_extend_navigation(global_navigation $navigation) {
    $context = context_system::instance();
    if (is_siteadmin() || has_capability('local/pointsystem:manage_training', $context)) {
        $mainnode = $navigation->add(get_string('managetraining', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/index.php'), 0, 'manage training', 'local_pointsystem');
        $mainnode->nodetype = 1;
        $mainnode->collapse = false;
        $mainnode->forceopen = true;
        $mainnode->showinflatnavigation = true;
    }
}

/**
 * to get courseid from the sets
 */
function get_setcourses_id($tid) {
    global $DB;
    $courseids = [];
    $sets = $DB->get_records('local_training_set', ['training' => $tid]);
    if (!empty($sets)) {
        foreach ($sets as $set) {
            $courses = $DB->get_records('local_training_rule_set', ['setid' => $set->id]);
            if (!empty($sets)) {
                foreach ($courses as $course) {
                    $courseids[] = $course->course;
                }
            }
        }
    }
    return $courseids;
}

/**
 * Function enrolled userinto course
 */
function enrol_user_intocourse($courseids, $users, $roleid, $trainingid) {
    global $DB;
    $manualplugin = enrol_get_plugin('manual');

    foreach ($courseids as $courseid) {
        $instanceid = '';
        $minstance;
        $context = context_course::instance($courseid);
        $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
        if ($minstance = $DB->get_record('enrol', ['courseid' => $courseid, 'enrol' => 'manual'])) {
            // Already created by previous iteration.
            $instanceid = $minstance->id;
        } else if ($instanceid = $manualplugin->add_default_instance($course)) {
            $minstance = $DB->get_record('enrol', ['id' => $instanceid]);
        }
        foreach ($users as $user) {
            if (!$ue = $DB->get_record('user_enrolments', ['enrolid' => $minstance->id, 'userid' => $user])) {
                $manualplugin->enrol_user($minstance, $user, $roleid);
            }
            if (!$record = $DB->record_exists('training_user_enrolment', ['userid' => $user, 'training' => $trainingid])) {
                $DB->insert_record('training_user_enrolment', ['training' => $trainingid,
                'userid' => $user, 'cohortid' => 0, 'roleid' => $roleid, 'status' => ENROL_USER_ACTIVE,
                'timecreated' => time(), 'timemodified' => time()]);
            }
        }
    }
}

/**
 * Enrol user based on cohorts
 */
function enrol_cohorts_intocourse($courseids, $cohorts, $roleid, $trainingid) {
    global $DB;
    $plugin = enrol_get_plugin('cohort');
    foreach ($courseids as $courseid) {
        $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
        foreach ($cohorts as $cohort) {

            $instance = new stdClass();
            $instance->name = null;
            $instance->status = 0;
            $instance->customint1 = $cohort;
            $instance->roleid = $roleid;
            $instance->customint2 = 0;
            $instance->courseid = $courseid;
            $instance->type = 'cohort';
            $fields = (array) $instance;
            if (!$cohortinstance = $DB->record_exists('enrol', ['customint1' => $cohort])) {
                $plugin->add_instance($course, $fields);
                if (!$record = $DB->record_exists('training_user_enrolment', ['cohortid' => $cohort,
                'training' => $trainingid])) {
                    $DB->insert_record('training_user_enrolment', ['training' => $trainingid,
                    'userid' => 0, 'cohortid' => $cohort, 'roleid' => $roleid, 'status' => ENROL_USER_ACTIVE,
                    'timecreated' => time(), 'timemodified' => time()]);
                }
            }
        }
    }
}

/**
 * Unenroll user from training and diffrent courses
 */
function unenrol_user_from_training($ueid, $trainingid) {
    global $DB;
    if (!empty($ueid) && !empty($trainingid)) {
        $DB->delete_records('training_user_enrolment', ['userid' => $ueid, 'training' => $trainingid]);
        return true;
    } else {
        return false;
    }
}

/**
 * Unenrol cohort from traning
 */
function unenrol_cohorts_from_training($cohortid, $trainingid) {
    global $DB;

    if ($cohort = $DB->record_exists('training_user_enrolment', ['cohortid' => $cohortid, 'training' => $trainingid])) {
        $instances = $DB->get_records('enrol', ['customint1' => $cohortid]);
        foreach ($instances as $instance) {
            $DB->delete_records('user_enrolments', ['enrolid' => $instance->id]);
        }
        $DB->delete_records('enrol', ['customint1' => $cohortid]);
        $DB->delete_records('training_user_enrolment', ['cohortid' => $cohortid]);
    }
}

/**
 * fucntion update set point
 */
function update_set_points($row, $value) {
    global $DB;
    $setpoint = new stdClass();
    $setpoint->setid = $row->setid;
    $value['Incompletionpoint'] = isset($value['Incompletionpoint']) ? $value['Incompletionpoint'] : null;
    if ( $value['Incompletionpoint'] != null) {
                  $setpoint->incompletionpoint = $value['Incompletionpoint'];
    }
    unset($value['Incompletionpoint']);
    foreach ($value as $k => $v) {
        if ($record = $DB->get_record('local_training_set_point', ['setidentity' => $k, 'setid' => $row->setid])) {
            $setpoint->id = $record->id;
            $setpoint->setidentity = $k;
            $setpoint->completionprogress = $v['condition'];
            $setpoint->completionpoint = $v['point'];
            $DB->update_record('local_training_set_point', $setpoint);
        } else {
            $setpoint->setidentity = $k;
            $setpoint->completionprogress = $v['condition'];
            $setpoint->completionpoint = $v['point'];
            $DB->insert_record('local_training_set_point', $setpoint);
        }
    }
}
/**
 * User Enrolled training dropdown
 */
function get_user_training_dropdown($uid) {
    global $DB;
    $usertrainings = [];
    $trainings = $DB->get_records('training_user_enrolment', ['userid' => $uid], 'training DESC', 'training');
    foreach ($trainings as $id) {
        $trainingname = $DB->get_record('local_training', ['id' => $id->training, 'visible' => 1], 'name');
        if (!empty($trainingname)) {
            $usertrainings[$id->training] = $trainingname->name;
        }
    }
    return $usertrainings;
}
/**
 * Function verify user is  branch manager
 * Verify user have team
 */
function is_team() {
    global $DB, $USER;
    $params = ['field' => 'yourhead', 'fieldvalue' => $USER->idnumber];
    $sql = 'SELECT uid.* FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=". $USER->id;
    $checkmanager = $DB->get_records_sql($sql, $params);
    if (!empty($checkmanager)) {
        return true;
    }
    return false;
}

/**
 * Function verify user is  branch manager
 */
function get_user_team($user) {
    global $DB, $USER;
    $params = ['field' => 'yourhead', 'fieldvalue' => $user->idnumber];
    $sql = 'SELECT uid.*, uid.data as pfnumber FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=".$user->id;
    $checkmanager = $DB->get_records_sql($sql, $params);
    if (!empty($checkmanager)) {
        return $checkmanager;
    }
    return false;
}
/**
 * set completion status
 */
function set_completion_status($setid, $userid) {
    global $DB;
    $sets = $DB->get_record('local_training_set', ['id' => $setid]);
    if ($sets->completeactivities > 0 && $sets->completeany == 0) {
        $setprogress = set_completion_based_on_activities($sets, $userid);
        return $setprogress;
    } else if ($sets->completeany) {
        $setprogress = set_progress_status($setid, $userid, $sets->completeany);
        return $setprogress;
    } else {
        $setprogress = set_progress_status($setid, $userid);
        return $setprogress;
    }
}
/**
 * get course activity completion status to complete to set
 */
function course_activity_completion($setcoursedata, $userid, $anyactivity = null) {
    global $CFG;
    require_once("{$CFG->libdir}/completionlib.php");
    $course = get_course($setcoursedata->course);
    $completion = new \completion_info($course);

    // First, let's make sure completion is enabled.
    if (!$completion->is_enabled()) {
        return null;
    }
    $activites = explode(',', $setcoursedata->complete_activities);
    // Get the number of modules that support completion.
    $modules = $completion->get_activities();
    if ($anyactivity == 0) {
        foreach ($modules as $key => $module) {
            if (!in_array($key, $activites)) {
                unset($modules[$key]);
            }
        }
        $count = count($modules);
        if (!$count) {
            return null;
        }
        // Get the number of modules that have been completed.
        $completed = 0;
        foreach ($modules as $module) {
            $data = $completion->get_data($module, false, $userid);
            $completed += $data->completionstate == COMPLETION_INCOMPLETE ? 0 : 1;
        }
        $data = ($completed / $count) * 100;
        return $data;
    } else if ($anyactivity != 0) {
        $count = count($modules);
        if (!$count) {
            return null;
        }
        // Get the number of modules that have been completed.
        $completed = 0;
        foreach ($modules as $module) {
            $data = $completion->get_data($module, false, $userid);
            $completed += $data->completionstate == COMPLETION_INCOMPLETE ? 0 : 1;
        }
        if ($completed >= $anyactivity) {
            return 100;
        }
    }
}

/**
 * Number of course to complete set
 */
function required_to_completeset($rulesonset) {
    $lastruleset = $rulesonset;
    $endvalue = end($lastruleset);
    $orflag = 0;
    $forandflag = 1;
    $count = 0;
    foreach ($rulesonset as $ruleset) {
        if ($ruleset == $endvalue) {
            continue;
        }
        if ($ruleset->cousecondition == 1) {
            if ($orflag == 1) {
                $orflag = 0;
            }
            $count++;
            continue;
        } else {
            if ($orflag == 1) {
                continue;
            }
            $orflag = 1;
            $forandflag = 0;
            $count++;
            continue;
        }
    }
    if ($forandflag) {
        $count++;
    }
    return $count;
}
/**
 * Return set progress of a user
 */
function set_progress_status($setid, $userid, $completeany = null) {
    global $DB;
    $setcompletion = 0;
    $rulesonset = $DB->get_records('local_training_rule_set', ['setid' => $setid]);
    $totalcourse = required_to_completeset($rulesonset);
    $orcondtion = true;
    $orcount = 0;
    $allorcount = false;
    foreach ($rulesonset as $courserules) {
        if (!empty($previousvalue)) {
            $previouscoursecompletion = course_activity_completion($courserules, $userid, $courserules->complete_any);
            if ($previouscoursecompletion == 100 && $previousvalue->cousecondition == 0) {
                $orcondtion = false;
                $allorcount = true;
                $orcount++;
            } else if ($previousvalue->cousecondition == 1) {
                $orcondtion = true;
                $allorcount = false;
                $orcount = 0;
            }
        }
        if ($courserules->complete_any == 0 && $courserules->complete_activities != 0) {
            $completionstatus = course_activity_completion($courserules, $userid);
            if ($completionstatus == '100' && $orcondtion == true) {
                $setcompletion++;
            }
        } else {
            $completionstatus = course_activity_completion($courserules, $userid, $courserules->complete_any);
            if ($completionstatus == '100' && $orcondtion == true) {
                $setcompletion++;
            }
        }
        $previousvalue = $courserules;
    }
    if ($allorcount) {
        $setcompletion += $orcount;
    }
    if ($completeany != null) {
        if ($completeany <= $setcompletion) {
            return 100;
        } else {
            $data = ($setcompletion / $totalcourse) * 100;
            return (integer) number_format($data, 0);
        }
    } else {
        if ($totalcourse <= $setcompletion) {
            return 100;
        } else {
            $data = ($setcompletion / $totalcourse) * 100;
            return (integer) number_format($data, 0);
        }
    }
}
/**
 * Point Calculation every set for user
 */
function get_set_point_byuser($setid, $uid) {
    global $DB;
    $usercompletionpercentage = set_completion_status($setid, $uid);
    $definepoint = $DB->get_records('local_training_set_point', ['setid' => $setid]);
    $ifnotcompleted = true;
    foreach ($definepoint as $point) {
        if ($point->incompletionpoint != null) {
            if ($usercompletionpercentage >= $point->completionprogress) {
                $ifnotcompleted = false;
                return $point->completionpoint;
            }
            if ($ifnotcompleted) {
                return $point->incompletionpoint;
            }
        } else {
            if ($usercompletionpercentage >= $point->completionprogress) {
                return $point->completionpoint;
            }
        }
    }
}

/**
 * Training Point of a user
 */
function user_training_completion_status($trainingid, $userid) {
    global $DB;
    $usertotalpoint = 0;
    $maxpointoftraining = 0;
    $resultarray = [];
    $sets = $DB->get_records('local_training_set', ['training' => $trainingid]);
    foreach ($sets as $set) {
        $completion = get_set_point_byuser($set->id, $userid);
        $maxpoint = maxpointof_set($set->id);
        if ($maxpoint) {
            $maxpointoftraining += $maxpoint;
        }
        if ($completion) {
            $usertotalpoint = $usertotalpoint + $completion;
        }
    }
    if ($maxpointoftraining == $usertotalpoint) {
        $resultarray[] = 1;
    } else {
        $resultarray[] = 0;
    }
    $resultarray[] = $usertotalpoint .' / '.$maxpointoftraining;

    return $resultarray;
}

/**
 * Total point of a Training for user
 */
function maxpointof_set($setid) {
    global $DB;
    $maxpoint = 0;
    $setpoints = $DB->get_records('local_training_set_point', ['setid' => $setid]);
    foreach ($setpoints as $pointrow) {
        if ($pointrow->completionpoint >= $maxpoint ) {
            $maxpoint = $pointrow->completionpoint;
        }
    }
    return $maxpoint;
}
/**
 * Enrolled Training for dropdown
 * user enrolled in the training or not
 */
function get_first_enrolled_training() {
    global $USER, $DB;
    $trainingid = [];
    $sql = "SELECT tenrol.training FROM {local_training} tra LEFT JOIN {training_user_enrolment} tenrol
    ON tenrol.training = tra.id Where tenrol.userid =".$USER->id." AND tra.visible =1 ORDER BY
    tenrol.training ASC";
    $trainings = $DB->get_records_sql($sql);
    foreach ($trainings as $id) {
        return $id->training;
    }
    return 0;
}

/**
 * Delete Training with user training enrollment and points
 */
function delete_training($trainingid) {
    global $DB;
    $trainingsets = $DB->get_records('local_training_set', ['training' => $trainingid]);
    foreach ($trainingsets as $set) {
        $DB->delete_records('local_training_rule_set', ['setid' => $set->id]);
        $param = ['setid' => $set->id];
        fix_training_sortorder('local_training_rule_set', $param);
        $DB->delete_records('local_training_set_point', ['setid' => $set->id]);
    }
    $DB->delete_records('local_training_set', ['training' => $trainingid]);
    $params = ['training' => $trainingid];
    fix_training_sortorder('local_training_set', $params);
    $DB->delete_records('training_user_enrolment', ['training' => $trainingid]);
    $DB->delete_records('local_training', ['id' => $trainingid]);
    fix_training_sortorder('local_training');
}

/**
 * set completion user point
 * Point Calculation every set for user
 */
function get_set_point_user($setid, $uid) {
    global $DB;
    $maxpoint = 0;
    $completionpoint = 0;
    $usercompletionpercentage = set_completion_status($setid, $uid);
    $definepoint = $DB->get_records('local_training_set_point', ['setid' => $setid]);
    $ifnotcompleted = true;
    foreach ($definepoint as $point) {
        if ($point->incompletionpoint != null) {
            if ($usercompletionpercentage >= $point->completionprogress) {
                $ifnotcompleted = false;
                $completionpoint = $point->completionpoint;
            }
            if ($ifnotcompleted) {
                $completionpoint = $point->incompletionpoint;
            }
            if ($point->completionpoint >= $maxpoint) {
                $maxpoint = $point->completionpoint;
            }
        } else {
            if ($usercompletionpercentage >= $point->completionprogress) {
                $completionpoint = $point->completionpoint;
            }
            if ($point->completionpoint >= $maxpoint) {
                $maxpoint = $point->completionpoint;
            }
        }
    }
     $poin = number_format($completionpoint, 1). ' / '.number_format($maxpoint, 1);
    return  $poin;
}

/**
 * Export User Training Report
 */
function user_training_report_export($trainingid, $uid) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/local/pointsystem/classes/excellib.class.php');

    $table = get_training_table($trainingid, $uid);
    $matrix = [];
    $trainingname = $DB->get_record('local_training', ['id' => $trainingid], 'name');
    $filename = $trainingname->name . '_' . date('d-m-Y H::i::s', time()) . '.xlsx';
    $tempdir = make_temp_directory('training/report');
    $tempfile = $tempdir . '/' . $filename;
    if (!empty($table->head)) {
        $countcols = count($table->head);
        $keys = array_keys($table->head);
        $lastkey = end($keys);
        foreach ($table->head as $key => $heading) {
            $matrix[0][$key] = str_replace("\n", ' ', htmlspecialchars_decode(strip_tags(nl2br($heading))));
        }
    }
    if (!empty($table->data)) {
        foreach ($table->data as $rkey => $row) {
            $row = (array) $row;
            $row = array_values($row);
            foreach ($row as $key => $item) {
                $matrix[$rkey + 1][$key] = str_replace("\n", ' ', htmlspecialchars_decode(strip_tags(nl2br($item))));
            }
        }
    }

    $downloadfilename = clean_filename($filename);
    // Creating a workbook.
    $workbook = new MoodleExcelWorkbook("-");
    // Sending HTTP headers.
    $workbook->send($filename);
    // Adding the worksheet.
    $myxls = $workbook->add_worksheet($filename);
    foreach ($matrix as $ri => $col) {
        foreach ($col as $ci => $cv) {
            $myxls->write_string($ri, $ci, $cv);
        }
    }
    $workbook->close($tempfile);
    $context = context_user::instance($uid);
    $fileinfo = [
        'contextid' => $context->id,
        'component' => 'local_pointsystem', // Mod_[your-mod-name].
        'filearea' => 'rainmaker_docs', // Arbitrary string.
        'itemid' => $trainingid, // Use a unique id in the context of the filearea and you should be safe.
        'filepath' => '/', // Virtual path.
        'filename' => $filename];      // Virtual filename.
    $filestorage = get_file_storage();
    $file = $filestorage->create_file_from_pathname($fileinfo, $tempfile);
    $sql = 'Update {training_user_report} set status=1 , timemodified=' . time() . ' Where trainingid=:training AND userid=:userid';
    $params = ['training' => $trainingid, 'userid' => $uid];
    $DB->execute($sql, $params);
    unlink($tempfile);
}

/**
 * Get users training reports
 */
function get_training_table($trainingid, $uid) {
    global $DB, $SESSION;
    $enrolledusers = $DB->get_records('training_user_enrolment', ['training' => $trainingid]);
    $rows = [];
    $table = new stdclass;
    if (isset($enrolledusers)) {
        $header = [get_string('pfnumber', 'local_pointsystem'), get_string('fullname'),
        get_string('status').' (completed/not completed)'];
        $sets = $DB->get_records('local_training_set', ['training' => $trainingid]);
        foreach ($sets as $set) {
            $header[] = $set->name. ' (Point)';
            $header[] = $set->name. ' ( Status)';
        }
        $header[] = get_string('totalpoints', 'local_pointsystem');
        $header[] = get_string('teampoints', 'local_pointsystem');
        $table->head = $header;
        foreach ($enrolledusers as $user) {
            $row = get_user_training_status($user->userid, $trainingid);
            $rows[] = $row;
        }
        $table->data = $rows;
    }
    return $table;
}

/**
 * User Training status
 */
function get_user_training_status($uid, $trainingid) {
    global $DB, $CFG;
    $user = $DB->get_record('user', ['id' => $uid], ' idnumber, Concat(firstname, " " ,lastname)  fullname');
    $user->idnumber = (int)$user->idnumber;
    list($status[0], $status[1]) = user_training_completion_status($trainingid, $uid);
    if ($status[0] == 1) {
        $user->status = get_string('completed', 'local_pointsystem');
    } else if ($status[0] == 0) {
        $user->status = get_string('notcompleted', 'local_pointsystem');
    }
    $sets = $DB->get_records('local_training_set', ['training' => $trainingid]);
    foreach ($sets as $set) {
        $setpoint = get_set_point_user($set->id, $uid);
        $setstatus = set_completion_status($set->id, $uid);
        if ($setstatus == 100) {
            $setstatus = get_string('completed', 'local_pointsystem');
        } else {
            $setstatus = get_string('notcompleted', 'local_pointsystem');
        }
        $setname = $set->name;
        $setstatuscol = $set->name . ' ( Status)';
        $user->$setname = $setpoint;
        $user->$setstatuscol = $setstatus;
    }
    $user->point = $status[1];
    $teamuser = new stdClass();
    $teamuser->idnumber = $user->idnumber;
    $teamuser->id = $uid;
    if (have_team($teamuser)) {
        $teampoints = get_yourteam_based_point($teamuser, $trainingid);
        $user->teampoint = $teampoints['point'];
    } else {
        $user->teampoint = '-';
    }
    return $user;
}
/**
 * point system plugin file
 */
function local_pointsystem_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {

    if ($filearea) {
        $fs = get_file_storage();
        $filename = $args[1];
        $itemid = $args[0];
        if ($file = $fs->get_file($context->id, 'local_pointsystem', $filearea, $itemid, '/', $filename) || $file->is_directory()) {

            send_stored_file($file, 0, 0, $forcedownload);
        } else {
            send_file_not_found();
        }
    }
}
/**
 * get rainmaker filer
 */
function get_rainmaker_file($trainingid, $uid, $filearea) {
    $context = context_user::instance($uid);
    $fs = get_file_storage();
    $files = $fs->get_area_files($context->id, 'local_pointsystem', $filearea, $trainingid, $sort = false, $includedirs = false);
    if (!count($files)) {
        return false;
    }
    $files = array_reverse($files);
    return array_shift($files);
}
/**
 * function get_rainmaker_file
 */
function get_rainmaker_doc_url($trainingid, $uid, $filearea) {
    if (!$file = get_rainmaker_file($trainingid, $uid, $filearea)) {
        return false;
    }
    $filename = $file->get_filename();
    $url = moodle_url::make_pluginfile_url(
                    $file->get_contextid(), $file->get_component(), $file->get_filearea(),
                    $file->get_itemid(), $file->get_filepath(), $file->get_filename(), $forcedownload = true);
    return [$filename, $url];
}
/**
 * function get_rainmaker_doc_url
 */
function local_pointsystem_cron() {
    global $DB;
    $requests = $DB->get_records('training_user_report', ['status' => 0]);
    foreach ($requests as $request) {
        user_training_report_export($request->trainingid, $request->userid);
    }
}

/**
 * User Enrolled training dropdown
 */
function training_dropdown() {
    global $DB;
    $usertrainings = [];
    $trainings = $DB->get_records('local_training', ['visible' => 1]);
    foreach ($trainings as $training) {
        if (!empty($training)) {
            $usertrainings[$training->id] = $training->name;
        }
    }
    return $usertrainings;
}

/**
 * team dropdown enrolled users
 */
function teamenrolled_user_dropdown($trainingid) {
    global $USER, $DB;
    $teamuserids = [];
    $teams = get_user_team($USER);
    foreach ($teams as $team) {
        $teamuserids[$team->userid] = $team->userid;
    }
    $enrolledusers = $DB->get_records('training_user_enrolment', ['training' => $trainingid]);
    foreach ($enrolledusers as $key => $enrolleduser) {
        if (!in_array($enrolleduser->userid, $teamuserids)) {
            unset($enrolledusers[$key]);
        }
    }
    $userdropdown = [];
    foreach ($enrolledusers as $users) {
        $username = $DB->get_record('user', ['id' => $users->userid],
        'Concat(firstname," ", lastname) as name');
        $userdropdown[$users->userid] = $username->name;
    }
    return $userdropdown;
}

/**
 * Supervisor point calculation
 */
function get_yourteam_based_point($user, $training) {
    global $DB;
    $count = 0;
    $teams = get_user_team($user);
    if ($teams) {
        foreach ($teams as $key => $team) {
            if (!$enrolled = $DB->get_record('training_user_enrolment', ['training' => $training,
            'userid' => $team->userid])) {
                unset($teams[$key]);
            }
        }
        $totaluser = count($teams);
        foreach ($teams as $tuser) {
            $status = training_completion_status($training, $tuser->userid);
            if ($status == 1) {
                $count++;
            }
        }
        if (!$totaluser) {
            return false;
        }
        $completedteamuser = number_format(($count / $totaluser) * 100, 1);
        $supervisorpoint = $DB->get_record('training_supervisor_point', ['training' => $training]);
        $pointwithpercent = [];
        if ($supervisorpoint) {
            if ($completedteamuser >= '90') {
                $pointwithpercent['point'] = $supervisorpoint->ninetoten;
                $pointwithpercent['percent'] = '90% - 100%';
                return $pointwithpercent;
            } else if ($completedteamuser >= '70') {
                $pointwithpercent['point'] = $supervisorpoint->seventoeight;
                $pointwithpercent['percent'] = '70% - 89%';
                return $pointwithpercent;
            } else if ($completedteamuser >= '50') {
                $pointwithpercent['point'] = $supervisorpoint->fivetosix;
                $pointwithpercent['percent'] = '50% - 69%';
                return $pointwithpercent;
            } else if ($completedteamuser >= '25') {
                $pointwithpercent['point'] = $supervisorpoint->twentyfivetofifty;
                $pointwithpercent['percent'] = '25 - 49%';
                return $pointwithpercent;
            } else if ($completedteamuser < '25') {
                $pointwithpercent['point'] = $supervisorpoint->lessthantwentyfive;
                $pointwithpercent['percent'] = 'less than 25%';
                return $pointwithpercent;
            }
        }
    }
    return;
}
/**
 * have team for download
 */
function have_team($user) {
    global $DB;
    $params = ['field' => 'yourhead', 'fieldvalue' => $user->idnumber];
    $sql = 'SELECT uid.* FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=". $user->id;
    $checkmanager = $DB->get_records_sql($sql, $params);
    if (!empty($checkmanager)) {
        return true;
    }
    return false;
}

/**
 * Tooltip message dynamic
 */
function supervisorteampoint_message($training) {
    global $DB;
    $supervisorpoint = $DB->get_record('training_supervisor_point', ['training' => $training]);
    $html = '';
    $html .= '<table id="myContentHover" border="4" bordercolor="black" cellpadding="15px"
       cellspacing="1" style="width: 800px;  display:none">';
    $html .= "
  <thead>
    <tr>
      <th scope='col'>" . get_string('completioprogress', 'local_pointsystem') . "</th>
      <th scope='col'>" . get_string('completionpoint', 'local_pointsystem') . "</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>" . get_string('ninetoten', 'local_pointsystem') . "</td>
      <td>" . $supervisorpoint->ninetoten . "</td>
    </tr>
    <tr>
      <td>" . get_string('seventoeight', 'local_pointsystem') . "</td>
      <td>" . $supervisorpoint->seventoeight . "</td>
    </tr>
    <tr>
      <td>" . get_string('fivetosix', 'local_pointsystem') . "</td>
      <td>" . $supervisorpoint->fivetosix . "</td>
    </tr>
    <tr>
      <td>" . get_string('twentyfivetofifty', 'local_pointsystem') . "</td>
      <td>" . $supervisorpoint->twentyfivetofifty . "</td>
    </tr>
    <tr>
      <td>" . get_string('lessthantwentyfive', 'local_pointsystem') . "</td>
      <td>" . $supervisorpoint->lessthantwentyfive . "</td>
    </tr>
   </tbody>
</table>";
    return $html;
}
/**
 * Notify user who have not completed the training
 */
function training_notification() {
    global $DB;
    $tranings = $DB->get_records('training_notificaion', ['active' => 1]);
    foreach ($tranings as $traning) {
        if ($traning->starttime && $traning->lastrun == 0) {
            $timetorun = $traning->starttime + $traning->sheduletime;
        } else {
            $timetorun = $traning->lastrun + $traning->sheduletime;
        }
        if ($timetorun <= time()) {
            $notifyuserlist = $DB->get_records('notify_user_list');
            if ($notifyuserlist) {
                foreach ($notifyuserlist as $notifyuser) {
                    if ($enrolled = $DB->get_record('training_user_enrolment', ['training' => $notifyuser->training,
                    'userid' => $notifyuser->userid])) {
                        $trainingstatus = $DB->get_record('training_completion', ['userid' => $notifyuser->userid,
                        'trainingid' => $notifyuser->training, 'status' => 0]);
                        if ($trainingstatus) {
                            notify_user_training__status($notifyuser->userid, $notifyuser->training, $traning);
                        }
                    }
                }
            } else {
                $enrolledusers = $DB->get_records('training_user_enrolment', ['training' => $traning->training]);
                foreach ($enrolledusers as $enrolleduser) {
                    $trainingstatus = $DB->get_record('training_completion', ['userid' => $enrolleduser->userid,
                    'trainingid' => $enrolleduser->training, 'status' => 0]);
                    if ($trainingstatus) {
                        notify_user_training__status($enrolleduser->userid, $enrolleduser->training, $traning);
                    }
                }
            }
            $traning->lastrun = time();
            $DB->update_record('training_notificaion', $traning);
        }
    }
}

/**
 * Status Report of User training
 */
function notify_user_training__status($userid, $trainingid, $emailsetting) {
    global $DB;
    $trainingdetails = '';
    $emailcontent = $emailsetting->message;
    $user = $DB->get_record('user', ['id' => $userid]);
    $trainingname = $DB->get_record('local_training', ['id' => $trainingid], 'name');
    $emailtext = str_replace("[[username]]", $user->firstname, $emailcontent);
    $sets = $DB->get_records('local_training_set', ['training' => $trainingid]);
    $tname = '<h2 style="margin-left:30px;">' . $trainingname->name . '</h2>';
    foreach ($sets as $set) {
        $setstatus = set_completion_status($set->id, $userid);
        $setstatus = $setstatus == 100 ? '<span style="color:green">Completed</span>' : '<span style="color:red">
        Not Completed</span>';
        $trainingdetails .= '<div style="margin:0 50px; padding-bottom:15px; border-bottom:1px solid #cdd2d8;">';
        $trainingdetails .= '<h3 style="margin-bottom:0;">' . $set->name .' - '. $setstatus . '</h3>';
        $trainingdetails .= '<p style="font-style: italic; color:#757575; margin:0;">' . $set->instruction . '</p>';
        $trainingdetails .= '</div>';
    }
    $emailtext = str_replace("[[trainingstatus]]", $tname . $trainingdetails, $emailtext);
    $fromuser = core_user::get_noreply_user();
    if ($emailsetting->sendas == 0) {
        $fromuser = get_admin();
    }
    $emailsent = email_to_user($user, $fromuser, $trainingname->name . ' Status', 'Text', $emailtext);
    if ($emailsent) {
        $data = new stdClass();
        $data->training = $trainingid;
        $data->userid = $userid;
        $data->notifystatus = 1;
        $data->notifytime = time();
        $DB->insert_record('training_notificaion_log', $data);
    }
}


/**
 * Function for move
 */
function swaprecords($tablename, $sortid, $tableid, $move) {
    global $DB;
    $params = [$sortid];
    if ($move == 'up') {
        $select = 'sortorder < ? ';
        $sort = 'sortorder DESC';
    } else {
        $select = 'sortorder > ? ';
        $sort = 'sortorder ASC';
    }
    fix_training_sortorder($tablename);
     $swaprecord = $DB->get_records_select($tablename, $select, $params, $sort, '*', 0, 1);
    if ($swaprecord) {
        $swaprecord = reset($swaprecord);
        $DB->set_field($tablename, 'sortorder', $swaprecord->sortorder, ['id' => $tableid]);
        $DB->set_field($tablename, 'sortorder', $sortid, ['id' => $swaprecord->id]);
        fix_training_sortorder($tablename);
    }
    redirect(new moodle_url('/local/pointsystem/index.php'));
}
/**
 * Function for move
 */
function set_swaprecords($tablename, $sortid, $trainingid, $move) {
    global $DB;
    $params = [$sortid, $trainingid];
    if ($move == 'up') {
        $select = 'sortorder < ? AND training = ?';
        $sort = 'sortorder DESC';
    } else {
        $select = 'sortorder > ? AND training = ?';
        $sort = 'sortorder ASC';
    }
    $param = ['training' => $trainingid];
    fix_training_sortorder($tablename, $param);
    $set = $DB->get_record($tablename, ['sortorder' => $sortid, 'training' => $trainingid]);
    $swaprecord = $DB->get_records_select($tablename, $select, $params, $sort, '*', 0, 1);
    if ($swaprecord) {
        $swaprecord = reset($swaprecord);
        $DB->set_field($tablename, 'sortorder', $swaprecord->sortorder, ['id' => $set->id]);
        $DB->set_field($tablename, 'sortorder', $sortid, ['id' => $swaprecord->id]);
        fix_training_sortorder($tablename, $param);
    }
    redirect(new moodle_url('/local/pointsystem/classes/editruleset.php?trainingid='.$trainingid));
}
/**
 * swap courses
 * Function for move
 */
function course_swap($tablename, $sortid, $setid, $move) {
    global $DB;
    $params = [$sortid, $setid];
    if ($move == 'up') {
        $select = 'sortorder < ? AND setid = ?';
        $sort = 'sortorder DESC';
    } else {
        $select = 'sortorder > ? AND setid = ?';
        $sort = 'sortorder ASC';
    }
    $param = ['setid' => $setid];
    fix_training_sortorder($tablename, $param);
    $courseset = $DB->get_record($tablename, ['sortorder' => $sortid, 'setid' => $setid]);
    $swaprecord = $DB->get_records_select($tablename, $select, $params, $sort, '*', 0, 1);
    if ($swaprecord) {
        $swaprecord = reset($swaprecord);
        $DB->set_field($tablename, 'sortorder', $swaprecord->sortorder, ['id' => $courseset->id]);
        $DB->set_field($tablename, 'sortorder', $sortid, ['id' => $swaprecord->id]);
        $param = ['setid' => $setid];
        fix_training_sortorder($tablename, $param);
    }

    redirect(new moodle_url('/local/pointsystem/classes/editruleset.php?trainingid='.$tableid));
}
/**
 * Function for complete activites in the set
 */
function set_completion_based_on_activities($setinfo, $userid) {
    global $DB;
    $courses = $DB->get_records('local_training_rule_set', ['setid' => $setinfo->id]);
    $totalactivites = 0;
    $userroles = user_roles($userid);
    foreach ($courses as $course) {
        $courseresticted = role_restricationset($course);
        if (!empty($courseresticted) && !empty($userroles)) {
            $courseaccess = role_based_access($courseresticted, $userroles);
            if ($courseaccess) {
                $totalactivites += completed_activities($course, $userid, $course->complete_any);
            }
        } else if (empty($courseresticted) && !empty($userroles)) {
            $totalactivites += completed_activities($course, $userid, $course->complete_any);
        } else if (empty($userroles) && empty($courseresticted)) {
            $totalactivites += completed_activities($course, $userid, $course->complete_any);
        }
    }
    if ($totalactivites >= $setinfo->completeactivities) {
        return 100;
    }
}

/**
 * User need to complete course based on role id
 */
function role_based_access($roles, $userroles) {
    $rolecode = [];
    $roles = explode(',', $roles);
    $userroles = explode(',', $userroles);
    foreach ($roles as $role) {
        $rolecode[] = trim($role);
    }
    if (!empty($rolecode) && !empty($userroles)) {
        foreach ($userroles as $value) {
            if (in_array($value, $rolecode)) {
                return true;
            }
        }
    }
    return false;
}

/**
 * user role configured or not
 */
function role_restricationset($course) {
    global $DB;
    $restriction = $DB->get_field('config', 'value', ['name' => 'courserestriction_' . $course->course]);
    if ($restriction) {
        return $restriction;
    }
    return 0;
}

/**
 * Function completed
 * get course activity completion status to complete to set
 */
function completed_activities($setcoursedata, $userid, $anyactivity = null) {
    global $CFG;
    require_once("{$CFG->libdir}/completionlib.php");
    $course = get_course($setcoursedata->course);
    $completion = new \completion_info($course);

    // First, let's make sure completion is enabled.
    if (!$completion->is_enabled()) {
        return null;
    }
    $activites = explode(',', $setcoursedata->complete_activities);
    // Get the number of modules that support completion.
    $modules = $completion->get_activities();
    if ($anyactivity == 0) {
        foreach ($modules as $key => $module) {
            if (!in_array($key, $activites)) {
                unset($modules[$key]);
            }
        }
        $count = count($modules);
        if (!$count) {
            return null;
        }
        // Get the number of modules that have been completed.
        $completed = 0;
        foreach ($modules as $module) {
            $data = $completion->get_data($module, false, $userid);
            $completed += $data->completionstate == COMPLETION_INCOMPLETE ? 0 : 1;
        }
        return $completed;
    } else if ($anyactivity != 0) {
        $count = count($modules);
        if (!$count) {
            return null;
        }
        // Get the number of modules that have been completed.
        $completed = 0;
        foreach ($modules as $module) {
            $data = $completion->get_data($module, false, $userid);
            $completed += $data->completionstate == COMPLETION_INCOMPLETE ? 0 : 1;
        }
        return $completed;
    }
}

/**
 * functin get_user roles
 */
function user_roles($userid) {
    global $DB;
    $fieldid = $DB->get_field('user_info_field', 'id', ['shortname' => 'roles']);
    $params = ['field' => 'roles', 'fieldid' => $fieldid];
    $sql = 'SELECT uid.*  FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " WHERE uif.shortname = :field AND uid.fieldid = :fieldid AND  uid.userid =".$userid;
    $checkmanager = $DB->get_record_sql($sql, $params);
    if (!empty($checkmanager)) {
        return $checkmanager->data;
    }
    return false;
}

/**
 * Function for  training/set/courseset the order
 */
function fix_training_sortorder($tablename, $params = []) {
    global $DB;
    $i = 1;
    $records = $DB->get_records($tablename, $params, 'sortorder ASC, id DESC', 'id, sortorder');
    foreach ($records as $record) {
        if ($record->sortorder != $i) {
            $record->sortorder = $i;
            $DB->update_record_raw($tablename, $record, true);
        }
        $i++;
    }
}
/**
 * function get training completion status
 */
function training_completion_status($trainingid, $userid) {
    global $DB;
    $point = $DB->get_record('training_completion', ['userid' => $userid, 'trainingid' => $trainingid]);
    if (!empty($point) && $point->status == 1) {
        return 1;
    }
    return 0;
}
/**
 * Function update team update data
 */
function user_teampoint_update() {
    global $DB;
    $trainings = $DB->get_records('local_training', ['visible' => 1]);
    foreach ($trainings as $training) {
        $trainingusers = $DB->get_records('training_user_enrolment', ['training' => $training->id]);
        foreach ($trainingusers as $user) {
            $userobj = $DB->get_record('user', ['id' => $user->userid], 'id,idnumber');
            if ($userobj->idnumber) {
                if (have_team($userobj)) {
                    $teampoint = get_yourteam_based_point($userobj, $training->id);
                    if ($teampoint['point']) {
                        $record = new stdClass();
                        $record->userid = $userobj->id;
                        $record->teampoint = $teampoint['point'];
                        $record->trainingid = $training->id;
                        if ($data = $DB->get_record('training_teambasedpoint', ['userid' => $userobj->id,
                        'trainingid' => $training->id])) {
                            if ($data->teampoint != $record->teampoint) {
                                $data->teampoint = $record->teampoint;
                                $DB->update_record('training_teambasedpoint', $data);
                            }
                        } else {
                            $DB->insert_record('training_teambasedpoint', $record);
                        }
                    }
                }
            }
        }
    }
}


/**
 * Get enrolled Training team members
 */
function enrolled_team_members($user, $trainingid, $limitfrom=0, $limintno=15) {
     global $DB;
    $params = ['field' => 'yourhead', 'fieldvalue' => $user->idnumber, 'training' => $trainingid];
    $sql = 'SELECT uid.*, uid.data as pfnumber, tue.training FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif LEFT JOIN {training_user_enrolment} tue ON uid.userid = tue.userid "
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=".$user->id.' AND tue.training = :training';
    $checkmanager = $DB->get_records_sql($sql, $params, $limitfrom, $limintno);
    if (!empty($checkmanager)) {
        return $checkmanager;
    }
}
/**
 * Get sub level team table
 */
function teammembers_list($userobje, $training) {
    global $DB;
    $enrolledtemauser = enrolled_team_members($userobje, $training);
    $table = new html_table();
    $table->attributes = ['class' => 'table'];
    foreach ($enrolledtemauser as $team) {
        $userinfo = $DB->get_record('user', ['id' => $team->userid], 'Concat(firstname, " " ,lastname)
        fullname, idnumber, id');
        $data = [];
        $data1 = [];
        $row = new html_table_row();
        $row1 = new html_table_row();
        $cell = new html_table_cell();
        $cell->text = '<span class="teamlevel tlevel-0">'.$userinfo->fullname .'</span>';
        $cell->style = 'width: 28%';
        $sets = $DB->get_records('local_training_set', ['training' => $team->training]);
        $totalsets = count($sets);
        if (have_team($userinfo)) {
            $cell->text = '<span class="teamlevel tlevel-0"><i class="fa fa-sitemap" aria-hidden="true"></i>'.
            $userinfo->fullname.'</span>';
            $cell->attributes = ['onclick' => "{myteam($team->userid, $training, $userinfo->idnumber)}",
            'class' => 'haschild'];
            $cell1 = new html_table_cell();
            $cell1->id = 'user_'.$team->userid.'_'.$training;
            $cell1->attributes = ['class' => 'child-ajax'];
            $cell1->colspan = $totalsets + 3;
            $data1[] = $cell1;
        }
        $data[] = $cell;
        $cell = new html_table_cell();
        $cell->text = $userinfo->idnumber;
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $status = training_completion_status($team->training, $team->userid);
        $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' : '<i class="fa fa-times" aria-hidden="true"></i>';
        $cell = new html_table_cell();
        $cell->text = $status;
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $setwidth = 54 / $totalsets;
        foreach ($sets as $set) {
            $setpoint = user_set_point($set->id, $team->userid, $team->training);
            $cell = new html_table_cell();
            $cell->text = ' (' . $setpoint . ')';
            $cell->style = "width: $setwidth%";
            $data[] = $cell;
        }
        $url = new moodle_url('/local/pointsystem/teamuser.php', ['userid' => $team->userid, 'training' => $team->training]);
        $cell = new html_table_cell();
        $cell->text = '<a href="'.$url.'" target="_blank">Details</a>';
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $row->cells = $data;
        $table->data[] = $row;
        if (have_team($userinfo)) {
                $row1->cells = $data1;
                $table->data[] = $row1;
        }
    }
    echo html_writer::table($table);
}
/**
 * Set point calculation upgraded function
 *
 */
function user_set_point($setid, $uid, $trainingid) {
    global $DB;
    $maxpoint = 0;
    $completionpoint = 0;
    $usercompletionpercentage = '';
    $setstatus = $DB->get_record('training_set_completion', ['setid' => $setid, 'userid' => $uid, 'training' => $trainingid]);
    if (!empty($setstatus)) {
         $usercompletionpercentage = $setstatus->status == 1 ? 100 : $usercompletionpercentage;
    }
    $definepoint = $DB->get_records('local_training_set_point', ['setid' => $setid]);
    $ifnotcompleted = true;
    foreach ($definepoint as $point) {
        if ($point->incompletionpoint != null) {
            if ($usercompletionpercentage >= $point->completionprogress) {
                $ifnotcompleted = false;
                $completionpoint = $point->completionpoint;
            }
            if ($ifnotcompleted) {
                $completionpoint = $point->incompletionpoint;
            }
            if ($point->completionpoint >= $maxpoint) {
                $maxpoint = $point->completionpoint;
            }
        } else {
            if ($usercompletionpercentage >= $point->completionprogress) {
                $completionpoint = $point->completionpoint;
            }
            if ($point->completionpoint >= $maxpoint) {
                $maxpoint = $point->completionpoint;
            }
        }
    }
    $completionpoint = $completionpoint == 0.00 ? 0 : $completionpoint;
    $maxpoint = $maxpoint == 0.00 ? 0 : $maxpoint;
    $poin = number_format($completionpoint, 1). ' / '.number_format($maxpoint, 1);
    return $poin;
}

/**
 * Team report Download Report
 */
function user_team_report() {
    global $DB;
    $requests = $DB->get_records('training_teamuser_report', ['status' => 0]);
    if ($requests) {
        foreach ($requests as $request) {
            user_team_training_report_export($request->trainingid, $request->userid);
        }
    }
}
/**
 * Create team download report
 */
function user_team_training_report_export($trainingid, $uid) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/pointsystem/classes/excellib.class.php');
    $table = get_userteam_table($trainingid, $uid);
    $matrix = [];
    $trainingname = $DB->get_record('local_training', ['id' => $trainingid], 'name');
    $filename = $trainingname->name . '_team_'.$uid. '.xlsx';
    $tempdir = make_temp_directory('training/teamreport');
    $tempfile = $tempdir . '/' . $filename;
    if (!empty($table->head)) {
        $countcols = count($table->head);
        $keys = array_keys($table->head);
        $lastkey = end($keys);
        foreach ($table->head as $key => $heading) {
            $matrix[0][$key] = str_replace("\n", ' ', htmlspecialchars_decode(strip_tags(nl2br($heading))));
        }
    }
    if (!empty($table->data)) {
        foreach ($table->data as $rkey => $row) {
            $row = (array) $row;
            $row = array_values($row);
            foreach ($row as $key => $item) {
                $matrix[$rkey + 1][$key] = str_replace("\n", ' ', htmlspecialchars_decode(strip_tags(nl2br($item))));
            }
        }
    }

    $downloadfilename = clean_filename($filename);
    // Creating a workbook.
    $workbook = new MoodleExcelWorkbook("-");
    // Sending HTTP headers.
    $workbook->send($filename);
    // Adding the worksheet.
    $myxls = $workbook->add_worksheet($filename);
    foreach ($matrix as $ri => $col) {
        foreach ($col as $ci => $cv) {
            $myxls->write_string($ri, $ci, $cv);
        }
    }
    $workbook->close($tempfile);
    $context = context_user::instance($uid);
    $fileinfo = [
        'contextid' => $context->id,
        'component' => 'local_pointsystem', // Mod_[your-mod-name].
        'filearea' => 'team_report', // Arbitrary string.
        'itemid' => $trainingid, // Use a unique id in the context of the filearea and you should be safe.
        'filepath' => '/', // Virtual path.
        'filename' => $filename];      // Virtual filename.
    $filestorage = get_file_storage();
    $file = $filestorage->get_file($fileinfo['contextid'], $fileinfo['component'],
    $fileinfo['filearea'], $fileinfo['itemid'], $fileinfo['filepath'], $fileinfo['filename']);
    if ($file) {
        $file->delete();
        $file = $filestorage->create_file_from_pathname($fileinfo, $tempfile);
    } else {
        $file = $filestorage->create_file_from_pathname($fileinfo, $tempfile);
    }
    $sql = 'UPDATE {training_teamuser_report} SET status=1 , timemodified=' . time() .
    ' WHERE trainingid=:training AND userid=:userid';
    $params = ['training' => $trainingid, 'userid' => $uid];
    $DB->execute($sql, $params);
    unlink($tempfile);
}

/**
 * User team point table
 */
function get_userteam_table($trainingid, $uid) {
    global $DB;
    $user = $DB->get_record('user', ['id' => $uid], 'id,idnumber');
    $enrolledusers = enrolled_team_members($user, $trainingid, 0, 0);
    $rows = [];
    $table = new stdclass;
    if (isset($enrolledusers)) {
        $header = [get_string('pfnumber', 'local_pointsystem'), get_string('fullname'),
        get_string('status').' (completed/not completed)'];
        $sets = $DB->get_records('local_training_set', ['training' => $trainingid]);
        foreach ($sets as $set) {
            $header[] = $set->name;
            $header[] = $set->name. ' ( Status)';
        }
        $header[] = get_string('teampoints', 'local_pointsystem');
        $table->head = $header;
        foreach ($enrolledusers as $user) {
            $userinfo = $DB->get_record('user', ['id' => $user->userid], 'Concat(firstname, " " ,
            lastname)  fullname, idnumber, id');
            $row = get_user_training_status($userinfo->id, $trainingid);
            $rows[] = $row;
            $enrolleduserslevel1 = enrolled_team_members($userinfo, $trainingid, 0, 0);
            if (!empty($enrolleduserslevel1)) {
                foreach ($enrolleduserslevel1 as $userlevelone) {
                    $userinfo = $DB->get_record('user', ['id' => $userlevelone->userid],
                    'Concat(firstname, " " ,lastname)  fullname, idnumber, id');
                    $row = get_user_training_status($userinfo->id, $trainingid);
                    $rows[] = $row;
                    $enrolleduserslevel2 = enrolled_team_members($userinfo, $trainingid, 0, 0);
                    if (!empty($enrolleduserslevel2)) {
                        foreach ($enrolleduserslevel2 as $userleveltwo) {
                            $userinfo = $DB->get_record('user', ['id' => $userleveltwo->userid],
                            'Concat(firstname, " " ,lastname)  fullname, idnumber, id');
                            $row = get_user_training_status($userinfo->id, $trainingid);
                            $rows[] = $row;
                            $enrolleduserslevel3 = enrolled_team_members($userinfo, $trainingid, 0, 0);
                            if (!empty($enrolleduserslevel3)) {
                                foreach ($enrolleduserslevel3 as $userlevelthree) {
                                    $userinfo = $DB->get_record('user', ['id' => $userlevelthree->userid],
                                    'Concat(firstname, " " ,lastname)  fullname, idnumber, id');
                                    $row = get_user_training_status($userinfo->id, $trainingid);
                                    $rows[] = $row;
                                    $enrolleduserslevel4 = enrolled_team_members($userinfo, $trainingid, 0, 0);
                                    if (!empty($enrolleduserslevel4)) {
                                        foreach ($enrolleduserslevel4 as $userlevelfour) {
                                            $row = get_user_training_status($userlevelfour->userid, $trainingid);
                                            $rows[] = $row;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        $table->data = $rows;
    }
    return $table;
}
