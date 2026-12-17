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
/**
 * renderer class
 */
class local_pointsystem_renderer extends plugin_renderer_base {
    /**
     * cohort enrolment list
     */
    public function cohort_enrolment_list($trainingid) {
        global $DB, $CFG;
        require_once($CFG->libdir . '/tablelib.php');
        $strname = get_string('name');
        $cohorsize = get_string('cohortsize', 'local_pointsystem');
        $role = get_string('roles');
        $action = get_string('action');
        $sql = 'SELECT * FROM mdl_training_user_enrolment WHERE training =:training  AND cohortid != 0';
        $params = ['training' => $trainingid];
        $cohorts = $DB->get_records_sql($sql, $params);
        $table = new flexible_table('local-cohort-enrolment');
        $table->define_columns(['name', 'size', 'role', 'action']);
        $table->define_headers([$strname, $cohorsize, $role, $action]);
        $table->define_baseurl($CFG->wwwroot . '/' . $CFG->admin . '/blocks.php');
        $table->set_attribute('class', 'table table-striped');
        $table->setup();
        $tablerows = [];
        foreach ($cohorts as $cohort) {
            $name = $DB->get_record('cohort', ['id' => $cohort->cohortid], 'name');
            $cohortsize = $DB->count_records('cohort_members', ['cohortid' => $cohort->cohortid]);
            $params['cohortid'] = $cohort->cohortid;
            $params['training'] = $trainingid;
            $params['formaction'] = 'cohortunenrol';
            $title = get_string('unenrol', 'enrol');
            $icon = $this->output->pix_icon('t/delete', $title);
            $url = new moodle_url('/local/pointsystem/unenroluser.php', $params);
            $deletebutton = html_writer::link($url, $icon, ['class' => 'unenrol']);
            $role = $DB->get_record('role', ['id' => $cohort->roleid], 'shortname');
            $role = ucwords($role->shortname);
            $row = [$name->name, $cohortsize, $role, $deletebutton];
            $table->add_data($row);
        }
        $table->print_html();
    }
    /**
     * display user training
     */
    public function display_user_training($training, $userid = null) {
        global $USER, $DB, $CFG;
        if (!$userid) {
             $userid = $USER->id;
        }
        $user = \core_user::get_user($userid);
        $user1 = profile_user_record($userid);
        $userobj = (object) array_merge((array) $user, (array) $user1);
        $user = $userobj;
        $html = '';
        $html .= html_writer::start_tag('div', ['class' => 'leaderboard-container']);
        $html .= html_writer::start_tag('div', ['class' => 'contaner p-2 rounded bg-white']);
        $html .= html_writer::start_tag('div', ['class' => 'row']);
        $html .= html_writer::start_tag('div', ['class' => 'col-md-3 userinfoblock']);
        $html .= $this->output->user_picture($user, ['size' => 100, 'class' => 'userimgage']);
        $html .= html_writer::tag('h3', fullname($user, true));
        $designation = isset($user->Designation) && !empty($user->Designation) ?
        $user->Designation : get_string('notspecified', 'block_profileinfo');
        $html .= html_writer::tag('p', '<i class="fa fa-briefcase" aria-hidden="true"></i>'.$designation);
        $html .= html_writer::end_tag('div');
        $html .= html_writer::start_tag('div', ['class' => 'col-md-4 d-flex']);
        list($status[0], $status[1]) = user_training_completion_status($training, $user->id);
        $html .= html_writer::tag('p', '<i class="fa fa-database" aria-hidden="true">
        </i><span>Points <br>'.$status[1].'</span>', ['class' => 'points-data align-self-center']);
        $html .= html_writer::end_tag('div');
        $html .= html_writer::start_tag('div', ['class' => 'col-md-5 d-flex justify-content-center']);
        if (is_team()) {
            $myteamurl = $CFG->wwwroot. '/local/pointsystem/myteamprogress.php?training='.$training;
            $html .= html_writer::link($myteamurl, get_string('myteamprogress', 'local_pointsystem'),
            ['class' => 'btn btn-primary btn-lg align-self-center']);
        }
        if (is_siteadmin()) {
            $reporturl = $CFG->wwwroot. '/local/pointsystem/trainingusers.php?training='.$training;
            $html .= html_writer::link($reporturl, get_string('viewreport', 'local_pointsystem'),
            ['class' => 'btn btn-primary btn-lg align-self-center ml-5']);
        }
        $html .= html_writer::end_tag('div');
        $html .= html_writer::end_tag('div');
        $html .= html_writer::end_tag('div');
        if (is_siteadmin()) {
            $selectlp = training_dropdown();
        } else {
            $selectlp = get_user_training_dropdown($user->id);
        }
        if (count($selectlp) > 1) {
            $select = new single_select(new moodle_url('/local/pointsystem/leaderboard.php',
            ['userid' => $userid]), 'training', $selectlp, $training, []);
            $select->label = get_string('selectprogram', 'local_pointsystem').': ';
            $select->formid = 'selecttraining';
            $fwselectoutput = html_writer::tag('div', $this->output->render($select), ['id' => 'training_selector']);
            $content = $this->output->container_start('training');
            $content .= $fwselectoutput;
            $content .= $this->output->container_end();
            $html .= $content;
        }
        $trainingname = $DB->get_record('local_training', ['id' => $training, 'visible' => 1], 'name');
        if (!empty($trainingname)) {
            $html .= html_writer::start_tag('div', ['class' => 'container mytrainig-list mt-4 mb-5']);
            $html .= html_writer::start_tag('div', ['class' => 'row training-header']);
            $html .= html_writer::tag('div', $trainingname->name, ['class' => 'col-8 pt-2 pb-2 first']);
            $html .= html_writer::tag('div', 'Status', ['class' => 'col-2 pt-2 pb-2']);
            $html .= html_writer::end_tag('div');
            $html .= html_writer::start_tag('div', ['class' => 'row']);
            $html .= html_writer::tag('div', $this->displaysets($training, $user->id), ['class' => 'col-12 pt-2 pb-2']);
            $html .= html_writer::end_tag('div');
            $html .= html_writer::end_tag('div');
            list($status[0], $status[1]) = user_training_completion_status($training, $user->id);
            if ($status[0] == 1) {
                $data = [];
                $data['userid'] = $user->id;
                $data['trainingid'] = $training;
                $data['status'] = 1;
                $data['timecompleted'] = time();
                $event = \local_pointsystem\event\training_completion::training_completion_status($data);
                $event->trigger();
            } else if ($status[0] == 0) {
                $data = [];
                $data['userid'] = $user->id;
                $data['trainingid'] = $training;
                $data['status'] = 0;
                $event = \local_pointsystem\event\training_completion::training_completion_status($data);
                $event->trigger();
            }
            if (is_team()) {
                global $USER;
                $teampoint = get_yourteam_based_point($USER, $training);
                $data['teampoint'] = $teampoint['point'];
                $event = \local_pointsystem\event\user_teampoint::user_teampoint_status($data);
                $event->trigger();
            }
        }
        return $html;
    }
    /**
     * display sets
     */
    public function displaysets($id, $userid) {
        global $DB, $USER;
        $sets = $DB->get_records('local_training_set', ['training' => $id], 'sortorder ASC');
        $setlist = '';
        $setlist .= html_writer::start_tag('div', ['class' => 'accordion', 'id' => 'accordionsetleader' . $id]);
        foreach ($sets as $set) {
            if ($set->mandatory == 1) {
                $name = $set->name . '<span class="text-danger font-italic ml-3">(Mandatory)</span>';
            } else {
                $name = $set->name;
            }
            if (!empty($set->instruction)) {
                $instruction = '<button type="button" class="btn set-instruction" data-container="body"
                data-toggle="popover" data-placement="top" data-content="' . $set->instruction . '">
                <i class="fa fa-info-circle" aria-hidden="true"></i></button>';
            } else {
                $instruction = '';
            }
            $setlist .= html_writer::start_tag('div', ['class' => 'card']);
            $setlist .= html_writer::start_tag('div', ['class' => 'card-header', 'id' => 'headingfull' . $set->id]);
            $setlist .= html_writer::start_tag('div', ['class' => 'row']);
            $cardheaderdata = html_writer::tag('h5', '<i class="fa fa-chevron-circle-right"
            aria-hidden="true"></i>' . $name, ['class' => 'mb-0 collapsed', 'data-toggle' => 'collapse',
            'data-target' => '#collapsefull' . $set->id, 'aria-expanded' => 'false',
            'aria-controls' => 'collapsefull' . $set->id]);
            $setlist .= html_writer::tag('div', $cardheaderdata . $instruction, ['class' => 'col-8']);
            $usercompletionpercentage = set_completion_status($set->id, $userid);
            $data = [];
            $data['setid'] = $set->id;
            $data['training'] = $id;
            $data['userid'] = $userid;
            if ($usercompletionpercentage == 100) {
                $data['status'] = 1;
                $data['timecreated'] = time(); // Todo.
                $data['timemodified'] = time();
                $event = \local_pointsystem\event\training_set_completion::set_completion_status_update($data);
                $event->trigger();
            } else {
                $data['status'] = 0;
                $data['timemodified'] = time();
                $event = \local_pointsystem\event\training_set_completion::set_completion_status_update($data);
                $event->trigger();
            }
            $status = $usercompletionpercentage == 100 ? '<i class="fa fa-check-square-o"
            aria-hidden="true"></i>' : '<i class="fa fa-square-o" aria-hidden="true"></i>';
            $setlist .= html_writer::tag('div', $status, ['class' => 'col-2 status-item']);
            $setlist .= html_writer::end_tag('div');
            $setlist .= html_writer::end_tag('div');
            $setlist .= html_writer::start_tag('div', ['class' => 'collapse', 'id' => 'collapsefull' .
            $set->id, 'aria-labelledby' => 'headingfull' . $set->id, 'data-parent' => 'accordionsetleader' . $id]);
            $setlist .= html_writer::start_tag('div', ['class' => 'card-body']);
            $setlist .= html_writer::start_tag('div', ['class' => 'row']);
            $setlist .= html_writer::tag('div', $this->get_set_courses($set->id, $userid), ['class' => 'col-8']);
            $setlist .= html_writer::end_tag('div');
            $setlist .= html_writer::end_tag('div');
            $setlist .= html_writer::end_tag('div');
            $setlist .= html_writer::end_tag('div');
        }
        $setlist .= html_writer::end_tag('div');
        return $setlist;
    }

    /**
     * get course list
     */
    public function get_set_courses($id, $userid) {
        global $DB, $CFG, $USER;
        $courses = $DB->get_records('local_training_rule_set', ['setid' => $id], 'sortorder DESC', '*');
        $courselist = '';
        $lastsetcourse = $courses;
        $lastcourseinset = end($lastsetcourse);
        foreach ($courses as $course) {
            $completion = '';
            $restriction = $DB->get_field('config', 'value', ['name' => 'courserestriction_' . $course->course]);
            $userroles = user_roles($userid);
            if (!empty($restriction) && !empty($userroles)) {
                $roles = explode(',', $restriction);
                $userroles = explode(',', $userroles);
                $rolecodemeet = $this->hasrolebased_access($roles, $userroles);
                if ($rolecodemeet || is_siteadmin()) {
                    $courselist .= $this->showcoursewithdetails($course, $userid, $id, $lastcourseinset);
                }
            } else if (empty($restriction) && !empty($userroles)) {
                $courselist .= $this->showcoursewithdetails($course, $userid, $id, $lastcourseinset);
            } else if (empty($userroles) && empty($restriction)) {
                $courselist .= $this->showcoursewithdetails($course, $userid, $id, $lastcourseinset);
            }
        }
        return $courselist;
    }
    /**
     * get activities
     */
    public function get_activites($id, $courseid, $userid) {
        global $DB, $USER;
        $activites = $DB->get_record('local_training_rule_set', ['setid' => $id,
        'course' => $courseid], 'complete_activities, activities');
        $activitydata = html_writer::start_tag('ul', ['class' => 'activity-list']);
        $course = get_course($courseid);
        $completion = new completion_info($course);
        $cmactivities = $completion->get_activities();
        $displayactivity = new stdClass();
        if ($activites->complete_activities == 0) {
            $displayactivity->complete_activities = $activites->activities;
        } else {
            $displayactivity->complete_activities = $activites->complete_activities;
        }
        $activitylist = explode(',', $displayactivity->complete_activities);
        foreach ($activitylist as $activity) {
            if (array_key_exists($activity, $cmactivities)) {
                $data = $completion->get_data($cmactivities[$activity], false, $userid);
                $completed = $data->completionstate == COMPLETION_INCOMPLETE ? 0 : 1;
                if ($completed == 1) {
                    $activitydata .= '<li><i class="fa fa-check-square-o" aria-hidden="true"></i><a href="' .
                    $cmactivities[$activity]->url . '" target="_blank" class="ml-3">' .
                    $cmactivities[$activity]->name . '</a></li>';
                } else {
                    $activitydata .= '<li><i class="fa fa-square-o" aria-hidden="true"></i><a href="' .
                    $cmactivities[$activity]->url . '" target="_blank" class="ml-3">' .
                    $cmactivities[$activity]->name . '</a></li>';
                }
            }
        }
        $activitydata .= html_writer::end_tag('ul');
        return $activitydata;
    }
    /**
     * display my team
     */
    public function display_myteam($training, $page) {
        global $USER, $DB, $CFG;
        \core\session\manager::write_close();
        $enrolledtemauser = enrolled_team_members($USER, $training, $page * 15);
        $countenrolledtemauser = enrolled_team_members($USER, $training, 0, 0);
        echo html_writer::tag('div', get_string('nofomemebers', 'local_pointsystem',
        count($countenrolledtemauser)), ['class' => 'text-right mb-2']);
        $myprogress = '';
        if ($enrolledtemauser) {
            $table = new html_table();
            $table->head = ['Fullname', 'PF Number', 'Status'];
            $sets = $DB->get_records('local_training_set', ['training' => $training]);
            foreach ($sets as $set) {
                $table->head[] = $set->name;
            }
            $table->head[] = get_string('details', 'local_pointsystem');
            $table->attributes = ['class' => 'table'];
            foreach ($enrolledtemauser as $team) {
                $userinfo = $DB->get_record('user', ['id' => $team->userid],
                'Concat(firstname, " " ,lastname)  fullname, idnumber, id');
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
                    $cell->text = '<span class="teamlevel tlevel-0"><i class="fa fa-sitemap"
                    aria-hidden="true"></i>'.$userinfo->fullname.'</span>';
                    $cell->attributes = ['onclick' => "{myteam($team->userid, $training,
                    $userinfo->idnumber)}", 'class' => 'haschild'];
                    $cell1 = new html_table_cell();
                    $cell1->id = 'user_'.$team->userid.'_'.$training;
                    $cell1->attributes = ['class' => 'child-ajax'];
                    $cell1->colspan = $totalsets + 4;
                    $data1[] = $cell1;
                }
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = $userinfo->idnumber;
                $cell->style = 'width: 6%';
                $data[] = $cell;
                $status = training_completion_status($team->training, $team->userid);
                $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' : '<i class="fa fa-times"
                aria-hidden="true"></i>';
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
                $url = new moodle_url('/local/pointsystem/teamuser.php',
                ['userid' => $team->userid, 'training' => $team->training]);
                $cell = new html_table_cell();
                $cell->text = html_writer::link($url, 'Details', ['target' => '_blank']);
                $cell->style = 'width: 6%';
                $cell->colspan = $totalsets + 4;
                $data[] = $cell;
                $row->cells = $data;
                $table->data[] = $row;
                if (have_team($userinfo)) {
                        $row1->cells = $data1;
                        $table->data[] = $row1;
                }
            }
        }
        echo html_writer::start_tag('div', ['class' => 'no-overflow myteam-progress']);
        echo html_writer::table($table);
        echo html_writer::end_tag('div');
        $url = new moodle_url('/local/pointsystem/myteamprogress.php', ['training' => $training]);
        echo $this->output->paging_bar(count($countenrolledtemauser), $page, 15, $url);
    }

    /**
     * Individual team user leaderboard
     */
    public function display_teamuser_training($training, $userid = null) {
        global $USER, $DB, $CFG;
        if (!$userid) {
            $userid = $USER->id;
        }
        $user = \core_user::get_user($userid);
        $user1 = profile_user_record($userid);
        $userobj = (object) array_merge((array) $user, (array) $user1);
        $user = $userobj;
        $html = '';
        $html .= html_writer::start_tag('div', ['class' => 'leaderboard-container']);
        $html .= html_writer::start_tag('div', ['class' => 'contaner p-2 rounded bg-white']);
        $html .= html_writer::start_tag('div', ['class' => 'row']);
        $html .= html_writer::start_tag('div', ['class' => 'col-md-3 userinfoblock']);
        $html .= $this->output->user_picture($user, ['size' => 100, 'class' => 'userimgage']);
        $html .= html_writer::tag('h3', fullname($user, true));
        $designation = isset($user->Designation) && !empty($user->Designation) ?
        $user->Designation : get_string('notspecified', 'block_profileinfo');
        $html .= html_writer::tag('p', '<i class="fa fa-briefcase" aria-hidden="true"></i>' . $designation);
        $html .= html_writer::end_tag('div');
        $html .= html_writer::start_tag('div', ['class' => 'col-md-5 d-flex justify-content-center']);
        $html .= html_writer::end_tag('div');
        $html .= html_writer::end_tag('div');
        $html .= html_writer::end_tag('div');
        $trainingname = $DB->get_record('local_training', ['id' => $training, 'visible' => 1], 'name');
        if (!empty($trainingname)) {
            $html .= html_writer::start_tag('div', ['class' => 'container mytrainig-list mt-4 mb-5']);
            $html .= html_writer::start_tag('div', ['class' => 'row training-header']);
            $html .= html_writer::tag('div', $trainingname->name, ['class' => 'col-8 pt-2 pb-2 first']);
            $html .= html_writer::tag('div', 'Status', ['class' => 'col-2 pt-2 pb-2']);
            $html .= html_writer::end_tag('div');
            $html .= html_writer::start_tag('div', ['class' => 'row']);
            $html .= html_writer::tag('div', $this->displaysets($training, $userid),
            ['class' => 'col-12 pt-2 pb-2']);
            $html .= html_writer::end_tag('div');
            $html .= html_writer::end_tag('div');
        }
        return $html;
    }
    /**
     * role based access
     */
    public function hasrolebased_access($roles, $userroles) {
        $rolecode = [];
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
     * Display course
     */
    public function showcoursewithdetails($course, $userid, $id, $lastcourseinset) {
        $courselist = '';
        $courseinfo = get_course($course->course);
        $completionstatus = course_activity_completion($course, $userid, $course->complete_any);
        if ($completionstatus == 100) {
            $completion = '<i class="fa fa-check-square-o" aria-hidden="true"></i>';
        } else {
            $completion = '<i class="fa fa-square-o" aria-hidden="true"></i>';
        }
        $courselist .= html_writer::start_tag('div', ['class' => 'row']);
        $url = new moodle_url('/course/view.php', ['id' => $courseinfo->id]);
        $courselist .= html_writer::tag('div', '<a href="' . $url . '" target="_blank">
        <i class="fa fa-caret-right" aria-hidden="true"></i>' . $courseinfo->fullname . '</a>',
        ['class' => 'col-10 coursename']);
        $courselist .= html_writer::tag('div', $completion, ['class' => 'col-2 text-right']);
        $courselist .= html_writer::tag('div', $this->get_activites($id, $course->course, $userid),
        ['class' => 'col-12']);
        $courselist .= html_writer::end_tag('div');

        if ($lastcourseinset != $course) {
            $conditon = $course->cousecondition ? 'AND' : 'OR';
            $courselist .= html_writer::start_tag('div', ['class' => 'row mb-3']);
            $courselist .= html_writer::tag('div', $conditon, ['class' => 'col-12 text-center font-weight-bold']);
            $courselist .= html_writer::end_tag('div');
        }
        return $courselist;
    }

}
