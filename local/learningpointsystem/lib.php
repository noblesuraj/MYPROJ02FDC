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
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
define("ANY_SELECTED_ACTIVITY_RULE", 1);
define("SELECTED_ACTIVITY_RULE", 2);
define("SELECTED_TEAM_DOWNLOAD", 1);
define("FULL_TEAM_DOWNLOAD", 2);
/**
 * program tabs
 */
function program_tabs($id, $active = '') {
    $tabs = [];
    $tab1title = get_string('programinfo', 'local_learningpointsystem');
    $tab2title = get_string('managerules', 'local_learningpointsystem');
    $tab3title = get_string('manageroles', 'local_learningpointsystem');
    $tab4title = get_string('managepoint', 'local_learningpointsystem');
    $tab5title = get_string('programenrollment', 'local_learningpointsystem');
    $tab6title = get_string('supervisorpoint', 'local_learningpointsystem');
    $tab7title = get_string('badge', 'local_learningpointsystem');
    $tab8title = get_string('notification', 'local_learningpointsystem');
    // IS report tab.
    switch ($active) {

        case 'program':
            $tab1title = '<strong>' . get_string('programinfo', 'local_learningpointsystem') . '</strong>';
            break;
        case 'programset':
            $tab2title = '<strong>' . get_string('managerules', 'local_learningpointsystem') . '</strong>';
            break;
        case 'programsetroles':
            $tab3title = '<strong>' . get_string('manageroles', 'local_learningpointsystem') . '</strong>';
            break;
        case 'programsetpoint':
            $tab4title = '<strong>' . get_string('managepoint', 'local_learningpointsystem') . '</strong>';
            break;
        case 'assignprogram':
            $tab5title = '<strong>' . get_string('programenrollment', 'local_learningpointsystem') . '</strong>';
            break;
        case 'supervisorpoint':
            $tab6title = '<strong>' . get_string('supervisorpoint', 'local_learningpointsystem') . '</strong>';
            break;
        case 'badge':
            $tab7title = '<strong>' . get_string('badge', 'local_learningpointsystem') . '</strong>';
            break;
        case 'notification':
            $tabtitle = '<strong>' . get_string('notification', 'local_learningpointsystem') . '</strong>';
            break;
        case 'setisreport':
            $tabtitle = '<strong>' . get_string('is_report', 'local_learningpointsystem') . '</strong>';
            break;
    }

    $url = new moodle_url('/local/learningpointsystem/classes/editprogram.php', ['id' => $id]);
    $tabs[] = new tabobject('program', $url, $tab1title, 'Manage program', true);
    $url = new moodle_url('/local/learningpointsystem/classes/editruleset.php', ['programid' => $id]);
    $tabs[] = new tabobject('programset', $url, $tab2title, 'Manage rules', true);
    $url = new moodle_url('/local/learningpointsystem/classes/setrole.php', ['programid' => $id]);
    $tabs[] = new tabobject('programsetroles', $url, $tab3title, 'Manage roles', true);
    $url = new moodle_url('/local/learningpointsystem/classes/editpoint.php', ['programid' => $id]);
    $tabs[] = new tabobject('programsetpoint', $url, $tab4title, 'Manage points', false);
    $url = new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $id]);
    $tabs[] = new tabobject('assignprogram', $url, $tab5title, 'Manage enrollments', false);
    $url = new moodle_url('/local/learningpointsystem/classes/supervisorpoint.php', ['programid' => $id]);
    $tabs[] = new tabobject('supervisorpoint', $url, $tab6title, 'Manage supervisor point', false);
    $url = new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $id]);
    $tabs[] = new tabobject('badge', $url, $tab7title, 'Manage Badges', false);
    $url = new moodle_url('/local/learningpointsystem/classes/notification.php', ['programid' => $id]);
    $tabs[] = new tabobject('notification', $url, $tab8title, 'Manage Notification', false);
    // IS report tab.
    print_tabs([$tabs], $active);
}
/**
 * set generate unique id
 */
function setgenerate_unique_id() {
    return uniqid(rand());
}
/**
 * program course rule
 */
function program_course_rule($setdata, $nofocourse, $currentcourse) {

    global $DB, $CFG;
    require_once($CFG->libdir . '/completionlib.php');
    $course = $DB->get_record('course', ['id' => $setdata->course, 'visible' => 1]);

    if (!$course) { // Don't need to show the rule set for the course which is in hidden mode.
        return '';
    }

    $completion = new completion_info($course);
    $cmactivities = $completion->get_activities();

    $setid = '';

    $programsetinstance = new program_set($setdata->setid);
    $setinfo = $programsetinstance->get();
    $setid = $setinfo->set_identity;
    $completedactivites = $setdata->complete_activities ? explode(',', $setdata->complete_activities) : 0;
    $courseid = $course->id;
    $setdata->activities = explode(',', $setdata->activities);
    if ($setdata->activities) {

        $html = '';
        $up = '';
        $down = '';
        $html .= html_writer::start_tag('div', ['class' => 'course-actvitiy-box mt-2',
                 'id' => 'container-' . $setid . '-' . $courseid]);
        $html .= html_writer::start_tag('div', ['class' => 'course-box']);
        $deletecoursebox = '<a href="#" remove-set-course ="container-' .
                           $setid . '-' . $courseid . '"  title= "' . get_string('removecourse', 'local_learningpointsystem') .
                           '" class="removesetcourseedit text-danger"><i class="fa fa-times" aria-hidden="true"></i></a>';
        if ($currentcourse == 1 && $nofocourse != 1) {
            $down = '<a href="#" move-set-course ="container-' .
            $setdata->setid . '-' . $courseid . '-' . $setdata->sortorder . '"  action="down"  title= "down"
            class="movesetcourseedit coursemove"><i class="fa fa-arrow-down" aria-hidden="true"></i></a>';
        } else if ($nofocourse == $currentcourse && $nofocourse != 1) {
            $up = '<a href="#" move-set-course ="container-' . $setdata->setid . '-'
            . $courseid . '-' . $setdata->sortorder . '"  action="up"  title= "Up"
            class="movesetcourseedit coursemove"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>';
        } else if ($nofocourse != 1) {
            $up = '<a href="#" move-set-course ="container-' . $setdata->setid . '-' .
            $courseid . '-' . $setdata->sortorder . '"  action="up"  title= "Up"
            class="movesetcourseedit coursemove uparrow"><i class="fa fa-arrow-up"
            aria-hidden="true"></i></a>';
            $down = '<a href="#" move-set-course ="container-' . $setdata->setid . '-' .
            $courseid . '-' . $setdata->sortorder . '"  action="down"  title= "down"
            class="movesetcourseedit coursemove"><i class="fa fa-arrow-down"
            aria-hidden="true"></i></a>';
        }

        $html .= html_writer::tag('h5', $course->fullname . '' . $up . $down . $deletecoursebox,
                 ['class' => 'course-box-title']);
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
        $html .= html_writer::tag('h5', get_string("or", "local_learningpointsystem"));
        $html .= html_writer::end_tag('div');
        $html .= html_writer::start_tag('div', ['class' => 'col-6']);
        $html .= html_writer::start_tag('ul', ['class' => 'activitiesitemslist', 'set-id' => $setid,
                 'course-set' => $setid . '#' . $courseid]);
        $disabled = '';
        if ($setdata->complete_any) {
            $disabled = 'disabled="disabled"';
        }
        $html .= html_writer::start_tag('li');
        $html .= "<input type='checkbox' $disabled set-id = '$setid' class='checkall' course-set =
                 '$setid#$courseid' />&nbsp;" . get_string('all');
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
        $html .= html_writer::end_tag('div');
    }
    return $html;
}
/**
 * Extends the global navigation with a link to the Learning Point System for users with appropriate capability.
 *
 * @param global_navigation $navigation The global navigation object to extend.
 */
function local_learningpointsystem_extend_navigation(global_navigation $navigation) {
    $context = context_system::instance();
    if (is_siteadmin() || has_capability('local/learningpointsystem:manage_program', $context)) {
        $mainnode = $navigation->add(get_string('manageprogram', 'local_learningpointsystem'),
                    new moodle_url('/local/learningpointsystem/index.php'), 0, 'manage program',
                    'local_learningpointsystem');
        $mainnode->nodetype = 1;
        $mainnode->collapse = false;
        $mainnode->forceopen = true;
        $mainnode->showinflatnavigation = true;
    }
}
/**
 * To get courseid from the sets
 */
function get_programset_courses_id($tid) {
    global $DB;
    $courseids = [];
    $sets = $DB->get_records('program_set', ['program' => $tid]);
    if (!empty($sets)) {
        foreach ($sets as $set) {
            $courses = $DB->get_records('program_rule_set', ['setid' => $set->id]);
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
function userenrol__intocourse($courseids, $users, $roleid, $programid) {
    global $DB;
    if ($courseids) {
        core_php_time_limit::raise();
        // Increase memory limit.
        raise_memory_limit(MEMORY_EXTRA);
        foreach ($courseids as $courseid) {
            $context = context_course::instance($courseid);
            foreach ($users as $user) {
                $userexists = $DB->record_exists('user', ['id' => $user, 'deleted' => 0]);
                if ($userexists) {
                    $userroleaccess = rolebased_course_access($programid, $courseid, $user);
                    if ($userroleaccess) {
                        enrol_try_internal_enrol($courseid, $user, $roleid);
                        if (!$record = $DB->record_exists('program_user_enrolment',
                            ['userid' => $user, 'program' => $programid])) {
                            $DB->insert_record('program_user_enrolment', ['program' => $programid,
                            'userid' => $user, 'cohortid' => 0, 'roleid' => $roleid, 'status' => ENROL_USER_ACTIVE,
                            'timecreated' => time(), 'timemodified' => time()]);
                        }
                    } else {
                        if (!$record = $DB->record_exists('program_user_enrolment', ['userid' => $user,
                            'program' => $programid]) && $userexists) {
                            $DB->insert_record('program_user_enrolment', ['program' => $programid,
                            'userid' => $user, 'cohortid' => 0, 'roleid' => $roleid, 'status' => ENROL_USER_ACTIVE,
                            'timecreated' => time(), 'timemodified' => time()]);
                        }
                    }
                } else {
                    if (!$record = $DB->record_exists('program_user_enrolment', ['userid' => $user,
                        'program' => $programid]) && $userexists) {
                        $DB->insert_record('program_user_enrolment', ['program' => $programid,
                        'userid' => $user, 'cohortid' => 0, 'roleid' => $roleid, 'status' => ENROL_USER_ACTIVE,
                        'timecreated' => time(), 'timemodified' => time()]);
                    }
                }
            }
        }
    }
}

/**
 * Enrol user based on cohorts.
 */
function userenrol_cohorts_intocourse($courseids, $cohorts, $roleid, $programid) {
    global $DB, $CFG;
    $plugin = enrol_get_plugin('manual');
    foreach ($courseids as $courseid) {
        $course = $DB->get_record('course', ['id' => $courseid], '*', MUST_EXIST);
        foreach ($cohorts as $cohortid) {
            $context = context_course::instance($courseid);
            list($esql, $params) = get_enrolled_sql($context);
            $sql = "SELECT cm.userid FROM {cohort_members} cm LEFT JOIN ($esql) u ON u.id = cm.userid " .
                    "WHERE cm.cohortid = :cohortid AND u.id IS NULL";
            $params['cohortid'] = $cohortid;
            $members = $DB->get_fieldset_sql($sql, $params);
            $minstance = $DB->get_record('enrol', ['courseid' => $courseid, 'enrol' => 'manual']);
            foreach ($members as $userid) {
                if (!$self = enrol_selfenrol_available($courseid)) {
                    $userroleaccess = rolebased_course_access($programid, $courseid, $userid);
                    if ($userroleaccess) {
                        $plugin->enrol_user($minstance, $userid, $roleid, time(), 0, $status, $CFG->recovergradesdefault);
                        if (!$record = $DB->record_exists('program_user_enrolment', ['userid' =>
                            $userid, 'program' => $programid])) {
                            $DB->insert_record('program_user_enrolment', ['program' => $programid,
                            'userid' => $userid, 'cohortid' => $cohortid, 'roleid' => $roleid,
                            'status' => ENROL_USER_ACTIVE, 'timecreated' => time(), 'timemodified' => time()]);
                        }
                    }
                }
            }
        }
    }
}

/**
 * Unenroll user from program and diffrent courses.
 */
function unenrol_user_from_program($ueid, $programid) {
    global $DB;
    if (!empty($ueid) && !empty($programid)) {
        $DB->delete_records('program_user_enrolment', ['userid' => $ueid, 'program' => $programid]);
        return true;
    } else {
        return false;
    }
}

/**
 * Unenrol cohort from traning.
 */
function unenrol_cohorts_from_program($cohortid, $programid) {
    global $DB;

    if ($cohort = $DB->record_exists('program_user_enrolment', ['cohortid' => $cohortid, 'program' => $programid])) {
        // Customint1.
        $instances = $DB->get_records('enrol', ['customint1' => $cohortid]);
        foreach ($instances as $instance) {
            $DB->delete_records('user_enrolments', ['enrolid' => $instance->id]);
        }
        $DB->delete_records('enrol', ['customint1' => $cohortid]);
        $DB->delete_records('program_user_enrolment', ['cohortid' => $cohortid]);
    }
}

/**
 * User Enrolled program dropdown.
 */
function get_user_program_dropdown($uid) {
    global $DB;
    $sql = "SELECT p.id, p.name, tenrol.program FROM {program} p "
            . " JOIN {program_user_enrolment} tenrol ON tenrol.program = p.id "
            . " WHERE tenrol.userid =:userid AND p.visible =:visible "
            . " ORDER BY p.sortorder ASC ";
    $userprograms = $DB->get_records_sql_menu($sql, ['userid' => $uid, 'visible' => 1]);
    return $userprograms;
}

/**
 * Total point of a program for user.
 */
function maxpointof_programset($setid) {
    global $DB;
    $maxpoint = 0;
    $setpoints = $DB->get_records('program_set_point', ['setid' => $setid]);
    foreach ($setpoints as $pointrow) {
        if ($pointrow->completionpoint >= $maxpoint) {
            $maxpoint = $pointrow->completionpoint;
        }
    }
    return $maxpoint;
}
/**
 * Enrolled program for dropdown
 * user enrolled in the program or not
 */
function get_first_enrolled_program() {
    global $USER, $DB;
    $sql = 'SELECT p.id, p.name, tenrol.program FROM {program} p
            JOIN {program_user_enrolment} tenrol ON tenrol.program = p.id
            WHERE tenrol.userid =:userid  AND p.visible =1
            ORDER BY p.sortorder ASC ';
    $program = $DB->get_record_sql($sql, ['userid' => $USER->id], IGNORE_MULTIPLE);
    return !empty($program) ? $program->program : 0;
}

/**
 * Delete program with user program enrollment and points
 */
function delete_program($programid) {
    global $DB;
    $programsets = $DB->get_records('program_set', ['program' => $programid]);
    foreach ($programsets as $set) {
        $DB->delete_records('program_rule_set', ['setid' => $set->id]);
        $param = ['setid' => $set->id];
        fix_program_sortorder('program_rule_set', $param);
        $DB->delete_records('set_learninghourspoint', ['setid' => $set->id]);
    }
    $DB->delete_records('program_set', ['program' => $programid]);
    $params = ['program' => $programid];
    fix_program_sortorder('program_set', $params);
    $DB->delete_records('program_user_enrolment', ['program' => $programid]);
    $DB->delete_records('program', ['id' => $programid]);
    fix_program_sortorder('program');
}

/**
 * Get table for team report(Learning point / Learning hours)
 */
function get_userteam_report_table($programid, $uid) {
    global $DB;
    $table = new stdclass;
    $header = [get_string('pfnumber', 'local_learningpointsystem'),
              get_string('fullname'), get_string('status') . ' (completed/not completed)'];
    $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
    if (is_learningpointenable($programid)) {
        $row = ['', '', ''];
        $totalhours = 0;
        foreach ($sets as $set) {
            $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
            $header[] = $set->name;
            $header[] = '';
            $header[] = $set->name . ' ( Status)';
            $row[] = 'Learning hours' . ' (' . $points->learninghours . ')';
            $row[] = 'Point (' . $points->learningpoint . ')';
            $row[] = '';
            $totalhours += $points->learninghours;
        }
        $row[] = '';
        $header[] = "Total Learning hours" . ' (' . $totalhours . ')';
        $table->head = $header;
        $table->data = get_program_userteam_table($programid, $uid);
        if (!isset($table->data) || !is_array($table->data)) {
            $table->data = [];
        }
        array_unshift($table->data, $row);
    } else {
        $row = ['', '', ''];
        $totalhours = 0;
        foreach ($sets as $set) {
            $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
            $header[] = $set->name;
            $header[] = $set->name . ' ( Status)';
            $row[] = 'Learning hours' . ' (' . $points->learninghours . ')';
            $row[] = '';
            $totalhours += $points->learninghours;
        }
        $row[] = '';
        $table->head = $header;
        $header[] = "Total Learning hours" . ' (' . $totalhours . ')';
        $table->data = get_program_userteam_table($programid, $uid);
        if (!isset($table->data) || !is_array($table->data)) {
            $table->data = [];
        }
        array_unshift($table->data, $row);
    }
    return $table;
}
/**
 * Get table for team report(Learning point / Learning hours)
 */
function get_userteam_isreport_table($programid, $uid) {
    global $DB;
    $table = new stdclass;
    $header = [get_string('pfnumber', 'local_learningpointsystem'), get_string('fullname')];
    if (is_courseisreport_enable($programid)) {
        $getuserschild = $DB->get_record('usershierarchy_records', ['userid' => $uid]);
        $getusersrecords = explode(",", $getuserschild->childuserids);
        $userids = [];
        foreach ($getusersrecords as $useriddata) {
            if (user_have_program($useriddata , $programid)) {
                $userids[] = $useriddata;
            }
        }
    }
    $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
    foreach ($sets as $set) {
        $coursename = $DB->get_record('course', ['id' => $set->courseid])->fullname;
        $header[] = $coursename;
    }
    $table->head = $header;
    foreach ($userids as $useriddata) {
        $table->data[] = get_user_program_isreport_data($useriddata, $programid);
    }
    return $table;
}

/**
 * Export User program Report
 */
function user_program_report_export($programid, $uid, $download) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');

    $table = get_program_table($programid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '_' . date('d-m-Y H::i::s', time()) . '.xlsx';
    $tempdir = make_temp_directory('program/report');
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
        'component' => 'local_learningpointsystem', // Mod_[your-mod-name].
        'filearea' => 'programuser_report', // Arbitrary string.
        'itemid' => $programid, // Use a unique id in the context of the filearea and you should be safe.
        'filepath' => '/', // Virtual path.
        'filename' => $filename];      // Virtual filename.
    $filestorage = get_file_storage();
    $file = $filestorage->create_file_from_pathname($fileinfo, $tempfile);
    $sql = 'Update {program_user_report} set status=1 , timemodified=' . time() . ' Where programid=:program AND userid=:userid';
    $params = ['program' => $programid, 'userid' => $uid, 'downloadtype' => $download];
    $DB->execute($sql, $params);
    unlink($tempfile);
}


/**
 * Export User program Report
 */
function user_program_isreport_export($programid, $uid, $download) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    $table = get_program_isreport_table($programid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '_IS_report_' . date('d-m-Y H::i::s', time()) . '.xlsx';
    $tempdir = make_temp_directory('program/report');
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
        'component' => 'local_learningpointsystem', // Mod_[your-mod-name].
        'filearea' => 'programuser_isreport', // Arbitrary string.
        'itemid' => $programid, // Use a unique id in the context of the filearea and you should be safe.
        'filepath' => '/', // Virtual path.
        'filename' => $filename];      // Virtual filename.
    $filestorage = get_file_storage();
    $file = $filestorage->create_file_from_pathname($fileinfo, $tempfile);
    $sql = 'Update {program_user_is_report} set status=1 , timemodified=' . time() . ' Where programid=:program AND userid=:userid';
    $params = ['program' => $programid, 'userid' => $uid, 'downloadtype' => $download];
    $DB->execute($sql, $params);
    unlink($tempfile);
}

/**
 * Get users program reports
 */
function get_program_table($programid) {
    global $DB;
    $table = new stdclass;
    $header = [get_string('pfnumber', 'local_learningpointsystem'),
              get_string('fullname'), get_string('status') . ' (completed/not completed)'];
    $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
    $program = new program_info($programid);
    $programusers = $program->get_program_user(0, 0);
    $programusers = (object) $programusers;
    if (is_learningpointenable($programid)) {
        $totalhours = 0;
        $row = ['', '', ''];
        foreach ($sets as $set) {
            $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
            $header[] = $set->name;
            $header[] = '';
            $header[] = $set->name . ' ( Status)';
            $row[] = 'Learning hours' . ' (' . $points->learninghours . ')';
            $row[] = 'Point (' . $points->learningpoint . ')';
            $row[] = '';
            $totalhours += $points->learninghours;
        }
        $row[] = '';
        $header[] = "Total Learning hours" . '(' . $totalhours . ')';
        $table->head = $header;
        foreach ($programusers->users as $user) {
            $table->data[] = get_user_program_status($user->userid, $programid);
        }
        if (!isset($table->data) || !is_array($table->data)) {
            $table->data = [];
        }
        array_unshift($table->data, $row);
    } else {
        $row = ['', '', ''];
        $totalhours = 0;
        foreach ($sets as $set) {
            $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
            $header[] = $set->name;
            $header[] = $set->name . ' ( Status)';
            $row[] = 'Learning hours' . ' (' . $points->learninghours . ')';
            $row[] = '';
            $totalhours += $points->learninghours;
        }
        $row[] = '';
        $header[] = "Total Learning hours" . '(' . $totalhours . ')';
        $table->head = $header;
        foreach ($programusers->users as $user) {
            $table->data[] = get_user_program_status($user->userid, $programid);
        }
        if (!isset($table->data) || !is_array($table->data)) {
            $table->data = [];
        }
        array_unshift($table->data, $row);
    }

    return $table;
}

/**
 * Get users program isreport_table
 */
function get_program_isreport_table($programid) {
    global $DB;
    $table = new stdclass;
    $header = [get_string('pfnumber', 'local_learningpointsystem'), get_string('fullname')];
    $program = new program_info($programid);
    $programusers = $program->get_program_user(0, 0);
    $programusers = (object) $programusers;
    $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
    foreach ($sets as $set) {
        $coursename = $DB->get_record('course', ['id' => $set->courseid])->fullname;
        $header[] = $coursename;
    }
    $table->head = $header;
    foreach ($programusers->users as $user) {
        $table->data[] = get_user_program_isreport_data($user->userid, $programid);
    }
    return $table;
}

/**
 * User program isreport_data
 */
function get_user_program_isreport_data($uid, $programid) {
    global $DB, $CFG;
    $user = $DB->get_record('user', ['id' => $uid], 'idnumber, Concat(firstname, " " ,lastname)  fullname');
    $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
    foreach ($sets as $set) {
        $coursename = $DB->get_record('course', ['id' => $set->courseid])->fullname;
        $user->$coursename = check_user_enrol_or_not($set->setid, $set->courseid, $uid);
    }
    return $user;
}

/**
 * User program status
 */
function get_user_program_status($uid, $programid, $learner = false) {
    global $DB, $CFG;
    $learninghours = is_learningpointenable($programid) ? true : false;
    $user = $DB->get_record('user', ['id' => $uid], ' idnumber, Concat(firstname, " " ,lastname)  fullname');
    $status = program_completion_status($programid, $uid);
    if ($status) {
        $user->status = get_string('completed', 'local_learningpointsystem');
    } else {
        $user->status = get_string('notcompleted', 'local_learningpointsystem');
    }
    $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
    $completedhours = 0;
    foreach ($sets as $set) {
        $userset = $DB->get_record('program_set_completion', ['setid' => $set->id, 'userid' => $uid]);
        if (empty($userset)) {
            $userscore = new stdClass();
            $userset = new stdClass();
            $userminutes = set_usercompleted_hours($set, $uid);
            $userhours = hours_formating($userminutes);
            if ($learninghours) {
                $userscore->hours = $userminutes;
                $point = get_set_points($set, $userhours);
                $userscore->point = $point;
                $userset->status = ($point->earnedpoint >= $point->maxpoint) ? 1 : 0;
            } else {
                $userscore->completedhours = $userminutes;
                $displayhours = get_formatted_learninghours($set, $userhours);
                $userset->status = ($userhours >= $displayhours->totalhours) ? 1 : 0;
            }
        } else {
            $userscore = json_decode($userset->score);
        }
        if ($userset->status == 1) {
            $setstatus = get_string('completed', 'local_learningpointsystem');
        } else {
            $setstatus = get_string('notcompleted', 'local_learningpointsystem');
        }
        $setname = $set->name;
        $setstatuscol = $set->name . ' ( Status)';
        if ($learninghours) {
            $hours = 'hours' . $set->id;
            $user->$hours = display_hours_minutes($userscore->hours);
            $point = 'point' . $set->id;
            $user->$point = $userscore->point->earnedpoint;
            $completedhours += $userscore->hours;
        } else {
            $hours = 'hours' . $set->id;
            $user->$hours = display_hours_minutes($userscore->completedhours);
            $completedhours += $userscore->completedhours;
        }
        $user->$setstatuscol = $setstatus;
    }
    $user->totalhours = display_hours_minutes($completedhours);
    if ($learner) {
            $user->lastactivitytime = ($learner != 0) ?
            userdate($learner, get_string('strtimeformat', 'local_learningpointsystem')) : '-';
    }
    return $user;
}
/**
 * Pluginfile function
 */
function local_learningpointsystem_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {

    if ($filearea) {
        $fs = get_file_storage();
        $filename = $args[1];
        $itemid = $args[0];
        if ($file = $fs->get_file($context->id, 'local_learningpointsystem', $filearea, $itemid, '/', $filename)) {

            send_stored_file($file, 0, 0, $forcedownload);
        } else {
            send_file_not_found();
        }
    }
}
/**
 * get program file
 */
function get_program_file($programid, $uid, $filearea) {
    $context = context_user::instance($uid);
    $fs = get_file_storage();
    $files = $fs->get_area_files($context->id, 'local_learningpointsystem',
             $filearea, $programid, $sort = false, $includedirs = false);
    if (!count($files)) {
        return false;
    }
    $files = array_reverse($files);
    return array_shift($files);
}
/**
 * get program document url
 */
function get_program_doc_url($programid, $uid, $filearea) {
    if (!$file = get_program_file($programid, $uid, $filearea)) {
        return false;
    }
    $filename = $file->get_filename();
    $url = moodle_url::make_pluginfile_url(
                    $file->get_contextid(), $file->get_component(),
                    $file->get_filearea(), $file->get_itemid(), $file->get_filepath(),
                    $file->get_filename(), $forcedownload = true);
    return [$filename, $url];
}
/**
 * cron
 */
function local_learningpointsystem_cron() {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/program.class.php');
    $requests = $DB->get_records('program_enrolment_sync', ['syncstatus' => 0]);
    foreach ($requests as $request) {
        $params = [];
        $params['programid'] = $request->programid;
    }
}

/**
 * User Enrolled program dropdown
 */
function program_dropdown() {
    global $DB;
    $programs = $DB->get_records_menu('program', ['visible' => 1]);
    return $programs;
}

/**
 * team dropdown enrolled users
 */
function program_teamenrolled_user_dropdown($programid) {
    global $USER, $DB;
    $params = ['field' => 'yourhead', 'fieldvalue' => $USER->idnumber, 'program' => $programid];
    $sql = 'SELECT uid.userid, CONCAT(u.firstname, " ", u.lastname) as fullname,uid.*,  uid.data as pfnumber, pue.program '
            . ' FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " LEFT JOIN {program_user_enrolment} pue ON uid.userid = pue.userid "
            . "LEFT JOIN  {user} u  ON u.id = pue.userid"
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=" . $USER->id . ' AND pue.program = :program';
    $userdropdown = $DB->get_records_sql_menu($sql, $params);
    if (!empty($userdropdown)) {
        return $userdropdown;
    }
    return $userdropdown;
}

/**
 * Supervisor point calculation
 */
function get_yourprogramteam_based_point($user, $program) {
    global $DB;
    $count = 0;
    $teams = get_user_team($user);
    if ($teams) {
        foreach ($teams as $key => $team) {
            if (!$enrolled = $DB->get_record('program_user_enrolment', ['program' => $program, 'userid' => $team->userid])) {
                unset($teams[$key]);
            }
        }
        $totaluser = count($teams);
        foreach ($teams as $tuser) {
            $status = program_completion_status($program, $tuser->userid);
            if ($status == 1) {
                $count++;
            }
        }
        if (!$totaluser) {
            return false;
        }
        $completedteamuser = number_format(($count / $totaluser) * 100, 1);
        $supervisorpoint = $DB->get_record('program_supervisorpoint', ['program' => $program]);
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
 * Tooltip message dynamic
 */
function program_supervisorteampoint_message($program) {
    global $DB;
    $supervisorpoint = $DB->get_record('program_supervisorpoint', ['program' => $program]);
    $html = '';
    $html .= '<table id="myContentHover" border="4" bordercolor="black" cellpadding="15px"
       cellspacing="1" style="width: 800px;  display:none">';
    $html .= "
  <thead>
    <tr>
      <th scope='col'>" . get_string('completioprogress', 'local_learningpointsystem') . "</th>
      <th scope='col'>" . get_string('completionpoint', 'local_learningpointsystem') . "</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>" . get_string('ninetoten', 'local_learningpointsystem') . "</td>
      <td>" . $supervisorpoint->ninetoten . "</td>
    </tr>
    <tr>
      <td>" . get_string('seventoeight', 'local_learningpointsystem') . "</td>
      <td>" . $supervisorpoint->seventoeight . "</td>
    </tr>
    <tr>
      <td>" . get_string('fivetosix', 'local_learningpointsystem') . "</td>
      <td>" . $supervisorpoint->fivetosix . "</td>
    </tr>
    <tr>
      <td>" . get_string('twentyfivetofifty', 'local_learningpointsystem') . "</td>
      <td>" . $supervisorpoint->twentyfivetofifty . "</td>
    </tr>
    <tr>
      <td>" . get_string('lessthantwentyfive', 'local_learningpointsystem') . "</td>
      <td>" . $supervisorpoint->lessthantwentyfive . "</td>
    </tr>
   </tbody>
</table>";
    return $html;
}

/**
 * Notify user who have not completed the program
 */
function program_notification() {
    global $DB;
    $tranings = $DB->get_records('program_notificaion', ['active' => 1]);
    foreach ($tranings as $traning) {
        if ($traning->starttime && $traning->lastrun == 0) {
            $timetorun = $traning->starttime + $traning->sheduletime;
        } else {
            $timetorun = $traning->lastrun + $traning->sheduletime;
        }
        if ($timetorun <= time()) {
            $notifyuserlist = $DB->get_records('program_notify_userlist');
            if ($notifyuserlist) {
                foreach ($notifyuserlist as $notifyuser) {
                    if ($enrolled = $DB->get_record('program_user_enrolment',
                        ['program' => $notifyuser->program, 'userid' => $notifyuser->userid])) {
                        $programstatus = $DB->get_record('program_completion', ['userid' => $notifyuser->userid,
                                         'programid' => $notifyuser->program, 'status' => 0]);
                        if ($programstatus) {
                            notify_user_program_status($notifyuser->userid, $notifyuser->program, $traning);
                        }
                    }
                }
            } else {
                $enrolledusers = $DB->get_records('program_user_enrolment', ['program' => $traning->program]);
                foreach ($enrolledusers as $enrolleduser) {
                    $programstatus = $DB->get_record('program_completion', ['userid' => $enrolleduser->userid,
                                     'programid' => $enrolleduser->program, 'status' => 0]);
                    if ($programstatus) {
                        notify_user_program_status($enrolleduser->userid, $enrolleduser->program, $traning);
                    }
                }
            }
            $traning->lastrun = time();
            $DB->update_record('program_notificaion', $traning);
        }
    }
}

/**
 * Status Report of User program
 */
function notify_user_program_status($userid, $programid, $emailsetting) {
    global $DB;
    $programdetails = '';
    $emailcontent = $emailsetting->message;
    $user = $DB->get_record('user', ['id' => $userid]);
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $emailtext = str_replace("[[username]]", s($user->firstname), $emailcontent);
    $sets = $DB->get_records('program_set', ['program' => $programid]);
    $safeprogramname = s($programname->name);
    $tname = '<h2 style="margin-left:30px;">' . $safeprogramname . '</h2>';
    foreach ($sets as $set) {
        $setstatus = programset_completion_status($set->id, $userid);
        $setstatus = $setstatus == 100 ? '<span style="color:green">Completed</span>' :
                     '<span style="color:red">Not Completed</span>';
        $programdetails .= '<div style="margin:0 50px; padding-bottom:15px; border-bottom:1px solid #cdd2d8;">';
        $programdetails .= '<h3 style="margin-bottom:0;">' . s($set->name) . ' - ' . $setstatus . '</h3>';
        $programdetails .= '<p style="font-style: italic; color:#757575; margin:0;">' . s($set->instruction) . '</p>';
        $programdetails .= '</div>';
    }
    $emailtext = str_replace("[[programstatus]]", $tname . $programdetails, $emailtext);
    $fromuser = core\user::get_noreply_user();
    if ($emailsetting->sendas == 0) {
        $fromuser = get_admin();
    }
    $emailsent = email_to_user($user, $fromuser, $safeprogramname . ' Status', 'Text', $emailtext);
    if ($emailsent) {
        $data = new stdClass();
        $data->program = $programid;
        $data->userid = $userid;
        $data->notifystatus = 1;
        $data->notifytime = time();
        $DB->insert_record('program_notificaion_log', $data);
    }
}

/**
 * Function for move
 */
function program_swaprecords($tablename, $sortid, $tableid, $move) {
    global $DB;
    $params = [$sortid];
    if ($move == 'up') {
        $select = 'sortorder < ? ';
        $sort = 'sortorder DESC';
    } else {
        $select = 'sortorder > ? ';
        $sort = 'sortorder ASC';
    }
    fix_program_sortorder($tablename);

    $swaprecord = $DB->get_records_select($tablename, $select, $params, $sort, '*', 0, 1);
    if ($swaprecord) {
        $swaprecord = reset($swaprecord);
        $DB->set_field($tablename, 'sortorder', $swaprecord->sortorder, ['id' => $tableid]);
        $DB->set_field($tablename, 'sortorder', $sortid, ['id' => $swaprecord->id]);
        fix_program_sortorder($tablename);
    }
    redirect(new moodle_url('/local/learningpointsystem/index.php'));
}

/**
 * Function for move
 */
function set_program_swaprecords($tablename, $sortid, $programid, $setid, $move) {
    global $DB;
    fix_program_sortorder($tablename, ['program' => $programid]);
    if ($move === 'down') {
        $select = 'sortorder < ? AND program = ? AND parentsetidentity= 0';
        $sort = 'sortorder DESC';
    } else {
        $select = 'sortorder > ? AND program = ? AND parentsetidentity= 0';
        $sort = 'sortorder ASC';
    }
    $set = $DB->get_record($tablename, ['sortorder' => $sortid, 'program' => $programid, 'id' => $setid]);
    $swaprecord = $DB->get_records_select($tablename, $select, [$sortid, $programid], $sort, '*', 0, 1);
    if ($swaprecord) {
        $swaprecord = reset($swaprecord);
        $DB->set_field($tablename, 'sortorder', $swaprecord->sortorder, ['id' => $set->id]);
        $DB->set_field($tablename, 'sortorder', $sortid, ['id' => $swaprecord->id]);
    }
    return;
}

/**
 * swap courses
 * Function for move
 */
function programset_course_swap($tablename, $sortid, $setid, $move) {
    global $DB;
    fix_program_sortorder($tablename, ['setid' => $setid]);
    if ($move === 'down') {
        $select = 'sortorder < ? AND setid = ?';
        $sort   = 'sortorder DESC';
    } else {
        $select = 'sortorder > ? AND setid = ?';
        $sort   = 'sortorder ASC';
    }
    $courseset = $DB->get_record($tablename, [ 'sortorder' => $sortid, 'setid' => $setid ]);
    $swaprecord = $DB->get_records_select($tablename, $select, [$sortid, $setid], $sort, '*', 0, 1);
    if ($swaprecord) {
        $swaprecord = reset($swaprecord);
        $DB->set_field($tablename, 'sortorder', $swaprecord->sortorder, ['id' => $courseset->id]);
        $DB->set_field($tablename, 'sortorder', $sortid, ['id' => $swaprecord->id]);
    }
}

/**
 * Function for complete activites in the set
 */
function programset_activities_completion($setinfo, $userid) {
    global $DB;
    $courses = $DB->get_records('program_rule_set', ['setid' => $setinfo->id]);
    $totalactivites = 0;
    $userroles = custom_user_roles($userid);
    foreach ($courses as $course) {
        $courseresticted = userrole_restricationset($course);
        if (!empty($courseresticted) && !empty($userroles)) {
            $courseaccess = role_based_courseaccess($courseresticted, $userroles);
            if ($courseaccess) {
                $totalactivites += set_completed_activities($course, $userid, $course->complete_any);
            }
        } else if (empty($courseresticted) && !empty($userroles)) {
            $totalactivites += set_completed_activities($course, $userid, $course->complete_any);
        } else if (empty($userroles) && empty($courseresticted)) {
            $totalactivites += set_completed_activities($course, $userid, $course->complete_any);
        }
    }
    if ($totalactivites >= $setinfo->completeactivities) {
        return 100;
    }
}

/**
 * User need to complete course based on role id
 */
function role_based_courseaccess($roles, $userroles) {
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
function userrole_restricationset($course) {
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
function set_completed_activities($setcoursedata, $userid, $anyactivity = null) {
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
function custom_user_roles($userid) {
    global $DB;
    $fieldid = $DB->get_field('user_info_field', 'id', ['shortname' => 'roles']);
    $params = ['field' => 'roles', 'fieldid' => $fieldid];
    $sql = 'SELECT uid.*  FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " WHERE uif.shortname = :field AND uid.fieldid = :fieldid AND  uid.userid =" . $userid;
    $checkmanager = $DB->get_record_sql($sql, $params);
    if (!empty($checkmanager)) {
        return $checkmanager->data;
    }
    return false;
}

/**
 * Function for  program/set/courseset the order
 */
function fix_program_sortorder($tablename, $params = []) {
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
 * function get program completion status
 */
function program_completion_status($programid, $userid) {
    global $DB;
    $point = $DB->get_record('program_completion', ['userid' => $userid, 'programid' => $programid]);
    if (!empty($point) && $point->status == 1) {
        return 1;
    } else if (empty($point)) {
        $status = program_learninghours_completion($programid, $userid);
        return $status;
    }
    return 0;
}

/**
 * Get
 *
 */
function enrolled_programteam_members($user, $programid, $limitfrom = 0, $limintno = 15) {
    global $DB;
    $fieldinfo = $DB->get_record('user_info_field', ['shortname' => 'yourhead'], 'id, shortname');
    $params = ['field' => $fieldinfo->shortname, 'fieldvalue' => $user->idnumber,
              'fieldid' => $fieldinfo->id, 'program' => $programid];
    $sql = 'SELECT uid.*, uid.data as pfnumber, pue.program FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif LEFT JOIN {program_user_enrolment} pue ON uid.userid = pue.userid "
            . " WHERE shortname = :field AND uid.fieldid =:fieldid AND uid.data = :fieldvalue AND uid.userid !="
            . $user->id . ' AND pue.program = :program';
    $checkmanager = $DB->get_records_sql($sql, $params, $limitfrom, $limintno);
    if (!empty($checkmanager)) {
        return $checkmanager;
    }
}

/**
 * Get sub level team table
 */
function program_teammembers_list($userobje, $program) {
    global $DB;
    $enrolledtemauser = enrolled_programteam_members($userobje, $program, 0, 0);
    if (!$enrolledtemauser) {
        return get_string('notenrolledteam', 'local_learningpointsystem');
    }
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
        $cell->text = '<span class="teamlevel tlevel-0">' . $userinfo->fullname . '</span>';
        $cell->style = 'width: 28%';
        $sets = $DB->get_records('program_set', ['program' => $team->program, 'parentsetidentity' => 0]);
        $totalsets = count($sets);
        if (user_have_team($userinfo)) {
            $cell->text = '<span class="teamlevel tlevel-0"><i class="fa fa-sitemap" aria-hidden="true"></i>' .
                           $userinfo->fullname . '</span>';
            $cell->attributes = ['userid' => $team->userid, 'program' => $team->program,
                                'idnumber' => $userinfo->idnumber, 'class' => 'haschild'];
            $cell1 = new html_table_cell();
            $cell1->id = 'user_' . $team->userid . '_' . $program;
            $cell1->attributes = ['class' => 'child-ajax'];
            $cell1->colspan = $totalsets + 5;
            $data1[] = $cell1;
        }
        $data[] = $cell;
        $cell = new html_table_cell();
        $cell->text = $userinfo->idnumber;
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $status = program_completion_status($team->program, $team->userid);
        $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' : '<i class="fa fa-times" aria-hidden="true"></i>';
        $cell = new html_table_cell();
        $cell->text = $status;
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $setwidth = 48 / $totalsets;
        $totalcompletedhours = 0;
        foreach ($sets as $set) {
            $userminutes = set_usercompleted_hours($set, $team->userid);
            $totalcompletedhours += $userminutes;
            $cell = new html_table_cell();
            $cell->text = display_hours_minutes($userminutes);
            $cell->style = "width: $setwidth%";
            $data[] = $cell;
        }
        $url = new moodle_url('/local/learningpointsystem/teamuser.php',
               ['userid' => $team->userid, 'program' => $team->program]);
        $programhours = display_hours_minutes($totalcompletedhours);
        $cell = new html_table_cell();
        $cell->style = 'width: 6%';
        $cell->text = $programhours;
        $data[] = $cell;
        $cell = new html_table_cell();
        $cell->text = '';
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $row->cells = $data;
        $table->data[] = $row;
        if (user_have_team($userinfo)) {
            $row1->cells = $data1;
            $table->data[] = $row1;
        }
    }
    echo html_writer::table($table);
}

/**
 * Set point calculation upgraded function
 */
function program_user_set_point($setid, $uid, $programid) {
    global $DB;
    $maxpoint = 0;
    $completionpoint = 0;
    $usercompletionpercentage = '';
    $setstatus = $DB->get_record('program_set_completion', ['setid' => $setid, 'userid' => $uid, 'program' => $programid]);
    if (!empty($setstatus)) {
        $usercompletionpercentage = $setstatus->status == 1 ? 100 : $usercompletionpercentage;
    }
    $definepoint = $DB->get_records('program_set_point', ['setid' => $setid]);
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
    $poin = number_format($completionpoint, 1) . ' / ' . number_format($maxpoint, 1);
    return $poin;
}

/**
 * Team report Download Report
 */
function userteam_allprogram_report() {
    global $DB;
    $requests = $DB->get_records('program_teamuser_report', ['status' => 0]);
    if ($requests) {
        foreach ($requests as $request) {
            user_team_program_report_export($request->programid, $request->userid);
        }
    }
}

/**
 * Create team download report
 */
function user_team_program_report_export($programid, $uid, $download) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    $table = get_userteam_report_table($programid, $uid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '_team_' . date("l jS \of F Y h:i A", time()) . '.xlsx';
    $tempdir = make_temp_directory('program/teamreport');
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
        'component' => 'local_learningpointsystem', // Mod_[your-mod-name].
        'filearea' => 'team_report', // Arbitrary string.
        'itemid' => $programid, // Use a unique id in the context of the filearea and you should be safe.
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
    $sql = 'UPDATE {program_teamuser_report} SET status=1 , timemodified=' . time() .
           ' WHERE programid=:program AND userid=:userid';
    $params = ['program' => $programid, 'userid' => $uid, 'downloadtype' => $download];
    $DB->execute($sql, $params);
    unlink($tempfile);
}

/**
 * Create team download is_report.
 */
function user_team_program_isreport_export($programid, $uid, $download) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    $table = get_userteam_isreport_table($programid, $uid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '_IS_report_' . date("l jS \of F Y h:i A", time()) . '.xlsx';
    $tempdir = make_temp_directory('program/teamisreport');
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
        'component' => 'local_learningpointsystem', // Mod_[your-mod-name].
        'filearea' => 'team_is_report', // Arbitrary string.
        'itemid' => $programid, // Use a unique id in the context of the filearea and you should be safe.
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
    $sql = 'UPDATE {program_teamuser_is_report} SET status=1 , timemodified=' . time() .
           ' WHERE programid=:program AND userid=:userid';
    $params = ['program' => $programid, 'userid' => $uid, 'downloadtype' => $download];
    $DB->execute($sql, $params);
    unlink($tempfile);
}

/**
 * User team point table
 */
function get_program_userteam_table($programid, $uid) {
    global $DB;
    $getuserschild = $DB->get_record('usershierarchy_records', ['userid' => $uid]);
    $rows = [];
    $usersinfo = $DB->get_records_sql("SELECT * FROM {user} ic  WHERE id IN ($getuserschild->childuserids)");
    foreach ($usersinfo as $userinfo) {
        if (user_have_program($userinfo->id, $programid)) {
            $row = get_user_program_status($userinfo->id, $programid);
            $rows[] = $row;
        }
    }
    return $rows;
}

/**
 * Function get max learning hours
 */
function get_max_learninghours($set) {
    global $DB;
    $maxlearninghours = 0;
    $maxlearninghours = $DB->get_field('set_learninghourspoint', 'learninghours',
                        ['setid' => $set->id, 'programid' => $set->program]);
    return $maxlearninghours;
}

/**
 * Get user course completed hours
 */
function get_coursehours($programid, $setdata, $userid) {
    global $DB, $CFG;
    require_once("{$CFG->libdir}/completionlib.php");
    $rulestatus = new stdClass();
    $rulestatus->status = 0;
    $rulestatus->hours = 0;
    if ($learninghoursconfig = get_learninghours($programid)) {
        $params = [];
        $params['learninghoursid'] = $learninghoursconfig->id;
        $params['courseid'] = $setdata->course;
        $courselearninghours = $DB->get_record('learning_hours_activities', $params);
        if ($courselearninghours) {
            $activiites = json_decode($courselearninghours->activities_hours);

            // Course activity completion.
            $course = get_course($setdata->course);
            $completion = new \completion_info($course);

            // First, let's make sure completion is enabled.
            if (!$completion->is_enabled()) {
                return $rulestatus;
            }
            $activites = explode(',', $setdata->complete_activities);
            $anyactivity = $setdata->complete_any;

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
                    return $rulestatus;
                }
                $completecount = 0;
                // Get the number of modules that have been completed.
                foreach ($modules as $module) {
                    $data = $completion->get_data($module, false, $userid);
                    $completed = ($data->completionstate == COMPLETION_INCOMPLETE) ? 0 : 1;
                    if ($completed) {
                        $activityhour = isset($activiites->{$module->id}) ? $activiites->{$module->id}->hours : 0;
                        $rulestatus->hours += $completed ? (int) $activityhour : 0;
                        $completecount++;
                    }
                }
                if ($completecount >= $count) {
                    $rulestatus->status = 1;
                }
            } else if ($anyactivity != 0) {
                $count = count($modules);
                if (!$count) {
                    return null;
                }
                $completecount = 0;
                // Get the number of modules that have been completed.
                foreach ($modules as $module) {
                    $data = $completion->get_data($module, false, $userid);
                    $completed = $data->completionstate == COMPLETION_INCOMPLETE ? 0 : 1;
                    if ($completed) {
                        $activityhour = isset($activiites->{$module->id}) ? $activiites->{$module->id}->hours : 0;
                        $rulestatus->hours += $completed ? (int) $activityhour : 0;
                        $completecount++;
                    }
                }

                if ($completecount >= $setdata->complete_any) {
                    $rulestatus->status = 1;
                }
            }
        }
    }

    return $rulestatus;
}

/**
 * Convert into minute into hours format
 */
function convert_minute_into_hours($number) {
    $time = '';
    if ($number > 0) {
        $hours = floor($number / 60);
        $minutes = fmod($number, 60);
        if ($hours > 0) {
            $time .= $hours . ' hrs ';
        }
        if ($minutes > 0) {
            $time .= $minutes . ' min';
        }
        return $time;
    }
    return 0;
}

/**
 * get learning hours
 */
function get_learninghours($programid) {
    global $DB;
    $learningconfig = '';
    $dbman = $DB->get_manager();
    $table = 'learning_hours';
    if ($dbman->table_exists($table)) {
        $learninghoursconfigs = $DB->get_records('learning_hours', ['visible' => 1]);
        foreach ($learninghoursconfigs as $learninghours) {
            // $programs = json_decode($learninghours->programid, true);
            $programs = $learninghours->programid
            ? json_decode($learninghours->programid, true)
            : [];
            if (in_array($programid, $programs)) {
                return $learninghours;
            }
        }
    }
}

/**
 * Get user set hours
 */
function set_usercompleted_hours($set, $userid) {
    global $DB;
    $completedhours = 0;
    $setclass = new program_set(null, $set->program);
    $rules = $setclass->get_rules($set->id);
    foreach ($rules as $rule) {
        $coursecontext = context_course::instance($rule->course);
        if (is_enrolled($coursecontext, $userid)) {
            $coursehours = get_coursehours($set->program, $rule, $userid);
            $completedhours += $coursehours->hours;
        }
    }
    $subsets = $setclass->get_program_subsets($set->set_identity);
    if (!empty($subsets)) {
        foreach ($subsets as $subset) {
            $subsetrules = $setclass->get_rules($subset->id);
            if (!empty($subsetrules)) {
                foreach ($subsetrules as $subsetrule) {
                    $coursecontext = context_course::instance($subsetrule->course);
                    if (is_enrolled($coursecontext, $userid)) {
                        $coursehours = get_coursehours($subset->program, $subsetrule, $userid);
                        $completedhours += $coursehours->hours;
                    }
                }
            }
        }
    }

    return $completedhours;
}

/**
 * Get set points
 */
function get_set_points($set, $userlearinghours) {
    global $DB;
    $point = new stdClass();
    $point->maxpoint = 0;
    $point->earnedpoint = 0;
    $params = [];
    $param['setid'] = $set->id;
    $param['programid'] = $set->program;
    $setpoint = $DB->get_record('set_learninghourspoint', $param);
    if ($setpoint) {
        $point->maxpoint = $setpoint->learningpoint;
        if ($userlearinghours >= $setpoint->learninghours) {
            $point->earnedpoint = $setpoint->learningpoint;
        } else if (($userlearinghours < $setpoint->learninghours) && !empty($setpoint->perhours)) {
            if ($setpoint->perhours > 0) {
                $calculatepoints = (int) ($userlearinghours / $setpoint->perhours) * $setpoint->point;
            } else {
                $calculatepoints = 0; // or handle error differently
            }

            $point->earnedpoint = $calculatepoints + $setpoint->incompletionpoint;
        } else {
            $point->earnedpoint = $setpoint->incompletionpoint;
        }
    }
    return $point;
}

/**
 * Function
 */
function is_learningpointenable($programid) {
    global $DB;
    $pointenable = false;
    $params = [];
    $params['programid'] = $programid;
    $params['hourspointenable'] = 1;
    if ($records = $DB->get_records('set_learninghourspoint', $params)) {
        return true;
    }
    return false;
}
/**
 * Function
 */
function is_courseisreport_enable($programid) {
    global $DB;
    $pointenable = false;
    $params = [];
    $params['programid'] = $programid;
    $params['active'] = 1;
    if ($records = $DB->get_records('program_setisreportconfig', $params)) {
        return true;
    }
    return false;
}


/**
 * Get training program Completed point
 */
function get_program_points($programid, $userid) {
    $points = new stdClass();
    $points->maxpoint = 0;
    $points->earnedpoint = 0;
    $setclass = new program_set(null, $programid);
    $sets = $setclass->get_program_sets();
    if (!empty($sets)) {
        foreach ($sets as $set) {
            $userminutes = set_usercompleted_hours($set, $userid);
            $userhours = hours_formating($userminutes);
            $userpointpoints = get_set_points($set, $userhours);
            $points->maxpoint += $userpointpoints->maxpoint;
            $points->earnedpoint += $userpointpoints->earnedpoint;
        }
    }
    return $points;
}

/**
 * get awarded badges
 */
function program_awarded_badges($programid, $userid) {
    global $DB;
    $program = new stdClass();
    $program->earnbadges = 0;
    $program->totalset = 0;
    $setclass = new program_set(null, $programid);
    $sets = $setclass->get_program_sets();
    if (!empty($sets)) {
        $program->totalset = count($sets);
        foreach ($sets as $set) {
            $params = [];
            $params['programid'] = $programid;
            $params['setid'] = $set->id;
            if ($badge = $DB->get_record('program_badges', $params)) {
                $userminutes = set_usercompleted_hours($set, $userid);
                $userhours = hours_formating($userminutes);
                $userpointpoints = get_set_points($set, $userhours);
                if ($userpointpoints->earnedpoint >= $userpointpoints->maxpoint) {
                    $program->earnbadges++;
                }
            }
        }
    }
    return $program;
}

/**
 * Function Get learninghours of completion
 */
function program_learninghours($programid, $userid) {
    global $DB;
    $setclass = new program_set(null, $programid);
    $sets = $setclass->get_program_sets();
    $learninghours = new stdClass();
    $learninghours->totalsethours = 0;
    $learninghours->completedhours = 0;
    if (!empty($sets)) {
        foreach ($sets as $set) {
            $userminutes = set_usercompleted_hours($set, $userid);
            $params = [];
            $params['setid'] = $set->id;
            $params['programid'] = $set->program;
            $sethours = $DB->get_record('set_learninghourspoint', $params);
            if ($sethours && isset($sethours->learninghours)) {
                $learninghours->totalsethours += $sethours->learninghours;
            }
            $learninghours->completedhours += $userminutes;
        }
    }
    return $learninghours;
}

/**
 * function get activity hours
 */
function get_activity_hours($programid, $courseid, $activityid) {
    global $DB;
    $learninghours = get_learninghours($programid);
    if ($learninghours) {
        $params = [];
        $params['learninghoursid'] = $learninghours->id;
        $params['courseid'] = $courseid;
        $courselearninghours = $DB->get_record('learning_hours_activities', $params);
        if ($courselearninghours) {
            $activiites = json_decode($courselearninghours->activities_hours);
            $hoursactivity = isset($activiites->{$activityid}) ? $activiites->{$activityid}->hours : 0;
            return $hoursactivity;
        }
    }
    return 0;
}

/**
 * get formated learning hours of a set
 */
function get_formatted_learninghours($set, $userhours) {
    global $DB;
    $learninghours = new stdClass();
    $learninghours->completedhours = 0;
    $learninghours->totalhours = 0;
    $params = [];
    $params['setid'] = $set->id;
    $params['programid'] = $set->program;
    $sethours = $DB->get_record('set_learninghourspoint', $params);
    if ($sethours) {
        $learninghours->totalhours = $sethours->learninghours;
        if ($sethours) {
            $learninghours->completedhours = ($userhours >= $sethours->learninghours) ? $sethours->learninghours : $userhours;
        }
    }
    return $learninghours;
}

/**
 * Serve the manual enrol users form as a fragment.
 *
 * @param array $args List of named arguments for the fragment loader.
 * @return string
 */
function local_learningpointsystem_output_fragment_enrol_users_form($args) {
    $args = (object) $args;
    $o = '';
    $mform = new \local_learningpointsystem\forms\enrol_user_form(null, $args);

    ob_start();
    $mform->display();
    $o .= ob_get_contents();
    ob_end_clean();

    return $o;
}

/**
 * get role Enrolement restriction
 */
function rolebased_course_access($programid, $courseid, $userid) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/user/profile/lib.php');
    $profilefields = profile_user_record($userid);
    $rolename = $profilefields->Roles; // Custom user profile field.
    $dbman = $DB->get_manager();
    $table = 'program_roles';
    if ($dbman->table_exists($table)) {
        $roles = explode(',', $rolename);
        $params = [];
        $params['programid'] = $programid;
        $params['courseid'] = $courseid;
        $params['active'] = 1;
        $rolesconfig = $DB->get_record('program_setroleconfig', $params);
        if (!$rolesconfig && empty($roles)) {
            return true;
        } else if (!$rolesconfig && $roles) {
            return true;
        } else if ($rolesconfig && empty($roles)) {
            return false;
        }
        if (!empty($rolesconfig) && !empty($roles)) {
            foreach ($roles as $role) {
                $role = trim($role);
                $getroleid = $DB->get_field('program_roles', 'id', ['shortname' => $role]);
                if ($rolesconfig) {
                    $courseroles = explode(',', $rolesconfig->roles);
                    if (!empty($courseroles) && in_array($getroleid, $courseroles)) {
                        return true;
                    }
                }
            }
        }
    }
    return false;
}

/**
 * validate user
 */
function validate_user_upload_columns(csv_import_reader $cir, $stdfields, $profilefields, moodle_url $returnurl) {
    $columns = $cir->get_columns();

    if (empty($columns)) {
        $cir->close();
        $cir->cleanup();
        throw new \moodle_exception('cannotreadtmpfile', 'error', $returnurl);
    }
    if (count($columns) < 2) {
        $cir->close();
        $cir->cleanup();
        throw new \moodle_exception('csvfewcolumns', 'error', $returnurl);
    }

    $processed = [];
    foreach ($columns as $key => $unused) {
        $field = $columns[$key];
        $lcfield = core_text::strtolower($field);
        if (in_array($field, $stdfields) || in_array($lcfield, $stdfields)) {
            // Standard fields are only lowercase.
            $newfield = $lcfield;
        } else if (in_array($field, $profilefields)) {
            // Exact profile field name match - these are case sensitive.
            $newfield = $field;
        } else if (in_array($lcfield, $profilefields)) {
            // Hack: somebody wrote uppercase in csv file, but the system knows only lowercase profile field.
            $newfield = $lcfield;
        } else if (preg_match('/^(sysrole|cohort|course|group|type|role|enrolperiod|enrolstatus |examrollnumber|coursea|rank|)\d+$/'
            , $lcfield)) {
            // Special fields for enrolments.
            $newfield = $lcfield;
        } else {
            $cir->close();
            $cir->cleanup();
            throw new \moodle_exception('invalidfieldname', 'error', $returnurl, $field);
        }
        if (in_array($newfield, $processed)) {
            $cir->close();
            $cir->cleanup();
            throw new \moodle_exception('duplicatefieldname', 'error', $returnurl, $newfield);
        }
        $processed[$key] = $newfield;
    }

    return $processed;
}

/**
 *  Have team for download.
 */
function user_have_team($user) {
    global $DB;
    if (!is_object($user)) {
        $user = $DB->get_record('user', ['id' => $user], 'id, idnumber');
    }
    $fieldinfo = $DB->get_record('user_info_field', ['shortname' => 'yourhead'], 'id, shortname');
    if (!$fieldinfo) {
        return false;
    }
    $params = ['fieldvalue' => $user->idnumber, 'fieldid' => $fieldinfo->id];
    $sql = 'SELECT uid.* FROM {user_info_data} uid '
            . " WHERE  uid.fieldid =:fieldid AND uid.data = :fieldvalue AND uid.userid !=" . $user->id;
    $checkmanager = $DB->record_exists_sql($sql, $params);
    if (!empty($checkmanager)) {
        return true;
    }
    return false;
}


/**
 * have team for download
 */
function user_have_team_object($user) {
    global $DB;
    if (!is_object($user)) {
        $user = $DB->get_record('user', ['id' => $user->id], 'id, idnumber');
    }
    $fieldinfo = $DB->get_record('user_info_field', ['shortname' => 'yourhead'], 'id, shortname');
    $params = ['fieldvalue' => $user->idnumber, 'fieldid' => $fieldinfo->id];
    $sql = 'SELECT uid.* FROM {user_info_data} uid '
            . " WHERE  uid.fieldid =:fieldid AND uid.data = :fieldvalue AND uid.userid !=" . $user->id;
    $checkmanager = $DB->record_exists_sql($sql, $params);
    if (!empty($checkmanager)) {
        return true;
    }
    return false;
}
/**
 * Get sub level team table
 */
function program_teammembers_points($userobje, $program) {
    global $DB;
    $enrolledtemauser = enrolled_programteam_members($userobje, $program, 0, 0);
    if (!$enrolledtemauser) {
        return get_string('notenrolledteam', 'local_learningpointsystem');
    }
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
        $cell->text = '<span class="teamlevel tlevel-0">' . $userinfo->fullname . '</span>';
        $cell->style = 'width: 28%';
        $sets = $DB->get_records('program_set', ['program' => $team->program, 'parentsetidentity' => 0]);
        $totalsets = count($sets) * 2;
        if (user_have_team($userinfo)) {
            $cell->text = '<span class="teamlevel tlevel-0"><i class="fa fa-sitemap" aria-hidden="true"></i>' .
                          $userinfo->fullname . '</span>';
            $cell->attributes = ['userid' => $team->userid, 'program' => $team->program,
                                'idnumber' => $userinfo->idnumber, 'class' => 'haschild'];
            $cell1 = new html_table_cell();
            $cell1->id = 'user_' . $team->userid . '_' . $program;
            $cell1->attributes = ['class' => 'child-ajax'];
            $cell1->colspan = $totalsets + 5;
            $data1[] = $cell1;
        }
        $data[] = $cell;
        $cell = new html_table_cell();
        $cell->text = $userinfo->idnumber;
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $status = program_completion_status($team->program, $team->userid);
        $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' : '<i class="fa fa-times" aria-hidden="true"></i>';
        $cell = new html_table_cell();
        $cell->text = $status;
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $setwidth = 48 / $totalsets;
        $totalcompleted = 0;
        foreach ($sets as $set) {
            $userset = $DB->get_record('program_set_completion', ['setid' => $set->id, 'userid' => $team->userid]);
            if (empty($userset)) {
                $userscore = get_set_score($set, $team->userid);
            } else if (empty($userset->score)) {
                $userscore = get_set_score($set, $team->userid);
            } else {
                $userscore = json_decode($userset->score);
            }
            $totalcompleted += $userscore->hours;
            $cell = new html_table_cell();
            $completedhours = display_hours_minutes($userscore->hours);
            $cell->text = $completedhours;
            $width = $setwidth;
            $cell->style = "width: $width%";
            $data[] = $cell;
            // User point display.
            $cell = new html_table_cell();
            $cell->text = $userscore->point->earnedpoint;
            $cell->style = "width: $width%";
            $data[] = $cell;
        }
        $url = new moodle_url('/local/learningpointsystem/teamuser.php',
               ['program' => $team->program, 'userid' => $team->userid]);
        $programhours = display_hours_minutes($totalcompleted);
        $cell = new html_table_cell();
        $cell->style = 'width: 6%';
        $cell->text = $programhours;
        $data[] = $cell;
        $cell = new html_table_cell();
        $cell->text = '';
        $cell->style = 'width: 6%';
        $data[] = $cell;
        $row->cells = $data;
        $table->data[] = $row;
        if (user_have_team($userinfo)) {
            $row1->cells = $data1;
            $table->data[] = $row1;
        }
    }
    echo html_writer::table($table);
}

/**
 * Convert into minute into hours format
 */
function display_minute_into_hours($number) {
    $time = new stdClass();
    if ($number > 0) {
        $hours = floor($number / 60);
        $minutes = $number % 60;
        if ($hours > 0) {
            $time->hours = $hours;
        }
        if ($minutes > 0) {
            $time->minute = $minutes;
        }
        return $time;
    }
    return 0;
}

/**
 * Create team download report
 */
function team_allprogram_report_export($programid, $uid) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    $table = get_userteam_report_table($programid, $uid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '_team' . '.xlsx';
    $tempdir = make_temp_directory('program/allteamreport');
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
    return ['filepath' => $tempfile, 'filename' => $filename];
}

/**
 * Create download team_allprogram_is report_export
 */
function team_allprogram_is_report_export($programid, $uid) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    if (is_courseisreport_enable($programid)) {
        $table = get_userteam_isreport_table($programid, $uid);
        $matrix = [];
        $programname = $DB->get_record('program', ['id' => $programid], 'name');
        $filename = $programname->name . '_IS_report' . '.xlsx';
        $tempdir = make_temp_directory('program/allteamisreport');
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
        return ['filepath' => $tempfile, 'filename' => $filename];
    }
}

/**
 * Create team download report
 */
function allprogram_report_export($programid, $uid) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    $table = get_program_table($programid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '.xlsx';
    $tempdir = make_temp_directory('program/allprogramreport');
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
    return ['filepath' => $tempfile, 'filename' => $filename];
}

/**
 * Create team download isreport export
 */
function allprogram_isreport_export($programid, $uid) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    if (is_courseisreport_enable($programid)) {
        $table = get_program_isreport_table($programid, $uid);
        $matrix = [];
        $programname = $DB->get_record('program', ['id' => $programid], 'name');
        $filename = $programname->name .'_IS_report'.'.xlsx';
        $tempdir = make_temp_directory('program/allprogramisreport');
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
        return ['filepath' => $tempfile, 'filename' => $filename];
    }
}

/**
 * Get set points if score field null
 */
function get_set_score($set, $userid) {
    $userscore = new stdClass();
    $userminutes = set_usercompleted_hours($set, $userid);
    $userhours = hours_formating($userminutes);
    $userscore->hours = $userminutes;
    $point = get_set_points($set, $userhours);
    $userscore->point = $point;
    return $userscore;
}

/**
 * show popup notification plugin data
 */
function popup_notification_plugin() {
    global $DB, $USER;
    $dbman = $DB->get_manager();
    $context = context_system::instance();
    // Create view record and update also in dashboard_log table.
    $table = new xmldb_table('dashboard_log');
    if ($dbman->table_exists($table)) {
        $logintime = $DB->get_record_sql("SELECT timecreated FROM {logstore_standard_log}
                     WHERE action = 'loggedin' AND userid = $USER->id ORDER BY id DESC LIMIT 1 ", null);
        $userrecord = $DB->get_record('dashboard_log', ['component' => 'local_learningpointsystem',
                      'action' => 'viewed', 'target' => 'dashboard', 'userid' => $USER->id]);
        if ($userrecord) {
            $userviewedtime = $userrecord->timecreated;
            $update = new stdClass();
            $update->id = $userrecord->id;
            $update->timecreated = time();
            $DB->update_record('dashboard_log', $update);
        } else {
            $userviewedtime = 0;
            $data = new stdClass();
            $data->eventname = 'local_learningpointsystem\event\dashboard_viewed';
            $data->component = 'local_learningpointsystem';
            $data->action = 'viewed';
            $data->target = 'dashboard';
            $data->userid = $USER->id;
            $data->timecreated = time();
            $DB->insert_record('dashboard_log', $data);
        }
    }

    // Display popup when user only one time when user login.
    $table = new xmldb_table('popup_config');
    if ($dbman->table_exists($table)) {

        $popup = $DB->get_record('popup_config', ['visible' => 1]);
        if ($popup && isloggedin() && !isguestuser()) {

            $modal = '';
            $modal .= html_writer::start_tag('div', ['id' => "popupnotify", 'class' => "modal", 'role' => "dialog"]);
            $modal .= html_writer::start_tag('div', ['class' => "modal-dialog"]);
            $modal .= html_writer::start_tag('div', ['class' => "modal-content"]);
            $modal .= html_writer::start_tag('div', ['class' => "modal-header"]);
            $modal .= html_writer::start_tag('h5', ['class' => "modal-title"]);
            $modal .= 'Notification';
            $modal .= html_writer::end_tag('h5');
            $modal .= html_writer::start_tag('button', ['type' => "button",
                      'class' => "close dismiss", 'data-dismiss' => "modal"]);
            $modal .= '<span aria-hidden="true">&times;</span>';
            $modal .= html_writer::end_tag('button');
            $modal .= html_writer::end_tag('div');
            $modal .= html_writer::start_tag('div', ['class' => "modal-body"]);
            $modal .= html_writer::start_tag('div', ['class' => "notice-popup-content"]);
            $messagetext = file_rewrite_pluginfile_urls($popup->description, 'pluginfile.php',
                           $context->id, 'local_popup', 'description', $popup->id);
            $modal .= html_writer::tag('div', $messagetext, ['class' => 'popup-description']);
            if ($popup->course) {
                $courseids = explode(',', $popup->course);
                $modal .= html_writer::start_tag('ul', ['class' => "mt-3"]);
                foreach ($courseids as $courseid) {
                    $coursename = $DB->get_field('course', 'fullname', ['id' => $courseid]);
                    $courseurl = new moodle_url('/course/view.php', ['id' => $courseid]);
                    $modal .= '<li>' . html_writer::link($courseurl, $coursename, ['target' => '_blank']) . '</li>';
                }
                $modal .= html_writer::end_tag('ul');
            }
            $modal .= html_writer::end_tag('div');
            $modal .= html_writer::end_tag('div');
            $modal .= html_writer::end_tag('div');
            $modal .= html_writer::end_tag('div');
            $modal .= html_writer::end_tag('div');

            if (!empty($logintime->timecreated) && !empty($logintime->timecreated > $userviewedtime)) {
                if (($popup->startdate < time()) && ($popup->enddate + 86400 > time())) {
                    return $modal;
                }
            }
        }
    }
}

/**
 * Display hours into minutes
 */
function display_hours_minutes($userminutes) {
    $hours = 0;
    $displayminutes = 0;
    if ($userminutes > 0) {
        $hours = floor($userminutes / 60);
        $minutes = (($userminutes % 60) / 60) * 100;
        if ($hours > 0) {
            $hours = $hours;
        }
        if ($minutes > 0) {
            $displayminutes = floor($minutes);
        }
        return $hours . '.' . $displayminutes;
    }
    return 0;
}

/**
 * program completion status
 */
function program_learninghours_completion($programid, $userid) {
    global $DB;
    $setclass = new program_set(null, $programid);
    $sets = $setclass->get_program_sets();
    $learninghours = new stdClass();
    $learninghours->totalsethours = 0;
    $learninghours->completedhours = 0;
    $status = 0;
    if (!empty($sets)) {
        foreach ($sets as $set) {
            $userminutes = set_usercompleted_hours($set, $userid);
            $params = [];
            $params['setid'] = $set->id;
            $params['programid'] = $set->program;
            $sethours = $DB->get_record('set_learninghourspoint', $params);
            if ($sethours && isset($sethours->learninghours)) {
                $learninghours->totalsethours += $sethours->learninghours;
                $userhours = hours_formating($userminutes);
                if ($userhours >= $sethours->learninghours) {
                    $learninghours->completedhours += $sethours->learninghours;
                }
            }
        }
    }
    if ($learninghours->completedhours >= $learninghours->totalsethours) {
        $status = 1;
    }
    return $status;
}

/**
 * Function Hours Minutest formating
 */
function display_formatting_hours($hoursminutes) {
    $duration = [];
    if (!empty($hoursminutes)) {
        $duration = explode('.', $hoursminutes);
    }
    if (isset($duration[1]) && $duration[1] > 0) {
        return $hoursminutes;
    }
    if (isset($duration[0])) {
        return $duration[0];
    }
    return '';
}

/**
 * Function Hours Minutest formating
 */
function display_formating_points($points) {
    $data = new stdClass();
    $data->earnedpoint = '';
    $data->maxpoint = '';
    $earnedpoints = explode('.', $points->earnedpoint);
    $data->earnedpoint = isset($earnedpoints[1]) && $earnedpoints[1] > 0 ? $points->earnedpoint : $earnedpoints[0];
    $maxpoint = explode('.', $points->maxpoint);
    $data->maxpoint = isset($maxpoint[1]) && $maxpoint[1] > 0 ? $points->maxpoint : $maxpoint[0];
    return $data;
}

/**
 * Change hours formating display
 */
function hours_formating($minutes) {
    $hours = 0;
    if ($minutes < 60) {
        $hours = ($minutes > 0) ? ('0.' . (int) ($minutes * (100 / 60))) : '00';
    } else {
        $userminutes = ($minutes > 0) ? number_format(($minutes / 60), 2) : 0;
        $userhours = explode('.', $userminutes);
        if (isset($userhours[0])) {
            $hours = $userhours[0];
        }
        if (isset($userhours[1])) {
            $hours += '.' . ($userhours[1]);
        }
    }
    return $hours;
}
/**
 * user program
 */
function user_have_program($userid, $programid) {
    global $DB;
    if (!is_object($userid)) {
        $userid = $DB->get_record('program_user_enrolment', ['userid' => $userid, 'program' => $programid], 'userid, program');
        if (!empty($userid)) {
            return true;
        }
        return false;
    }
}
/**
 * user head sync
 */
function useroldhead_sync() {
    global $DB, $CFG;

    if ($usersdata = $DB->get_records('users_updatedhead_records')) {
        foreach ($usersdata as $userdata) {
            $fieldid = $DB->get_field('user_info_field', 'id', ['shortname' => 'yourhead']);
            $params = ['field' => 'roles', 'fieldid' => $fieldid];
            $sql = 'SELECT uid.* ,data FROM {user_info_data} uid '
                    . " INNER JOIN {user_info_field} uif "
                    . " WHERE uif.shortname = :field AND uid.fieldid = :fieldid AND  uid.userid =" . $userdata->id;
            $checkmanager = $DB->get_record_sql($sql, $params);
            if (!empty($checkmanager->data)) {
                $oldheaduser = $DB->get_record('user', ['idnumber' => $checkmanager->data], 'id, idnumber');
                if (!empty($oldheaduser->id) && ! empty($oldheaduser->idnumber)) {
                    $getrecords = new stdClass();
                    $getrecords->id = $userdata->id;
                    $getrecords->userid = $userdata->userid;
                    $getrecords->userhead = $oldheaduser->id;
                    $getrecords->userheadidnumber = $oldheaduser->idnumber;
                    $getrecords->updated = 1;
                    $getrecords->timemodified = time();
                    $DB->update_record('users_updatedhead_records', $getrecords);
                    echo $getrecords->userid . PHP_EOL;
                }
            }
        }
    } else {
        $usersdata = $DB->get_records('user', ['deleted' => '0', 'suspended' => '0'], 'id, idnumber');
        foreach ($usersdata as $userdata) {
            $fieldid = $DB->get_field('user_info_field', 'id', ['shortname' => 'yourhead']);
            $params = ['field' => 'roles', 'fieldid' => $fieldid];
            $sql = 'SELECT uid.* ,data FROM {user_info_data} uid '
                    . " INNER JOIN {user_info_field} uif "
                    . " WHERE uif.shortname = :field AND uid.fieldid = :fieldid AND  uid.userid =" . $userdata->id;
            $checkmanager = $DB->get_record_sql($sql, $params);
            if (!empty($checkmanager->data)) {
                $oldheaduser = $DB->get_record('user', ['idnumber' => $checkmanager->data], 'id, idnumber');
                if (!empty($oldheaduser->id) && ! empty($oldheaduser->idnumber)) {
                    $getrecords = new stdClass();
                    $getrecords->userid = $userdata->id;
                    $getrecords->userhead = $oldheaduser->id;
                    $getrecords->userheadidnumber = $oldheaduser->idnumber;
                    $getrecords->updated = 1;
                    $getrecords->timemodified = time();
                    $getrecords->timecreated = time();
                    echo $getrecords->userid . PHP_EOL;
                    $DB->insert_record('users_updatedhead_records', $getrecords);
                }
            }
        }
    }
}
/**
 * is team
 */
function is_teams($useridnumber, $userid) {
    global $DB, $USER;
    $params = ['field' => 'yourhead', 'fieldvalue' => $useridnumber];
    $sql = 'SELECT uid.* FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=" . $userid;
    $checkmanager = $DB->get_records_sql($sql, $params);
    if (!empty($checkmanager)) {
        return true;
    }
    return false;
}
/**
 * Verify user have team
 * users hierarchy members
 */
function team_member($useridnumber, $userid) {
    global $DB, $USER;
    $params = ['field' => 'yourhead', 'fieldvalue' => $useridnumber];
    $sql = 'SELECT uid.* ,uig.idnumber FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif  ON uif.id = uid.fieldid"
            . " INNER JOIN {user} uig  ON uig.id = uid.userid"
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=" . $userid;
    $checkmanager = $DB->get_records_sql($sql, $params);
    if (!empty($checkmanager)) {
        return $checkmanager;
    }
    return false;
}

$pusharray = [];
/**
 * all user team
 */
function all_userteam($useridnumber, $userid) {
    global $pusharray;
    $returndata = [];
    $userobj = new \stdClass();
    $userobj->id = $userid;
    $userobj->idnumber = $useridnumber;
    if (user_have_team_object($userobj)) {
        $teammembers = team_member($useridnumber, $userid);
        foreach ($teammembers as $teammember) {
            $returndata[] = $teammember->userid;
            $teammember->id = $teammember->userid;
            if (user_have_team_object($teammember)) {
                $useridnumber = $teammember->idnumber;
                if (in_array($teammember->userid, $pusharray)) {
                    continue;
                } else {
                    $pusharray[] = $userid;
                }
                if (!empty($useridnumber) && ! empty($userid)) {
                    $loop = all_userteam($useridnumber, $userid, $returndata);
                    foreach ($loop as $lop) {
                        $returndata[] = $lop;
                    }
                }
            }
        }
    }
    if (!empty($returndata)) {
        return $returndata;
    }
}
/**
 * user top to bottom and bottom to top hierarchy
 * check array exist.
 */
function checkarray_exist($arrays, $recordsdata) {
    $item = null;
    foreach ($arrays as $struct) {
        if ($recordsdata == $struct) {
            $item = '';
            break;
        } else {
            $item = $recordsdata;
        }
    }
    if (empty($arrays)) {
        $item = $recordsdata;
    }
    return $item;
}

/**
 * user top to bottom and bottom to top hierarchy
 */
function userhead_sync() {
    global $DB, $CFG, $pusharray;
    $sql = "SELECT * FROM {users_updatedhead_records}  WHERE updated = 0 GROUP BY userheadidnumber
            ORDER BY userheadidnumber DESC";
    $userrecords = $DB->get_records_sql($sql);
    if (!empty($userrecords)) {
        foreach ($userrecords as $userrecord) {
            if (!is_teams($userrecord->userheadidnumber, $userrecord->userhead)) {
                $DB->set_field("users_updatedhead_records", "updated", 1, ['userhead' => $userrecord->userhead]);
                $DB->execute("DELETE FROM mdl_usershierarchy_records WHERE userid = '$userrecord->userhead'");
            }
            if ($userrecord) {
                $headteammembers = [];
                $arrays = all_head_userteam($userrecord->userid);
                rsort($arrays);
                $recordsdata = new \stdClass();
                $recordsdata->id = $userrecord->userhead;
                $recordsdata->idnumber = $userrecord->userheadidnumber;
                // Check array exist or not checkarray_exist.
                if ($getdata = checkarray_exist($arrays, $recordsdata)) {
                    if ($getuserdata = $DB->get_record('usershierarchy_records', ['userid' => $getdata->id])) {
                        $pusharray = [];
                        $datarecords = all_userteam($getdata->idnumber, $getdata->id);
                        if (empty($datarecords)) {
                            $updatedone = $DB->set_field("users_updatedhead_records", "updated", 1,
                                          ['userhead' => $getdata->id]);
                            if ($updatedone) {
                                // Old child heads delete.
                                $DB->execute("DELETE FROM mdl_users_updatedhead_records WHERE id IN
                                    (SELECT implicitTemp.id from (SELECT t1.id FROM mdl_users_updatedhead_records as
                                    t1,mdl_users_updatedhead_records as t2 WHERE t1.userid = t2.userid AND
                                    t1.userhead != t2.userhead AND t1.userid= '$userrecord->userid' AND
                                    t1.userhead = '$userrecord->userhead' AND t1.userheadidnumber != t2.userheadidnumber
                                    AND t1.userheadidnumber = '$userrecord->userheadidnumber' AND t1.updated = '1'
                                    AND t2.updated = '1') implicitTemp)");
                            }
                        }
                        if (!empty($datarecords)) {
                            $childusers = implode(",", $datarecords);
                            $records = new \stdClass();
                            $records->id = $getuserdata->id;
                            $records->userid = $getdata->id;
                            $records->childuserids = $childusers;
                            $records->totalchildusers = count($datarecords);
                            $records->timemodified = time();
                            $DB->update_record('usershierarchy_records', $records);
                            $DB->set_field("users_updatedhead_records", "updated", 1, ['userhead' => $getdata->id]);
                            $headteammembers = [];
                            $arrays = all_head_userteam($userrecord->userid);
                            foreach ($arrays as $arraysdata) {
                                // Old child head delete.
                                $DB->execute("DELETE FROM mdl_users_updatedhead_records WHERE id IN
                                (SELECT implicitTemp.id from (SELECT t2.id FROM mdl_users_updatedhead_records as t1,
                                mdl_users_updatedhead_records as t2 WHERE t1.userid = t2.userid AND t1.userhead != t2.userhead
                                AND t1.userid= '$userrecord->userid' AND t1.userhead = '$arraysdata->id' AND
                                t1.userheadidnumber != t2.userheadidnumber AND t1.userheadidnumber = '$arraysdata->idnumber'
                                AND t2.updated = '1' ) implicitTemp)");
                            }
                        }
                    }
                }

                if (!empty($arrays)) {
                    foreach ($arrays as $data) {
                        if (!empty($data->idnumber && $data->id)) {
                            if ($getuserdata = $DB->get_record('usershierarchy_records', ['userid' => $data->id])) {
                                $pusharray = [];
                                $datarecords = all_userteam($data->idnumber, $data->id);
                                if (!empty($datarecords)) {
                                    $childusers = implode(",", $datarecords);
                                    $records = new \stdClass();
                                    $records->id = $getuserdata->id;
                                    $records->userid = $data->id;
                                    $records->childuserids = $childusers;
                                    $records->totalchildusers = count($datarecords);
                                    $records->timemodified = time();
                                    $datarecord = $DB->update_record('usershierarchy_records', $records);
                                    $DB->set_field("users_updatedhead_records", "updated", 1,
                                         ["userhead" => $records->userid]);
                                    $headteammembers = [];
                                    $arrays = all_head_userteam($userrecord->userid);
                                    foreach ($arrays as $arraysdata) {
                                        // Old child heads delete.
                                        $DB->execute("DELETE FROM mdl_users_updatedhead_records WHERE id IN
                                            (SELECT implicitTemp.id from (SELECT t2.id FROM mdl_users_updatedhead_records as t1,
                                            mdl_users_updatedhead_records as t2 WHERE t1.userid = t2.userid AND
                                            t1.userhead != t2.userhead AND t1.userid= '$userrecord->userid' AND
                                            t1.userhead = '$arraysdata->id' AND t1.userheadidnumber != t2.userheadidnumber AND
                                            t1.userheadidnumber = '$arraysdata->idnumber' AND t2.updated = '1' ) implicitTemp)");
                                    }
                                }
                            } else {
                                $pusharray = [];
                                $datarecords = all_userteam($data->idnumber, $data->id);
                                if (!empty($datarecords)) {
                                    $childusers = implode(",", $datarecords);
                                    $records = new \stdClass();
                                    $records->userid = $data->id;
                                    $records->childuserids = $childusers;
                                    $records->totalchildusers = count($datarecords);
                                    $records->timemodified = time();
                                    $records->timecreated = time();
                                    $datarecord = $DB->insert_record('usershierarchy_records', $records);
                                    $DB->set_field("users_updatedhead_records", "updated", 1,
                                        ["userhead" => $records->userid]);
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
/**
 * Dashboard
 */
function dashboard($sn, $perpage) {
    global $DB, $CFG, $OUTPUT;
    $taskdata = $DB->get_records('task_adhoc', ['component' => 'quick_userhead_sync']);

    foreach ($taskdata as $data) {
        $gettaskdata = json_decode($data->customdata);
    }

    if (empty($searchfield)) {
        $searchfield = '';
    }
    if (empty($selectrow)) {
        $selectrow = '';
    }
    $sql = "SELECT * FROM {users_updatedhead_records}  WHERE updated = 0 AND
            userheadidnumber !=0 GROUP BY userheadidnumber ORDER BY userheadidnumber DESC  ";
    $allrecords = $DB->get_records_sql($sql, [], $sn, $perpage);
    return $allrecords;
}
/**
 * Total records
 */
function totalrecords($sn, $perpage) {
    global $DB, $CFG, $OUTPUT;

    if (empty($searchfield)) {
        $searchfield = '';
    }
    if (empty($selectrow)) {
        $selectrow = '';
    }
    $sql = "SELECT * FROM {users_updatedhead_records}  WHERE updated = 0 AND userheadidnumber !=0
           GROUP BY userheadidnumber ORDER BY userheadidnumber DESC  ";
    $totalrecords = count($DB->get_records_sql($sql));
    return $totalrecords;
}

/**
 * Get head bottom to head
 */
function child_of_head($userid) {
    global $DB;
    if (!empty($fieldinfo = $DB->get_record('user_info_field', ['shortname' => 'yourhead'], 'id, shortname'))) {
        if (!empty($yourheadid = $DB->get_record('user_info_data', ['fieldid' => $fieldinfo->id,
            'userid' => $userid], 'id, data'))) {
            $yourheaddetails = $DB->get_record('user', ['idnumber' => $yourheadid->data], 'id, idnumber');
            return $yourheaddetails;
        }
    }
}

$headteammembers = [];
/**
 * all head user team
 */
function all_head_userteam($userid, $i = null, $arraydata = []) {
    global $DB, $headteammembers;
    $teammembers = child_of_head($userid);
    if (!empty($teammembers->id) && ! empty($teammembers->idnumber)) {
        if ($i < 20) {
            $i++;
            if (!in_array($teammembers->idnumber, $arraydata)) {
                $arraydata[] = $teammembers->idnumber;
                $headteammembers[] = $teammembers;
            }
            $loop = all_head_userteam($teammembers->id, $i, $arraydata);
        }
    }
    return $headteammembers;
    $i++;
}

/**
 * check user enrol or not
 */
function check_user_enrol_or_not($setid, $courseid, $userid) {
    $coursecontext = context_course::instance($courseid);
    if (is_enrolled($coursecontext, $userid)) {
        $completioninfo = get_completion_status_with_userid($setid, $courseid, $userid);
    } else {
        $completioninfo = '-';
    }
    return $completioninfo;
}
/**
 * get completion status with user id
 */
function get_completion_status_with_userid($setid, $courseid, $userid) {
    global $DB, $CFG;
    require_once($CFG->libdir.'/completionlib.php');
    $rulesdata = $DB->get_record('program_rule_set', ['setid' => $setid, 'course' => $courseid]);
    if (!empty($rulesdata)) {
        $rulesdataget = set_completed_activities($rulesdata, $userid, $rulesdata->complete_any);
        if ($rulesdataget) {
            $incompletecourses = get_string('completed', 'local_learningpointsystem');
        } else {
             $incompletecourses = get_string('notcompleted', 'local_learningpointsystem');
        }
    }
    return $incompletecourses;
}
/**
 * Get all user with total hours in the system
 */
function get_all_activelearner($start = 0, $limit = 0) {
    global $DB;
    $usersdata = new stdClass;
    $countsql = "SELECT COUNT(u.id)";
    $selectquery = "SELECT u.*, ac.timecompleted as lastactivitytime, ac.totalhours ";
    $sql = " FROM {user} u
             RIGHT JOIN {alluseractivity_compltime} ac ON ac.userid = u.id WHERE u.deleted = 0 AND u.suspended = 0
             ORDER BY ac.totalhours DESC , ac.timecompleted ASC";
    $usersdata->users = $DB->get_records_sql($selectquery . $sql, [], $start, $limit);
    $usersdata->totalusers = $DB->count_records_sql($countsql . $sql, [], $start, $limit);
    return $usersdata;
}

/**
 * get program name by id
 */
function get_programname_byid($id) {
    global $DB;
    $program = $DB->get_record('program', ['id' => $id], 'name');
    if ($program) {
        return $program->name;
    }
}

use core\hook\output\before_standard_head_html_generation;

/**
 *  Define the new callback function.
 */
function local_learningpointsystem_before_standard_head_html_generation($hook) {
    global $CFG, $USER, $PAGE, $DB;
    if (((strpos($PAGE->url, '/enrol/index.php') == true) && ($USER->profile['restrictcontentuser'] == 'TRUE'))) {

        $id = required_param('id', PARAM_INT);

        $sql = "select prs.id, prs.course
                from `mdl_program_user_enrolment` as pue
                INNER join `mdl_program_set` as ps on pue.program = ps.program
                INNER join `mdl_program_rule_set` as prs on prs.setid = ps.id and prs.course = $id
                where pue.userid = $USER->id ";
        $record = $DB->record_exists_sql($sql);
        if (empty($record)) {
            redirect($CFG->wwwroot,  'you are not allowed to visit this page', null, \core\notification::INFO);
        }
        return true;
    }

    if ((strpos($PAGE->url, '/local/dashboard_manager/') == true) && ($USER->profile['restrictcontentuser'] == 'TRUE')) {
        redirect($CFG->wwwroot . '/local/learningpointsystem/dashboard.php');
    }
}
