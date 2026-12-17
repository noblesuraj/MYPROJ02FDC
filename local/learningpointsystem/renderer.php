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

use core\output\html_writer;

/**
 * renderer
 */
class local_learningpointsystem_renderer extends plugin_renderer_base {
    /**
     * get activities function
     */
    public function get_activites($setrule, $courseid, $userid) {
        global $DB, $USER;
        $activitydata = html_writer::start_tag('div', ['class' => 'activity-list']);
        $activites = $setrule;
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
            $activitydata .= html_writer::start_tag('div', ['class' => 'row mb-2']);
            if (array_key_exists($activity, $cmactivities)) {
                $data = $completion->get_data($cmactivities[$activity], false, $userid);
                $completed = $data->completionstate == COMPLETION_INCOMPLETE ? 0 : 1;
                if ($completed == 1) {
                    $programid = $DB->get_field('program_set', 'program', ['id' => $setrule->setid]);
                    $hours = get_activity_hours($programid, $courseid, $activity);
                    $activityhours = convert_minute_into_hours($hours);
                    $displayhours = ($activityhours == 0) ? '-' : $activityhours;
                    $activitydata .= '<div class="col-6"><a href="' . $cmactivities[$activity]->url .
                    '" target="_blank" class="ml-3 d-inline-block">' . $cmactivities[$activity]->name . '</a></div>';
                    $activitydata .= '<div class="col-3 text-center activity-duration">' . $displayhours . '</div>';
                    $activitydata .= '<div class="col-3 "><i class="fa fa-check-square-o" aria-hidden="true"></i></div>';
                } else {
                    $programid = $DB->get_field('program_set', 'program', ['id' => $setrule->setid]);
                    $hours = get_activity_hours($programid, $courseid, $activity);
                    $activityhours = convert_minute_into_hours($hours);
                    $displayhours = ($activityhours == 0) ? '-' : $activityhours;
                    $activitydata .= '<div class="col-6"><a href="' . $cmactivities[$activity]->url .
                    '" target="_blank" class="ml-3 d-inline-block">' . $cmactivities[$activity]->name . '</a></div>';
                    $activitydata .= '<div class="col-3 text-center activity-duration">' . $displayhours . '</div>';
                    $activitydata .= '<div class="col-3 "><i class="fa fa-square-o" aria-hidden="true"></i></div>';
                }
            }
            $activitydata .= html_writer::end_tag('div');
        }
        $activitydata .= html_writer::end_tag('div');
        return $activitydata;
    }
    /**
     * myteam display
     */
    public function display_myteam($enrolledtemauser, $programid, $page, $totalteamuser) {
        global $USER, $DB, $CFG;
        \core\session\manager::write_close();
        $myprogress = '';
        $table = new html_table();
        if (is_learningpointenable($programid)) {
            $table->head = [get_string('fullname', 'local_learningpointsystem'),
            get_string('pfnumber', 'local_learningpointsystem'), get_string('status', 'local_learningpointsystem')];
            $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
            $headspan = [0, 0, 0];
            $headdata = ['', '', ''];
            $totalhours = 0;
            foreach ($sets as $set) {
                $table->head[] = $set->name;
                $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
                $headspan[] = 2;
                $headdata[] =  get_string('learninghours', 'local_learningpointsystem') .
                '(' . $points->learninghours . ')';
                $headdata[] =  get_string('point', 'local_learningpointsystem') . ' (' . $points->learningpoint . ')';
                $totalhours += $points->learninghours;
            }
            $headdata[] = '';
            $headdata[] = '';
            $table->head[] = get_string('totallearninghours', 'local_learningpointsystem') . '(' . $totalhours . ')';
            $table->head[] = get_string('details', 'local_learningpointsystem');
            $table->attributes = ['class' => 'table'];

            $table->headspan = $headspan;
            $table->data[] = $headdata;
            $this->display_team_learningpoint($table, $enrolledtemauser, $programid, $page);
        } else {
            $table->head = [get_string('fullname', 'local_learningpointsystem'),
            get_string('pfnumber', 'local_learningpointsystem'), get_string('status', 'local_learningpointsystem')];
            $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
            $totalhours = 0;
            foreach ($sets as $set) {
                $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
                $table->head[] = $set->name . '(' . $points->learninghours . ')';
                $totalhours += $points->learninghours;
            }
            $table->head[] = get_string('totallearninghours', 'local_learningpointsystem') . '(' . $totalhours . ')';
            $table->head[] = get_string('details', 'local_learningpointsystem');
            $table->attributes = ['class' => 'table'];
            $this->display_team_learninghours($table, $enrolledtemauser, $programid, $page);
        }
        echo html_writer::start_tag('div', ['class' => 'db-myteam-progress no-overflow p-3']);
        echo html_writer::table($table);
        echo html_writer::end_tag('div');
        $url = new moodle_url('/local/learningpointsystem/myteamprogress.php', ['programid' => $programid]);
        echo $this->output->paging_bar($totalteamuser, $page, 15, $url);
    }
    /**
     * is report
     */
    public function display_myteamisreport($enrolledtemauser, $programid, $page, $totalteamuser) {
        global $USER, $DB, $CFG;
        \core\session\manager::write_close();
        $myprogress = '';
        $table = new html_table();
        if (is_learningpointenable($programid)) {
            $table->head = [get_string('fullname', 'local_learningpointsystem'),
            get_string('pfnumber', 'local_learningpointsystem')];
            $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
            foreach ($sets as $set) {
                $coursename = $DB->get_record('course', ['id' => $set->courseid])->fullname;
                $table->head[] = $coursename;
            }

            $table->attributes = ['class' => 'table'];
            $this->display_team_coursereport($table, $enrolledtemauser, $programid, $page);
        }
        echo html_writer::start_tag('div', ['class' => 'db-myteam-progress no-overflow p-3']);
        echo html_writer::table($table);
        echo html_writer::end_tag('div');
        $url = new moodle_url('/local/learningpointsystem/myteamisreport.php', ['programid' => $programid]);
        echo $this->output->paging_bar($totalteamuser, $page, 15, $url);
    }

    /**
     * display users IS report for admin.
     */
    public function usersisreport_report_display($programusers, $programid, $page, $perpage) {
        global $USER, $DB, $CFG;
        if ($DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1])) {
            \core\session\manager::write_close();
            $out = '';
            
            if ($programusers->totalusers == 0) {
                return html_writer::div(get_string('nothingtodisplay', 'local_learningpointsystem'), 'alert alert-info mt-3');
            }
            $table = new html_table();
            if (is_learningpointenable($programid)) {
                $table->head = [get_string('fullname', 'local_learningpointsystem'),
                               get_string('pfnumber', 'local_learningpointsystem')];
                $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
                foreach ($sets as $set) {
                    $coursename = $DB->get_record('course', ['id' => $set->courseid])->fullname;
                    $table->head[] = $coursename;
                }
                $table->attributes = ['class' => 'table'];
                $this->progarm_users_isreport($table, $programusers->users, $programid, $page);
            } else {
                $table->head = [get_string('fullname', 'local_learningpointsystem'),
                               get_string('pfnumber', 'local_learningpointsystem'),
                               get_string('status', 'local_learningpointsystem')];
                $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
                foreach ($sets as $set) {
                    $coursename = $DB->get_record('course', ['id' => $set->courseid])->fullname;
                    $table->head[] = $coursename;
                }
                $table->attributes = ['class' => 'table'];
                $table->attributes = ['class' => 'table'];
                $this->progarm_users_isreport($table, $programusers->users, $programid, $page);
            }
            $out .= html_writer::start_tag('div', ['class' => 'db-program-progress no-overflow p-3']);
            // $out .= '   <div class="circle circle1"></div>
            //             <div class="circle circle2"></div>
            //             <div class="circle circle3"></div>
            //             <div class="circle circle4"></div>';
            $out .= html_writer::tag('p', get_string('noofparticipantscount',
            'local_learningpointsystem', $programusers->totalusers), ['class' => 'text-white text-right mb-2 ']);
            $out .= html_writer::table($table);
            $out .= html_writer::end_tag('div');
            $url = new moodle_url('/local/learningpointsystem/usersisreport.php', ['page' => $page, 'program' => $programid]);
            $out .= $this->output->paging_bar($programusers->totalusers, $page, $perpage, $url);
            return $out;
        }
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
        $courselist .= html_writer::tag('div', '<a href="' . $url .
                       '" target="_blank"><i class="fa fa-caret-right" aria-hidden="true"></i>' .
                       $courseinfo->fullname . '</a>', ['class' => 'col-10 coursename']);
        $courselist .= html_writer::tag('div', $completion, ['class' => 'col-2 text-right']);
        $courselist .= html_writer::tag('div', $this->get_activites($id, $course->course, $userid), ['class' => 'col-12']);
        $courselist .= html_writer::end_tag('div');

        if ($lastcourseinset != $course) {
            $conditon = $course->cousecondition ? 'AND' : 'OR';
            $courselist .= html_writer::start_tag('div', ['class' => 'row mb-3']);
            $courselist .= html_writer::tag('div', $conditon, ['class' => 'col-12 text-center font-weight-bold']);
            $courselist .= html_writer::end_tag('div');
        }
        return $courselist;
    }

    /**
     * Display Available roles
     */
    public function program_roles($roles, $page, $perpage, $totalrecords) {
        $table = new html_table();
        $count = $page * $perpage;
        $table->attributes['class'] = 'table generaltable table-dark-header';
        $table->head = ['Si. No', get_string('name'), get_string('shortname', 'local_learningpointsystem'),
                       get_string('roledescription', 'local_learningpointsystem'), get_string('action')];
        foreach ($roles as $role) {
            $count++;
            $data = [];
            $row = new html_table_row();
            $data[] = $count;
            $data[] = s($role->fullname);
            $data[] = s($role->shortname);
            $data[] = s($role->description);

            $buttons = [];
            if ($role->status) {
                $buttons[] = html_writer::link(new moodle_url('/local/learningpointsystem/configurerole.php',
                             ['id' => $role->id, 'page' => $page]), html_writer::empty_tag('img',
                             ['src' => $this->output->image_url('t/edit'), 'alt' => get_string('edit'),
                             get_string('edit'), 'class' => 'smallicon']));
                $suspend = new moodle_url('/local/learningpointsystem/configurerole.php',
                           ['hide' => $role->id, 'page' => $page]);
                $buttons[] = html_writer::link($suspend, html_writer::empty_tag('img',
                             ['src' => $this->output->image_url('t/hide'), 'alt' => get_string('hide'),
                             'title' => get_string('hide'), 'class' => 'smallicon']));
            } else {
                $unsuspend = new moodle_url('/local/learningpointsystem/configurerole.php',
                             ['show' => $role->id, 'page' => $page]);
                $buttons[] = html_writer::link($unsuspend, html_writer::empty_tag('img',
                             ['src' => $this->output->image_url('t/show'), 'alt' => get_string('show'),
                             'title' => get_string('show'), 'class' => 'smallicon']));
            }
            $dlink = '';
            $dlink = new moodle_url('/local/learningpointsystem/configurerole.php', ['delete' => $role->id, 'page' => $page]);
            $buttons[] = html_writer::link($dlink, html_writer::empty_tag('img',
                         ['src' => $this->output->image_url('t/delete'), 'alt' => get_string('delete'),
                         'title' => get_string('delete'), 'class' => 'smallicon']), ['class' => 'deletetab']);
            $data[] = implode('|', $buttons);
            $row->cells = $data;
            if ($role->status != 1) {
                $row->attributes = ['class' => 'text-muted'];
            }
            $table->data[] = $row;
        }
        $out = '';
        if (!empty($table)) {
            $out .= html_writer::start_tag('div', ['class' => 'no-overflow']);
            $out .= html_writer::table($table);
            $out .= html_writer::end_tag('div');
            $url = new moodle_url('/local/learningpointsystem/configurerole.php');
            $out .= $this->output->paging_bar($totalrecords, $page, $perpage, $url);
        }
        return $out;
    }

    /**
     * Display Available roles
     */
    public function badges_images_list($badges) {
        global $DB;
        $table = new html_table();
        $table->head = [get_string('setname', 'local_learningpointsystem'),
                       get_string('badgename', 'local_learningpointsystem'),
                       get_string('image', 'local_learningpointsystem'), get_string('action')];
        foreach ($badges as $badge) {
            $data = [];
            $setname = $DB->get_field('program_set', 'name', ['id' => $badge->setid]);
            $data[] = $setname;
            $data[] = $badge->badgename;
            $context = context_system::instance();
            $data[] = print_programbadge_image($badge, $context, 'small');

            $dlink = '';
            $buttons = [];
            $editlink = new moodle_url('/local/learningpointsystem/classes/badge.php',
                        ['programid' => $badge->programid, 'id' => $badge->id]);
            $buttons[] = html_writer::link($editlink, html_writer::empty_tag('img',
                         ['src' => $this->output->image_url('t/edit'), 'alt' => get_string('edit'),
                         get_string('edit'), 'class' => 'smallicon']));
            $dlink = new moodle_url('/local/learningpointsystem/classes/badge.php',
                     ['programid' => $badge->programid, 'delete' => $badge->id]);
            $buttons[] = html_writer::link($dlink, html_writer::empty_tag('img',
                         ['src' => $this->output->image_url('t/delete'), 'alt' =>
                         get_string('delete'), 'title' => get_string('delete'), 'class' => 'smallicon']));
            $data[] = implode('|', $buttons);
            $table->data[] = $data;
        }
        $out = '';
        if (!empty($table)) {
            $out .= html_writer::start_tag('div', ['class' => 'no-overflow']);
            $out .= html_writer::table($table);
            $out .= html_writer::end_tag('div');
        }
        echo $out;
    }
    /**
     * Dashboard display
     */
    public function dashboarddisplay($programid, $userid, $teamuser = false) {
        $content = '';
        $setclass = new program_set(null, $programid);

        $content .= html_writer::start_div('dashboardTab-contaner text-center');
        $content .= html_writer::start_tag('ul', ['class' => "nav nav-tabs d-flex justify-content-center mt-4 gap-5",
                    'id' => "dashboardTab", 'role' => "dashboardtab"]);
        $content .= html_writer::start_tag('li', ['class' => "nav-item point_hours"]);
        $content .= html_writer::start_tag('a', ['class' => "nav-link btn text-white roboto24 px-4 py-2 active",
                    'id' => "points-tab", "data-toggle" => "tab", "href" => "#points", "role" => "tab",
                    "aria-controls" => "points", "aria-selected" => "true"]);
        if (is_learningpointenable($programid)) {
            $content .= html_writer::tag('img', '',
                        ['src' => $this->output->image_url('points', 'local_learningpointsystem'), "alt" => "Points"]);
            $points = get_program_points($programid, $userid);
            $displaypoint = get_string('points', 'local_learningpointsystem');
            $content .= html_writer::div($displaypoint, "d-inline-block tab-label");
            // Program completion event based on point.
            $status = ($points->earnedpoint >= $points->maxpoint) ? 1 : 0;
            $data = [];
            $data['userid'] = $userid;
            $data['programid'] = $programid;
            $data['status'] = $status;
            $data['score'] = json_encode($points);
            $event = \local_learningpointsystem\event\program_completion::program_completion_status($data);
            $event->trigger();
        } else {
            $content .= html_writer::tag('img', '',
                        ['src' => $this->output->image_url('hours', 'local_learningpointsystem'), "alt" => "Hours"]);
            $learninghours = program_learninghours($programid, $userid);
            $programhours = $learninghours->completedhours;
            $displaylearninghours = get_string('hours', 'local_learningpointsystem');
            $content .= html_writer::div($displaylearninghours, "d-inline-block tab-label");
            // Program completion event  based on learning hours.
            $status = program_completion_status($programid, $userid);
            $data = [];
            $data['userid'] = $userid;
            $data['programid'] = $programid;
            $data['status'] = $status;
            $data['score'] = json_encode($learninghours);
            $event = \local_learningpointsystem\event\program_completion::program_completion_status($data);
            $event->trigger();
        }
        $content .= html_writer::end_tag('a');
        $content .= html_writer::end_tag('li');
        $content .= html_writer::start_tag('li', ['class' => "nav-item"]);
        $content .= html_writer::start_tag('a', ['class' => "nav-link btn text-white roboto24 px-4 py-2", 'id' => "badges-tab",
                    "data-toggle" => "tab", "href" => "#badges",
                    "role" => "tab", "aria-controls" => "badges", "aria-selected" => "false"]);
        $content .= html_writer::tag('img', '', ['src' =>
                    $this->output->image_url('badges', 'local_learningpointsystem'), "alt" => "Badges"]);
        $badge = program_awarded_badges($programid, $userid);
        $badges = get_string('badges', 'local_learningpointsystem');
        $content .= html_writer::div($badges, "d-inline-block tab-label");
        $content .= html_writer::end_tag('a');
        $content .= html_writer::end_tag('li');
        $content .= html_writer::end_tag('ul');
        // Tab data display.
        $content .= html_writer::start_div("tab-content mt-4 mb-4", []);
        $content .= html_writer::start_div("tab-pane fade show active",
                    ["id" => "points", "role" => "tabpanel", "aria-labelledby" => "points-tab"]);
        $sets = $setclass->get_program_sets();
        if ($sets) {
            $content .= html_writer::tag('div', $this->dashboard_sets($sets, $userid), ['id' => 'myTabContent']);
        } else {
            $content .= html_writer::tag('div', 'No Set found', ['class' => 'alert alert-info']);
        }
        $content .= html_writer::div('', 'setcourses-display');
        $content .= html_writer::end_div();
        $content .= html_writer::div($this->dashboard_badges($programid, $userid),
                    "tab-pane fade", ["id" => "badges", "role" => "tabpanel", "aria-labelledby" => "badges-tab"]);
        $content .= html_writer::end_div();
        $content .= html_writer::end_div();
        return $content;
    }
    /**
     * Dashboard set details
     */
    public function dashboard_setdetails($programid, $setid, $userid) {
        global $DB, $USER;

        $setclass = new program_set(null, $programid);
        $rules = $setclass->get_rules($setid);
        $setinfo = $DB->get_record('program_set', ['id' => $setid]);
        $setmaxhours = get_max_learninghours($setinfo);
        $userminutes = set_usercompleted_hours($setinfo, $userid);
        $userhours = hours_formating($userminutes);
        $output = '';
        $output .= html_writer::start_div('setcourses-display-data mt-5');
        $back = '<a href="#" id="back-tabs"><i class="fa fa-arrow-left" aria-hidden="true"></i> Back</a>';
        $output .= html_writer::div($back, "text-right mb-3 back-tabs");
        $output .= html_writer::start_div('training-set-box-details mt-5');
        // $output .= '    <div class="circle circle1"></div>
        //         <div class="circle circle2"></div>
        //         <div class="circle circle3"></div>
        //         <div class="circle circle4"></div>';
        $output .= html_writer::start_div("row mt-2");
        $output .= html_writer::start_div("col-md-6");
        $output .= html_writer::tag('h2', $setinfo->name, ['class' => 'set-title']);
        $hoursdisplay = display_formatting_hours($setmaxhours);
        $totalhours = $hoursdisplay . ' Hours';
        $output .= html_writer::tag('p', '<i class="fa fa-clock-o" aria-hidden="true"></i> ' .
                   $totalhours, ['class' => "d-inline-block duration"]);
        $displaydata = '';
        if (is_learningpointenable($programid)) {
            $point = get_set_points($setinfo, $userhours);
            $displaypoints = display_formating_points($point);
            $displaydata = get_string('pointearn', 'local_learningpointsystem', $displaypoints);
        } else {
            $displayhours = get_formatted_learninghours($setinfo, $userhours);
            $displaydata = get_string('hoursearn', 'local_learningpointsystem', $displayhours);
        }
        $output .= html_writer::tag('p', $displaydata, ["class" => "d-inline-block point-earned"]);
        $output .= html_writer::end_div();
        $output .= html_writer::start_div("col-md-6");
        $displayhours = display_minute_into_hours($userminutes);
        $hours = (isset($displayhours->hours) && ($displayhours->hours > 0)) ? "<span>
                 $displayhours->hours</span>Hours " : '<span>00</span>Hours';
        $minutes = (isset($displayhours->minute) && ($displayhours->minute > 0)) ? "<span>
                 $displayhours->minute</span>Minutes" : "<span>00</span>Minutes";
        $output .= html_writer::tag('h2', "$hours $minutes Completed", ["class" => "hours text-right"]);
        $a = new stdClass();
        $a->remaininghours = ($setmaxhours >= $userhours) ? ($setmaxhours - $userhours) : $userhours;
        $message = ($userhours >= $setmaxhours) ? 'setcompleted' : 'setprogress';
        $status = get_string($message, 'local_learningpointsystem', $a);
        $output .= html_writer::tag('h2', $status, ["class" => "hours text-right"]);
        $output .= html_writer::end_div();
        $output .= html_writer::end_div();
        $output .= html_writer::start_div("accordion mt-3", ['id' => "setaccordion"]);
        $output .= html_writer::start_div("row courses-header");
        $output .= html_writer::div('Courses', "col-6");
        $output .= html_writer::div('Learning hours', "col-3");
        $output .= html_writer::div('Status', "col-3");
        $output .= html_writer::end_div();
        if (!empty($rules)) {
            $output .= $this->set_courses($setinfo, $rules, $setmaxhours, $userhours, $userid);
        }
        $subsets = $setclass->get_program_subsets($setinfo->set_identity);
        if (!empty($subsets)) {
            foreach ($subsets as $subset) {
                $subsetrule = $setclass->get_rules($subset->id);
                if (!empty($subsetrule)) {
                    $setmaxhours = get_max_learninghours($subset);
                    $userminutes = set_usercompleted_hours($subset, $userid);
                    $userhours = ($userminutes > 0) ? floor($userminutes / 60) : 0;
                    $output .= $this->set_courses($subset, $subsetrule, $setmaxhours, $userhours, $userid, true);
                }
            }
        }
        $output .= html_writer::end_div();
        $output .= html_writer::end_div();
        $output .= html_writer::end_div();
        return $output;
    }
    /**
     * Dashboard sets
     */
    public function dashboard_sets($sets, $userid) {
        global $USER, $DB;
        $output = '';
        $output .= html_writer::start_div('row justify-content-center');
        $boxsetcolourid = 0;
        foreach ($sets as $set) {
            if ($boxsetcolourid == 3) {
                $boxsetcolourid = 0;
            }
            $boxsetcolourid++;
            $setmaxhours = get_max_learninghours($set);
            $output .= html_writer::start_div("col-lg-4 mb-3 box-shadow");
            $output .= html_writer::start_div("training-set-box training-set-$boxsetcolourid");
            // $output .= '    <div class="circle circle1"></div>
            //                 <div class="circle circle2"></div>
            //                 <div class="circle circle3"></div>
            //                 <div class="circle circle4"></div>';
            $output .= html_writer::start_tag('a', ['href' => '#', 'id' => "set-tab",
                       'setid' => $set->id, 'programid' => $set->program, 'userid' => $userid]);
            $url = new moodle_url("/local/learningpointsystem/setcourses.php",
                   ['setid' => $set->id, 'programid' => $set->program]);
            $displayformatedhours = display_formatting_hours($setmaxhours);
            $totalhours = $displayformatedhours . ' Hours';
            $totalhoursdisplay = html_writer::tag('img', '',
                                 ['src' => './pix/clock-icon.png', "class" => "", "aria-hidden" => "true"]) . ' ' . $totalhours;
            $output .= html_writer::start_div("text-left");
            $output .= html_writer::tag('h2', $set->name , ['class' => 'setname', 'title' => $set->name]);
            $output .= html_writer::tag('img', '', array(
                'src' => './pix/info-icon.png',
                'class' => 'mt-n3 setinstruction float-right',
                'aria-hidden' => 'true',
                'data-toggle' => 'tooltip',
                'data-placement' => 'top',
                'title' => $set->instruction
            ));
            $output .= html_writer::tag('p', $totalhoursdisplay  , ["class" => "duration"]);
            $output .= '</div>';
            $userminutes = set_usercompleted_hours($set, $userid);
            $userhours = hours_formating($userminutes);
            $output .= html_writer::start_tag('div', array('class' => 'progress-container m-auto','data-progress' => ''.$userhours.'','data-total' => ''.$totalhours.''));
            $output .= html_writer::start_tag('svg', array('width' => '150','height' => '150','class' => 'progress-svg'));
            $output .= html_writer::empty_tag('circle', array('class' => 'progress-bg','r' => '60','cx' => '75','cy' => '75'));
            $output .= html_writer::empty_tag('circle', array('class' => 'progress-bar bar','r' => '60','cx' => '75','cy' => '75'));
            $output .= html_writer::end_tag('svg');
            $output .= html_writer::tag('div', $userhours, array('class' => 'progress-text hours'));
            $output .= html_writer::end_tag('div');
            // $output .= html_writer::tag('h1', $userhours, ["class" => "hours"]);
            $badges = $DB->get_field('program_badges', 'badgename', ['programid' => $set->program, 'setid' => $set->id]);
            $badgesname = !empty($badges) ? $badges : $set->name;
            $a = new stdClass();
            $a->remaininghours = ($setmaxhours >= $userhours) ? ($setmaxhours - $userhours) : $userhours;
            $a->badgename = $badgesname;
            $message = ($userhours >= $setmaxhours) ? 'setcompleted' : 'setprogress';
            $status = get_string($message, 'local_learningpointsystem', $a);
            if($userhours >= $setmaxhours){
                $instruction_img = html_writer:: tag('img','',['src' => './pix/still.png', "class" => "instruction-image", "aria-hidden" => "true"]);
            }
            else{
                $instruction_img = html_writer:: tag('img','',['src' => './pix/run.png', "class" => "instruction-image", "aria-hidden" => "true"]);
            }
            // $instruction_data = html_writer::tag('p', $instruction_img.$status, ["class" => "instruction"]);
            $status_data = html_writer::tag('p', $status, ["class" => "m-0"]);
            $instruction_data = html_writer::tag('div', $instruction_img.$status_data, ["class" => "instruction"]);
            $displaydata = '';
            if (is_learningpointenable($set->program)) {
                $point = get_set_points($set, $userhours);
                $pointformating = display_formating_points($point);
                $displaydata = get_string('pointearn', 'local_learningpointsystem', $pointformating);
                $status = ($point->earnedpoint >= $point->maxpoint) ? 1 : 0;
                $scoreobject = new stdClass();
                $scoreobject->point = $point;
                $scoreobject->hours = $userminutes;
                $data = [];
                $data['setid'] = $set->id;
                $data['program'] = $set->program;
                $data['userid'] = $userid;
                $data['status'] = $status;
                $data['score'] = json_encode($scoreobject);
                $event = \local_learningpointsystem\event\program_set_completion::programset_completion_status_update($data);
                $event->trigger();
            } else {
                $displayhours = get_formatted_learninghours($set, $userhours);
                $displaydata = get_string('hoursearn', 'local_learningpointsystem', $displayhours);
                $status = ($userhours >= $displayhours->totalhours) ? 1 : 0;

                $data = [];
                $data['setid'] = $set->id;
                $data['program'] = $set->program;
                $data['userid'] = $userid;
                $data['status'] = $status;
                $usercompleted = new stdClass();
                $usercompleted->completedhours = $userminutes;
                $data['score'] = json_encode($usercompleted);
                $event = \local_learningpointsystem\event\program_set_completion::programset_completion_status_update($data);
                $event->trigger();
            }
            $output .= html_writer::tag('p', $displaydata, ["class" => "text-center point-earned"]);
            $output .= $instruction_data;
            $output .= html_writer::end_tag('a');
            $output .= html_writer::end_div();
            $output .= html_writer::end_div();
        }
        $output .= html_writer::end_div();
        return $output;
    }
    /**
     * Dashboard badges
     */
    public function dashboard_badges($programid, $userid) {
        global $DB;
        $output = '';
        $setclass = new program_set(null, $programid);
        $sets = $setclass->get_program_sets();

        $output .= html_writer::start_div('row justify-content-center');
        $boxsetcolourid = 0;
        foreach ($sets as $set) {
            if ($boxsetcolourid == 3) {
                $boxsetcolourid = 0;
            }
            $boxsetcolourid++;
            $setmaxhours = get_max_learninghours($set);
            $output .= html_writer::start_div('col-md-4 mb-3');
            $userminutes = set_usercompleted_hours($set, $userid);
            $userhours = hours_formating($userminutes);
            $classforbadge = ($userhours >= $setmaxhours) ? '' : 'disabled';
            $output .= html_writer::start_div("training-set-box training-set-$boxsetcolourid $classforbadge");
            // $output .= '    <div class="circle circle1"></div>
            //     <div class="circle circle2"></div>
            //     <div class="circle circle3"></div>
            //     <div class="circle circle4"></div>';
            $hoursdisplay = display_formatting_hours($setmaxhours);
            $totalhours = $hoursdisplay . ' Hours';
            $totalhoursdisplay = html_writer::tag('i', '',
                                 ["class" => "fa fa-clock-o", "aria-hidden" => "true"]) . ' ' . $totalhours;
            $duration = html_writer::tag('p', $totalhoursdisplay, ["class" => "duration"]);
            $output .= html_writer::tag("h2", $set->name . $duration, ['class' => 'setname text-right float-right ', 'title' => $set->name]);
            $params = [];
            $params['programid'] = $programid;
            $params['setid'] = $set->id;
            if ($badge = $DB->get_record('program_badges', $params)) {
                if (is_learningpointenable($set->program)) {
                    $userminutes = set_usercompleted_hours($set, $userid);
                    $userhours = hours_formating($userminutes);
                    $point = get_set_points($set, $userhours);
                    $pointinfo = new stdClass();
                    $pointinfo->remaningpoint = $point->maxpoint - $point->earnedpoint;
                    $pointinfo->badgename = $badge->badgename;
                    $badgedisable = ($pointinfo->remaningpoint != 0) ? 'badgedisable' : '';
                    $output .= html_writer::start_tag('h1', ["class" => "badges-points mb-2 $badgedisable"]);
                    $context = context_system::instance();
                    if ($userhours < $setmaxhours) {
                        if($set->id % 2 == 0){
                            $output .= '<img src="./pix/silver_trophy.gif" alt="goldtrophy" class="activatebadge">';
                        }
                        else if($set->id % 3 == 0){
                            $output .= '<img src="./pix/bronze_trophy.gif" alt="bronzetrohpy" class="activatebadge">'; 
                        }
                        else{
                            $output .= '<img src="./pix/gold_trophy.gif" alt="silvertrophy" class="activatebadge">'; 
                        }
                    } else {
                        $output .= print_programbadge_image($badge, $context, 'large');
                    }
                    $output .= html_writer::end_tag('h1');
                    $pointinfo = new stdClass();
                    $pointinfo->remaninghours = ($setmaxhours >= $userhours) ? ($setmaxhours - $userhours) : $userhours;
                    $pointinfo->badgename = !empty($badge->badgename) ? $badge->badgename : $set->name;
                    $message = ($userhours >= $setmaxhours) ? 'badgeachived' : 'badgeprogresshours';
                    $status = get_string($message, 'local_learningpointsystem', $pointinfo);
                    $output .= html_writer::tag('p', $status, ["class" => "instruction-badges"]);
                    // $output .= html_writer::tag('hr', '');
                    $pointformating = display_formating_points($point);
                    $displaydata = get_string('pointearn', 'local_learningpointsystem', $pointformating);
                    $output .= html_writer::tag('p', $displaydata, ["class" => "text-center point-earned"]);
                } else {
                    $userminutes = set_usercompleted_hours($set, $userid);
                    $userhours = hours_formating($userminutes);
                    $displayhours = get_formatted_learninghours($set, $userhours);
                    $badgedisable = ($userhours >= $setmaxhours) ? '' : 'badgedisable';
                    $output .= html_writer::start_tag('h1', ["class" => "badges-points mb-2 $badgedisable"]);
                    $context = context_system::instance();
                    if ($userhours < $setmaxhours) {
                        if($set->id % 2 == 0){
                            $output .= '<img src="./pix/silver_trophy.gif" alt="goldtrophy" class="activatebadge">';
                        }
                        else if($set->id % 3 == 0){
                            $output .= '<img src="./pix/bronze_trophy.gif" alt="bronzetrohpy" class="activatebadge">'; 
                        }
                        else{
                            $output .= '<img src="./pix/gold_trophy.gif" alt="silvertrophy" class="activatebadge">'; 
                        }
                    } else {
                        $output .= print_programbadge_image($badge, $context, 'large');
                    }
                    $output .= html_writer::end_tag('h1');
                    $message = ($userhours >= $setmaxhours) ? 'badgeachived' : 'badgeprogresshours';
                    $pointinfo = new stdClass();
                    $pointinfo->remaninghours = ($setmaxhours >= $userhours) ? ($setmaxhours - $userhours) : $userhours;
                    $pointinfo->badgename = !empty($badge->badgename) ? $badge->badgename : $set->name;
                    $status = get_string($message, 'local_learningpointsystem', $pointinfo);
                    $output .= html_writer::tag('p', $status, ["class" => "instruction-badges"]);
                    $output .= html_writer::tag('hr', '');
                    $displaydata = get_string('hoursearn', 'local_learningpointsystem', $displayhours);
                    $output .= html_writer::tag('p', $displaydata, ["class" => "text-center point-earned"]);
                }
            } else {
                $output .= html_writer::start_tag('h1', ["class" => "badges-points mb-2 notconfig"]);
                if($set->id % 2 == 0){
                    $output .= '<img src="./pix/silver_trophy.gif" alt="goldtrophy" class="activatebadge">';
                }
                else if($set->id % 3 == 0){
                    $output .= '<img src="./pix/bronze_trophy.gif" alt="bronzetrohpy" class="activatebadge">'; 
                }
                else{
                    $output .= '<img src="./pix/gold_trophy.gif" alt="silvertrophy" class="activatebadge">'; 
                }
                $output .= html_writer::end_tag('h1');
                $output .= html_writer::tag('div', "Badges not assigned",
                           ['class' => 'alert alert-warning my-5 badges_not_assigned']);
            }
            $output .= html_writer::end_div();
            $output .= html_writer::end_div();
        }
        $output .= html_writer::end_div();
        return $output;
    }
    /**
     * set courses
     */
    public function set_courses($setinfo, $rules, $setmaxhours, $userhours, $userid, $subsetflage = false) {
        global $DB, $USER;
        $output = '';

        $subsetname = $subsetflage ? html_writer::tag("h4", $setinfo->name, ["class" => "sub-set-title mt-3 mb-1"]) : '';
        $output .= $subsetname;
        foreach ($rules as $rule) {
            if (enrol_selfenrol_available($rule->course) ||
                is_enrolled(context_course::instance($rule->course), $USER->id, '', true) || is_siteadmin()) {
                $courseinfo = get_course($rule->course);
                $output .= html_writer::start_div("card mt-2");
                $output .= html_writer::start_div("card-header", ["id" => "heading" . $rule->id]);
                $output .= html_writer::start_div("row align-items-center");
                $output .= html_writer::start_div("col-6");
                $output .= html_writer::tag('h5', '<i class="fa fa-chevron-circle-right mr-1"
                           aria-hidden="true"></i> <i class="fa fa-chevron-circle-down mr-1" aria-hidden="true"></i>' .
                           $courseinfo->fullname, ["class" => "course-name", "data-toggle" => "collapse",
                           "data-target" => "#collapse" . $rule->id, "aria-expanded" => "false", "aria-controls" =>
                           "collapse" . $rule->id]);
                $output .= html_writer::end_div();
                $coursecontext = context_course::instance($rule->course);
                if (is_enrolled($coursecontext, $userid)) {
                    $coursehours = get_coursehours($setinfo->program, $rule, $userid);
                    $userhours = convert_minute_into_hours($coursehours->hours);
                    $output .= html_writer::div($userhours, 'col-3');
                    $output .= html_writer::start_div('col-3');
                    if ($coursehours->status) {
                        $output .= html_writer::tag('i', '', ['class' => 'fa fa-check-square-o', "aria-hidden" => "true"]);
                    } else {
                        $output .= html_writer::tag('i', '', ['class' => 'fa fa-square-o', "aria-hidden" => "true"]);
                    }
                    $output .= html_writer::end_div();
                    $output .= html_writer::end_div();
                    $output .= html_writer::end_div();
                    $output .= html_writer::start_div('collapse', ["id" => "collapse" . $rule->id,
                               'aria-labelledby' => "heading" . $rule->id, "data-parent" => "#setaccordion"]);
                    $output .= html_writer::div($this->get_activites($rule, $rule->course, $userid), "card-body");
                    $output .= html_writer::end_div();
                } else {
                    $output .= html_writer::div('', 'col-2 text-center');
                    $output .= html_writer::div('', 'col-2 text-center');
                    $output .= html_writer::end_div();
                    $output .= html_writer::end_div();
                    $output .= html_writer::start_div('collapse', ["id" => "collapse" .
                               $rule->id, 'aria-labelledby' => "heading" . $rule->id, "data-parent" => "#setaccordion"]);
                    $url = new moodle_url('/course/view.php', ['id' => $rule->course]);
                    $manulenrol = (is_siteadmin()) ? get_string('manualenrole', 'local_learningpointsystem') .
                                  ' ' . html_writer::link($url, "Click here", ['target' => '_blank']) :
                                  get_string('manualenrole', 'local_learningpointsystem');
                    $selfenrol = get_string('selfenrolment', 'local_learningpointsystem') .
                                 ' ' . html_writer::link($url, "Click here");
                    $enrol = (!$self = enrol_selfenrol_available($rule->course)) ? $manulenrol : $selfenrol;
                    $enrolmessage = html_writer::div($enrol, "alert alert-info text-center");
                    $output .= html_writer::div($enrolmessage, "card-body");
                    $output .= html_writer::end_div();
                }
                $output .= html_writer::end_div();
            }
        }
        return $output;
    }

    /**
     * display Team user learning hours
     */
    public function display_team_learninghours($table, $enrolledtemauser, $program, $page) {
        global $DB;
        if ($enrolledtemauser) {
            foreach ($enrolledtemauser as $team) {
                $userinfo = $DB->get_record('user', ['id' => $team->userid],
                            'Concat(firstname, " " ,lastname)  fullname, idnumber, id');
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
                    $cell->attributes = ['userid' => $team->userid, 'program' => $team->program, 'idnumber' =>
                                        $userinfo->idnumber, 'class' => 'haschild'];
                    $cell1 = new html_table_cell();
                    $cell1->id = 'user_' . $team->userid . '_' . $program;
                    $cell1->attributes = ['class' => 'child-ajax'];
                    $cell1->colspan = $totalsets + 4;
                    $data1[] = $cell1;
                }
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = $userinfo->idnumber;
                $cell->style = 'width: 6%';
                $data[] = $cell;
                $status = program_completion_status($team->program, $team->userid);
                $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' :
                          '<i class="fa fa-times" aria-hidden="true"></i>';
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
                $url = new moodle_url('/local/learningpointsystem/teamuser.php', ['programid' => $team->program,
                       'userid' => $team->userid]);
                $completedhours = display_hours_minutes($totalcompletedhours);
                $cell = new html_table_cell();
                $cell->style = 'width: 6%';
                $cell->text = $completedhours;
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = html_writer::link($url, 'Details', ['target' => '_blank']);
                $cell->style = 'width: 6%';
                $data[] = $cell;
                $row->cells = $data;
                $table->data[] = $row;
                if (user_have_team($userinfo)) {
                    $row1->cells = $data1;
                    $table->data[] = $row1;
                }
            }
        }
        return $table;
    }

    /**
     * display Team user learning hours / Learning point
     */
    public function display_team_learningpoint($table, $enrolledtemauser, $programid, $page) {
        global $DB;
        if ($enrolledtemauser) {
            $pagedarray = array_chunk($enrolledtemauser, 15, true);
            $enrolledtemauser = $pagedarray[$page];
            foreach ($enrolledtemauser as $userid) {
                $userinfo = $DB->get_record('user', ['id' => $userid], 'Concat(firstname, " " ,lastname)
                            fullname, idnumber, id');
                $data = [];
                $data1 = [];
                $row = new html_table_row();
                $row1 = new html_table_row();
                $cell = new html_table_cell();
                $cell->text = '<span class="teamlevel tlevel-0">' . $userinfo->fullname . '</span>';
                $cell->style = 'width: 28%';
                $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
                $totalsets = count($sets) * 2;
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = $userinfo->idnumber;
                $cell->style = 'width: 6%';
                $data[] = $cell;
                $status = program_completion_status($programid, $userid);
                $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' :
                          '<i class="fa fa-times" aria-hidden="true"></i>';
                $cell = new html_table_cell();
                $cell->text = $status;
                $cell->style = 'width: 6%';
                $data[] = $cell;
                $setwidth = 48 / $totalsets;
                $totalcompleted = 0;
                foreach ($sets as $set) {
                    $userset = $DB->get_record('program_set_completion', ['setid' => $set->id, 'userid' => $userid]);
                    if (empty($userset)) {
                        $userscore = get_set_score($set, $userid);
                    } else if (empty($userset->score)) {
                        $userscore = get_set_score($set, $userid);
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
                $url = new moodle_url('/local/learningpointsystem/teamuser.php', ['programid' => $programid,
                       'userid' => $userid]);
                $completedhours = display_hours_minutes($totalcompleted);
                $cell = new html_table_cell();
                $cell->style = 'width: 6%';
                $cell->text = $completedhours;
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = html_writer::link($url, 'Details', ['target' => '_blank']);
                $cell->style = 'width: 6%';
                $data[] = $cell;
                $row->cells = $data;
                $table->data[] = $row;
                if (user_have_team($userinfo)) {
                    $row1->cells = $data1;
                    $table->data[] = $row1;
                }
            }
        }
        return $table;
    }
    /**
     * display is IS report for user
     */
    public function display_team_coursereport($table, $enrolledtemauser, $programid, $page) {
        global $DB, $CFG;
        if ($enrolledtemauser) {
            $pagedarray = array_chunk($enrolledtemauser, 15, true);
            $enrolledtemauser = $pagedarray[$page];
            foreach ($enrolledtemauser as $userid) {
                $userinfo = $DB->get_record('user', ['id' => $userid], 'Concat(firstname, " " ,lastname)
                            fullname, idnumber, id');
                $data = [];
                $data1 = [];
                $row = new html_table_row();
                $row1 = new html_table_row();
                $cell = new html_table_cell();
                $cell->text = '<span class="teamlevel tlevel-0">' . $userinfo->fullname . '</span>';
                $cell->style = 'width: 20%';
                $sets = $DB->get_records('program_setisreportconfig', ['programid' => $programid, 'active' => 1]);
                $totalsets = count($sets) * 2;
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = $userinfo->idnumber;
                $cell->style = 'width: 15%';
                $data[] = $cell;
                if (!empty($totalsets) && $totalsets > 0) {
                    $setwidth = 60 / $totalsets;
                } else {
                    $setwidth = 0;
                }
                foreach ($sets as $set) {
                    $cell = new html_table_cell();
                    $cell->text = check_user_enrol_or_not($set->setid, $set->courseid, $userinfo->id);
                    $width = $setwidth;
                    $cell->style = "width: $width%";
                    $data[] = $cell;
                }
                $row->cells = $data;
                $table->data[] = $row;
                if (user_have_team($userinfo)) {
                    $row1->cells = $data1;
                    $table->data[] = $row1;
                }
            }
        }
        return $table;
    }
     /**
      * display is IS report for admin
      */
    public function progarm_users_isreport($table, $programusers, $program, $page) {
        global $DB;
        if ($programusers) {
            foreach ($programusers as $users) {
                $userinfo = $DB->get_record('user', ['id' => $users->userid], 'Concat(firstname, " " ,lastname)
                            fullname, idnumber, id');
                $data = [];
                $row = new html_table_row();
                $cell = new html_table_cell();
                $cell->text = '<span >' . $userinfo->fullname . '</span>';
                $cell->style = 'width: 16%';
                $sets = $DB->get_records('program_setisreportconfig', ['programid' => $program, 'active' => 1]);
                $totalsets = count($sets) * 2;
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = $userinfo->idnumber;
                $cell->style = 'width: 15%';
                $data[] = $cell;
                if (!empty($totalsets) && $totalsets > 0) {
                    $setwidth = 60 / $totalsets;
                } else {
                    $setwidth = 0;
                }
                foreach ($sets as $set) {
                    $cell = new html_table_cell();
                    $cell->text = check_user_enrol_or_not($set->setid, $set->courseid, $userinfo->id);
                    $width = $setwidth;
                    $cell->style = "width: $width%";
                    $data[] = $cell;
                }
                $row->cells = $data;
                $table->data[] = $row;
            }
        }
        return $table;
    }
    /**
     * display button of team download
     */
    public function display_teamdowndoad_button($programid) {
        global $DB, $USER;
        if (user_have_team($USER)) {
            list($filename, $furl) = get_program_doc_url($programid, $USER->id, 'team_report');
            $url = new moodle_url('/local/learningpointsystem/myteamprogress.php', ['programid' => $programid,
                   'download' => SELECTED_TEAM_DOWNLOAD]);
            echo '<form action="' . $url . '" method="post" id="teamdownload">';
            $buttonname = isset($filename) ? 'Downloading Latest Report...' : 'Report Downloading...';
            $status = !empty($filename) ? explode('_', $filename) : [];
            if ($DB->record_exists('program_teamuser_report', ['programid' => $programid,
                'userid' => $USER->id, 'status' => 0, 'downloadtype' => SELECTED_TEAM_DOWNLOAD])) {
                $filename = isset($filename) ? $filename . ' (older)' : $filename;
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::link('#', $buttonname, ['class' => 'btn btn-secondary disabled']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                if (!empty($filename)) {
                    echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                    html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
                }
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else if (!empty($filename)) {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                     html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            }
            echo html_writer::end_tag('form');
        }
        if (user_have_team($USER)) {
            list($zipfile, $zipurl) = get_program_doc_url($USER->id, $USER->id, 'allprogramteam_report');
            $allurl = new moodle_url('/local/learningpointsystem/myteamprogress.php',
                      ['programid' => $programid, 'download' => FULL_TEAM_DOWNLOAD]);
            echo '<form action="' . $allurl . '" method="post" id="teamdownload">';
            $buttonname = isset($zipfile) ? 'Downloading Latest Report...' : 'Report Downloading...';
            $status = explode('_', $zipfile);
            if ($DB->record_exists('program_teamuser_report', ['userid' => $USER->id,
                'status' => 0, 'downloadtype' => FULL_TEAM_DOWNLOAD])) {
                $zipfile = isset($zipfile) ? $zipfile . ' (older)' : $zipfile;
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::link('#', $buttonname, ['class' => 'btn btn-secondary disabled']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                if (!empty($zipfile)) {
                    echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                    html_writer::link($zipurl, $zipfile), ['class' => ' mt-2 report-dlink']);
                }
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else if (!empty($zipfile)) {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download All Training']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                     html_writer::link($zipurl, $zipfile), ['class' => ' mt-2 report-dlink']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download All Training']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            }
            echo html_writer::end_tag('form');
        }
    }
    /**
     * display team download report
     */
    public function display_teamdowndoad_isreport_button($programid) {
        global $DB, $USER;
        if (user_have_team($USER)) {
            list($filename, $furl) = get_program_doc_url($programid, $USER->id, 'team_is_report');
            $url = new moodle_url('/local/learningpointsystem/myteamisreport.php',
                   ['programid' => $programid, 'download' => SELECTED_TEAM_DOWNLOAD]);
            echo '<form action="' . $url . '" method="post" id="teamdownload">';
            $buttonname = isset($filename) ? 'Downloading Latest Report...' : 'Report Downloading...';
            $status = !empty($filename) ? explode('_', $filename) : [];
            if ($DB->record_exists('program_teamuser_is_report', ['programid' => $programid,
                'userid' => $USER->id, 'status' => 0, 'downloadtype' => SELECTED_TEAM_DOWNLOAD])) {
                $filename = isset($filename) ? $filename . ' (older)' : $filename;
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::link('#', $buttonname, ['class' => 'btn btn-secondary disabled']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                if (!empty($filename)) {
                    echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                    html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
                }
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else if (!empty($filename)) {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                     html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            }
            echo html_writer::end_tag('form');
        }
        if (user_have_team($USER)) {
            list($zipfile, $zipurl) = get_program_doc_url($USER->id, $USER->id, 'allprogramteam_isreport');
            $allurl = new moodle_url('/local/learningpointsystem/myteamisreport.php',
                      ['programid' => $programid, 'download' => FULL_TEAM_DOWNLOAD]);
            echo '<form action="' . $allurl . '" method="post" id="teamdownload">';
            $buttonname = isset($zipfile) ? 'Downloading Latest Report...' : 'Report Downloading...';
            $status = explode('_', $zipfile);
            if ($DB->record_exists('program_teamuser_is_report', ['programid' => $programid,
                'userid' => $USER->id, 'status' => 0, 'downloadtype' => FULL_TEAM_DOWNLOAD])) {
                $zipfile = isset($zipfile) ? $zipfile . ' (older)' : $zipfile;
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::link('#', $buttonname, ['class' => 'btn btn-secondary disabled']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                if (!empty($zipfile)) {
                    echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                    html_writer::link($zipurl, $zipfile), ['class' => ' mt-2 report-dlink']);
                }
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else if (!empty($zipfile)) {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download All Training']);
                echo html_writer::end_div();
                echo html_writer::start_div('col-md-8');
                echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                     html_writer::link($zipurl, $zipfile), ['class' => ' mt-2 report-dlink']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            } else {
                echo html_writer::start_div('form-group row fitem mt-4');
                echo html_writer::start_div('col-md-4 text-right');
                echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                     'class' => 'btn btn-secondary', 'value' => 'Download All Training']);
                echo html_writer::end_div();
                echo html_writer::end_div();
            }
            echo html_writer::end_tag('form');
        }
    }

    /**
     * Display user report
     */
    public function program_report_display($programusers, $programid, $page, $perpage) {
        global $USER, $DB, $CFG;
        \core\session\manager::write_close();
        $out = '';
        if ($programusers->totalusers == 0) {
            return html_writer::div(get_string('nothingtodisplay', 'local_learningpointsystem'), 'alert alert-info mt-3');
        }
        $table = new html_table();
        if (is_learningpointenable($programid)) {
            $table->head = [get_string('fullname', 'local_learningpointsystem'),
                           get_string('pfnumber', 'local_learningpointsystem'),
                           get_string('status', 'local_learningpointsystem')];
            $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
            $headspan = [0, 0, 0];
            $headdata = ['', '', ''];
            $totalhours = 0;
            foreach ($sets as $set) {
                $table->head[] = $set->name;
                $headspan[] = 2;
                $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
                if ($points && isset($points->learninghours) && isset($points->learningpoint)) {
                    $hoursdisplay = display_formatting_hours($points->learninghours);
                    $headdata[] =  get_string('learninghours', 'local_learningpointsystem') . ' (' . $hoursdisplay . ')';
                    $pointdata = explode('.', $points->learningpoint);
                    $pointdisplay = ($pointdata[1] > 0) ? $points->learningpoint : $pointdata[0];
                    $headdata[] =  get_string('point', 'local_learningpointsystem') . ' (' . $pointdisplay . ')';
                    $totalhours += $points->learninghours;
                } else {
                    $headdata[] = '<b>'.get_string('learninghours', 'local_learningpointsystem').' (0)</b>';
                    $headdata[] = '<b>'.get_string('point', 'local_learningpointsystem').' (0)</b>';
                }
            }
            $headdata[] = '';
            $tottalhoursview = display_formatting_hours($totalhours);
            $table->head[] = get_string('totallearninghours', 'local_learningpointsystem') . '(' . $tottalhoursview . ')';
            $table->attributes = ['class' => 'table'];

            $table->headspan = $headspan;
            $table->data[] = $headdata;
            $this->progarm_users_learningpoint($table, $programusers->users, $programid, $page);
        } else {
            $table->head = [get_string('fullname', 'local_learningpointsystem'),
                           get_string('pfnumber', 'local_learningpointsystem'),
                           get_string('status', 'local_learningpointsystem')];
            $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
            $totalhours = 0;
            foreach ($sets as $set) {
                $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
                $learninghours = 0;
                if ($points && isset($points->learninghours)) {
                    $learninghours = $points->learninghours;
                }
                $hoursdisplay = display_formatting_hours($learninghours);
                $table->head[] = $set->name . ' (hours)(' . $hoursdisplay . ')';
                $totalhours += $learninghours;
            }
            $table->head[] = get_string('totallearninghours', 'local_learningpointsystem') . '(' . $totalhours . ')';
            $table->attributes = ['class' => 'table'];
            $this->progarm_users_learninghours($table, $programusers->users, $programid, $page);
        }
        $out .= html_writer::start_tag('div', ['class' => 'db-program-progress no-overflow p-3']);
                    // $out .= '   <div class="circle circle1"></div>
                    //     <div class="circle circle2"></div>
                    //     <div class="circle circle3"></div>
                    //     <div class="circle circle4"></div>';
        $out .= html_writer::tag('p', get_string('noofparticipantscount', 'local_learningpointsystem',
                $programusers->totalusers), ['class' => 'mt-2 text-right mb-2']);
        $out .= html_writer::table($table);
        $out .= html_writer::end_tag('div');
        $url = new moodle_url('/local/learningpointsystem/programusers.php', ['page' => $page, 'program' => $programid]);
        $out .= $this->output->paging_bar($programusers->totalusers, $page, $perpage, $url);
        return $out;
    }

    /**
     * display Team user learning hours / Learning point
     */
    public function progarm_users_learningpoint($table, $programusers, $program, $page, $lastactivity = null) {
        global $DB;
        if ($programusers) {
            foreach ($programusers as $users) {
                $userinfo = $DB->get_record('user', ['id' => $users->userid],
                            'Concat(firstname, " " ,lastname)  fullname, idnumber, id');
                $data = [];
                $row = new html_table_row();
                $cell = new html_table_cell();
                $cell->text = '<span >' . $userinfo->fullname . '</span>';
                $cell->style = 'width: 16%';
                $sets = $DB->get_records('program_set', ['program' => $program, 'parentsetidentity' => 0]);
                $totalsets = count($sets) * 2;
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = $userinfo->idnumber;
                $cell->style = 'width: 7%';
                $data[] = $cell;
                $status = program_completion_status($program, $users->userid);
                $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' :
                          '<i class="fa fa-times" aria-hidden="true"></i>';
                $cell = new html_table_cell();
                $cell->text = $status;
                $cell->style = 'width: 7%';
                $data[] = $cell;
                if (!empty($totalsets) && $totalsets > 0) {
                    $setwidth = 60 / $totalsets;
                } else {
                    $setwidth = 0;
                }
                $totalcompleted = 0;
                foreach ($sets as $set) {
                    $userset = $DB->get_record('program_set_completion', ['setid' => $set->id, 'userid' => $users->userid]);
                    if (empty($userset)) {
                        $userscore = get_set_score($set, $users->userid);
                    } else if (empty($userset->score)) {
                        $userscore = get_set_score($set, $users->userid);
                    } else {
                        $userscore = json_decode($userset->score);
                    }
                    $userhours = 0;
                    if (isset($userscore->hours)) {
                        $userhours = $userscore->hours;
                    }
                    $totalcompleted += $userhours;
                    $cell = new html_table_cell();
                    $displayuserhours = hours_formating($userhours);
                    $completedhours = $displayuserhours;
                    $cell->text = $completedhours;
                    $width = $setwidth;
                    $cell->style = "width: $width%";
                    $data[] = $cell;
                    // User point display.
                    $earnedpoint = 0;
                    if (isset($userscore->point) && isset($userscore->point->earnedpoint)) {
                        $earnedpoint = $userscore->point->earnedpoint;
                    }
                    $cell = new html_table_cell();
                    $cell->text = $earnedpoint;
                    $cell->style = "width: $width%";
                    $data[] = $cell;
                }
                $displayuserhours = hours_formating($totalcompleted);
                $completedhours = $displayuserhours;
                $width = $lastactivity ? "5%" : "10%";
                $cell = new html_table_cell();
                $cell->style = "width: $width";
                $cell->text = $completedhours;
                $data[] = $cell;
                if ($lastactivity) {
                    $cell = new html_table_cell();
                    $cell->style = "width: $width";
                    $time = $users->lastactivitytime ? userdate($users->lastactivitytime,
                            get_string('strtimeformat', 'local_learningpointsystem')) : '-';
                    $cell->text = $time;
                    $data[] = $cell;
                }
                $row->cells = $data;
                $table->data[] = $row;
            }
        }
        return $table;
    }

    /**
     * display Team user learning hours
     */
    public function progarm_users_learninghours($table, $programusers, $program, $page, $lastactivity = null) {
        global $DB;
        if ($programusers) {
            foreach ($programusers as $users) {
                $userinfo = $DB->get_record('user', ['id' => $users->userid],
                            'Concat(firstname, " " ,lastname)  fullname, idnumber, id');
                $data = [];
                $row = new html_table_row();
                $cell = new html_table_cell();
                $cell->text = '<span >' . $userinfo->fullname . '</span>';
                $cell->style = 'width: 16%';
                $sets = $DB->get_records('program_set', ['program' => $program, 'parentsetidentity' => 0]);
                $totalsets = count($sets) * 2;
                $data[] = $cell;
                $cell = new html_table_cell();
                $cell->text = $userinfo->idnumber;
                $cell->style = 'width: 7%';
                $data[] = $cell;
                $status = program_completion_status($program, $users->userid);
                $status = $status ? '<i class="fa fa-check" aria-hidden="true"></i>' :
                          '<i class="fa fa-times" aria-hidden="true"></i>';
                $cell = new html_table_cell();
                $cell->text = $status;
                $cell->style = 'width: 7%';
                $data[] = $cell;
                if (!empty($totalsets) && $totalsets > 0) {
                    $setwidth = 60 / $totalsets;
                } else {
                    $setwidth = 0;
                }
                $totalcompleted = 0;
                foreach ($sets as $set) {
                    $userset = $DB->get_record('program_set_completion', ['setid' => $set->id, 'userid' => $users->userid]);
                    if (empty($userset)) {
                        $userscore = '';
                        $userminutes = set_usercompleted_hours($set, $users->userid);
                        $totalcompleted += $userminutes;
                        $userscore = display_hours_minutes($userminutes);
                    } else if (empty($userset->score)) {
                        $userscore = new stdClass();
                        $userminutes = set_usercompleted_hours($set, $users->userid);
                        $totalcompleted += $userminutes;
                        $userscore = display_hours_minutes($userminutes);
                        ;
                    } else {
                        $userscore = json_decode($userset->score);
                        $totalcompleted += $userscore->completedhours;
                        $userscore = display_hours_minutes($userscore->completedhours);
                    }
                    $cell = new html_table_cell();
                    $completedhours = $userscore;
                    $cell->text = $completedhours;
                    $width = $setwidth;
                    $cell->style = "width: $width%";
                    $data[] = $cell;
                }
                $url = new moodle_url('/local/learningpointsystem/dashboard.php', ['programid' => $program,
                       'userid' => $users->userid]);
                $learninghours = display_hours_minutes($totalcompleted);
                $programhours = $learninghours;
                $width = $lastactivity ? "5%" : "10%";
                $cell = new html_table_cell();
                $cell->style = "width: $width";
                $cell->text = $programhours;
                $data[] = $cell;
                if ($lastactivity) {
                    $cell = new html_table_cell();
                    $cell->style = "width: $width";
                    $time = $users->lastactivitytime ? userdate($users->lastactivitytime,
                            get_string('strtimeformat', 'local_learningpointsystem')) : '-';
                    $cell->text = $time;
                    $data[] = $cell;
                }
                $row->cells = $data;
                $table->data[] = $row;
            }
        }
        return $table;
    }

    /**
     * Show filter for program report
     */
    public function program_reprot_filter($programid) {
        $output = "";
        $output .= html_writer::start_div('form-inline form-group justify-content-center');
        $output .= html_writer::start_div("row");
        $output .= html_writer::start_div("form-group col-xs-6 mx-2");
        $output .= html_writer::label('PF number', "pfnumber", true, ['class' => "sr-only"]);
        $output .= html_writer::tag('input', '', ["type" => "search", "class" => "form-control",
                   "placeholder" => "PF number", 'id' => 'pfnumber']);
        $output .= html_writer::end_div();
        $output .= html_writer::start_div("form-group col-xs-6 mx-2");
        $output .= html_writer::label('fullname', "userfullname", true, ['class' => "sr-only"]);
        $output .= html_writer::tag('input', '', ["type" => "search", "class" => "form-control",
                   "placeholder" => "Full Name", 'id' => "userfullname"]);
        $output .= html_writer::end_div();
        $output .= html_writer::tag('input', '', ["type" => "hidden", 'id' => "program", 'programid' => $programid]);
        $output .= html_writer::end_div();
        $output .= html_writer::end_div();
        echo $output;
    }
    /**
     * download buttons
     */
    public function download_buttons($baseurl) {
        $out = "";
        $out .= '<form action="' . $baseurl . '" method="post" id="teamdownload">';
        $out .= html_writer::start_div('col-md-4 text-right');
        $out .= html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                'class' => 'btn btn-secondary', 'value' => 'Download']);
        $out .= html_writer::end_div();
        $out .= html_writer::end_tag('form');
        return $out;
    }
    /**
     * display download button
     */
    public function display_downdoad_button($programid, $downloadtype) {
        global $DB, $USER;
        $itemid = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? $programid : $USER->id;
        $filearea = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? 'programuser_report' : 'allprogramreport';
        list($filename, $furl) = get_program_doc_url($itemid, $USER->id, $filearea);
        $url = new moodle_url('/local/learningpointsystem/programusers.php',
               ['program' => $programid, 'download' => $downloadtype]);
        echo '<form action="' . $url . '" method="post" id="programuserdownload">';
        $buttonname = isset($filename) ? 'Downloading Latest Report...' : 'Report Downloading...';
        $status = !empty($filename) ? explode('_', $filename) : [];
        $downloadbutton = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? 'Download' : 'Download All Training ';
        if ($DB->record_exists('program_user_report', ['programid' => $programid,
            'userid' => $USER->id, 'status' => 0, 'downloadtype' => $downloadtype])) {
            $filename = isset($filename) ? $filename . ' (older)' : $filename;
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::link('#', $buttonname, ['class' => 'btn btn-secondary disabled']);
            echo html_writer::end_div();
            echo html_writer::start_div('col-md-8');
            if (!empty($filename)) {
                echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
            }
            echo html_writer::end_div();
            echo html_writer::end_div();
        } else if (!empty($filename)) {
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                 'class' => 'btn btn-secondary', 'value' => $downloadbutton]);
            echo html_writer::end_div();
            echo html_writer::start_div('col-md-8');
            echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                 html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
            echo html_writer::end_div();
            echo html_writer::end_div();
        } else {
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                 'class' => 'btn btn-secondary', 'value' => $downloadbutton]);
            echo html_writer::end_div();
            echo html_writer::end_div();
        }
        echo html_writer::end_tag('form');
    }
    /**
     * IS report download button
     */
    public function display_downdoad_isreport_button($programid, $downloadtype) {
        global $DB, $USER;
        $itemid = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? $programid : $USER->id;
        $filearea = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? 'programuser_isreport' : 'allprogramisreport';
        list($filename, $furl) = get_program_doc_url($itemid, $USER->id, $filearea);
        $url = new moodle_url('/local/learningpointsystem/usersisreport.php',
               ['program' => $programid, 'download' => $downloadtype]);
        echo '<form action="' . $url . '" method="post" id="programuserdownload">';
        $buttonname = isset($filename) ? 'Downloading Latest Report...' : 'Report Downloading...';
        $status = !empty($filename) ? explode('_', $filename) : [];
        $downloadbutton = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? 'Download' : 'Download All Training ';
        if ($DB->record_exists('program_user_is_report', ['programid' => $programid,
            'userid' => $USER->id, 'status' => 0, 'downloadtype' => $downloadtype])) {
            $filename = isset($filename) ? $filename . ' (older)' : $filename;
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::link('#', $buttonname, ['class' => 'btn btn-secondary disabled']);
            echo html_writer::end_div();
            echo html_writer::start_div('col-md-8');
            if (!empty($filename)) {
                echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
            }
            echo html_writer::end_div();
            echo html_writer::end_div();
        } else if (!empty($filename)) {
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                 'class' => 'btn btn-secondary', 'value' => $downloadbutton]);
            echo html_writer::end_div();
            echo html_writer::start_div('col-md-8');
            echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                 html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
            echo html_writer::end_div();
            echo html_writer::end_div();
        } else {
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                 'class' => 'btn btn-secondary', 'value' => $downloadbutton]);
            echo html_writer::end_div();
            echo html_writer::end_div();
        }
        echo html_writer::end_tag('form');
    }
    /**
     * user head data
     */
    public function userheaddata($page, $gettask = 0) {
        global $DB, $CFG;
        $perpage = 15;
        $sn = ($perpage * $page);
        $rec = dashboard($sn, $perpage);
        /**
         * display task
         */
        function display_task() {
                global $DB, $CFG;
            if ($taskdata = $DB->get_records('task_adhoc', ['component' => 'quick_userhead_sync'])) {
                echo html_writer::div('<b>UI Sync</b>', 'alert alert-danger');
                $arraydata = [];
                foreach ($taskdata as $data) {
                    $arr = json_decode($data->customdata);
                    $arraydata[] = $arr->userheadidnumber;
                }
                $taskresult = array_unique($arraydata);
                foreach ($taskresult as $data) {
                    echo html_writer::div('Head Pf Number: <b>' . $data . '</b> is syncing...', 'alert alert-primary');
                }
            }
            if ($taskdata = $DB->get_records('task_adhoc', ['component' => 'current_userheadsync_task'])) {
                echo html_writer::div('<b>Auto Sync</b>', 'alert alert-danger');
                $arraydata = [];
                foreach ($taskdata as $data) {
                    $arr = json_decode($data->customdata);
                    $arraydata[] = $arr->userheadidnumber;
                }
                $taskresult = array_unique($arraydata);
                foreach ($taskresult as $data) {
                    echo html_writer::div('Head Pf Number: <b>' . $data . '</b> is syncing... ' , 'alert alert-primary');
                }
            }
            echo "<a  class='btn btn-dark float-center' href=" . $CFG->wwwroot .
                 '/local/learningpointsystem/userheadsync.php' . "> Back</a>";
        }
        if ($gettask == 1) {
            display_task();
        } else {
            if (empty($rec)) {
                $insert = '';
                $insert .= html_writer::div(get_string('notfound', 'local_learningpointsystem'), 'alert alert-danger');
                $insert .= html_writer::end_tag('a');
                echo $insert;
                display_task();
            } else {
                $result = '';
                $totalrecords = totalrecords($sn, $perpage);
                echo html_writer::div('<b>Total Records: ' . $totalrecords . '</b>', 'alert alert-secondary');
                $table = new html_table();
                $table->head = [
                    get_string('select', 'local_learningpointsystem'),
                    get_string('headfullname', 'local_learningpointsystem'),
                    get_string('headpfnumber', 'local_learningpointsystem'),
                    get_string('usersidnumber', 'local_learningpointsystem'),
                    get_string('action', 'local_learningpointsystem'),
                ];
                foreach ($rec as $records) {
                    $sn++;
                    $id = $records->id;
                    $username = $DB->get_record('user', ['id' => $records->userhead]);
                    $useridsdata = $DB->get_records('users_updatedhead_records', ['userheadidnumber' =>
                                   $records->userheadidnumber, 'updated' => '0']);
                    $useridnumber = [];
                    foreach ($useridsdata as $rs) {
                        $useridnumber[] = $DB->get_record('user', ['id' => $rs->userid])->idnumber;
                    }
                    $useridnumber = implode(", ", array_unique($useridnumber));
                    $fullname = ("$username->firstname $username->lastname");
                    $userheadidnumber = $records->userheadidnumber;
                    if ($records->updated == 1) {
                        $updatestatus = 'Updated';
                    } else {
                        $updatestatus = 'Not Updated';
                    }
                    $checkbox = html_writer::empty_tag('input', ['class' => "single-checkbox",
                                'type' => 'checkbox', 'name' => 'select[]', 'value' => $id]);
                    $valdiv = html_writer::empty_tag('div', ['class' => "checkval_$userheadidnumber", "$updatestatus"]);
                    $valdiv = html_writer::div("$updatestatus", "checkval_$userheadidnumber",
                              ['id' => "checkval_$userheadidnumber"]);
                    $table->data[] = [$checkbox, $fullname, $userheadidnumber, $useridnumber, $valdiv];
                }

                $url = new moodle_url('userheadsync.php');
                $result .= html_writer::start_tag('form', ['class' => 'frm-submit-headsync',
                           'action' => "#", 'method' => "POST"]);
                $result .= html_writer::table($table);
                $result .= html_writer::empty_tag('input', ['type' => 'submit', 'name' => 'submit',
                           'class' => 'btn btn-dark submitbtn', 'value' => 'User Head Sync']);
                $result .= "<a  class='btn btn-dark float-right' href=" . $CFG->wwwroot .
                           '/local/learningpointsystem/userheadsync.php?gettask=1' . "> Running Task</a>";
                $result .= html_writer::end_tag('form');
                $result .= $this->output->paging_bar($totalrecords, $page, $perpage, $url);
                $result .= html_writer::tag('div', get_string('discription', 'local_learningpointsystem'),
                           ['attrib' => 'value', 'class' => 'fdescription']);
                echo $result;
            }
        }
    }


    /**
     * Display user report
     */
    public function program_activelearners_display($programusers, $programid, $page, $perpage) {
        global $USER, $DB, $CFG;
        \core\session\manager::write_close();
        $out = '';
        if ($programusers->totalusers == 0) {
            return html_writer::div(get_string('nothingtodisplay', 'local_learningpointsystem'), 'alert alert-info mt-3');
        }
        $table = new html_table();
        if (is_learningpointenable($programid)) {
            $table->head = [get_string('fullname', 'local_learningpointsystem'),
                           get_string('pfnumber', 'local_learningpointsystem'),
                           get_string('status', 'local_learningpointsystem')];
            $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
            $headspan = [0, 0, 0];
            $headdata = ['', '', ''];
            $totalhours = 0;
            foreach ($sets as $set) {
                $table->head[] = $set->name;
                $headspan[] = 2;
                $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
                if ($points) {
                    $hoursdisplay = display_formatting_hours($points->learninghours);
                    $headdata[] = '<b>'.get_string('learninghours', 'local_learningpointsystem').' ('.$hoursdisplay.')</b>';

                    $pointdata = explode('.', (string) $points->learningpoint);
                    $pointdisplay = (!empty($pointdata[1]) && $pointdata[1] > 0) ? $points->learningpoint : $pointdata[0];
                    $headdata[] = '<b>'.get_string('point', 'local_learningpointsystem').' ('.$pointdisplay.')</b>';

                    $totalhours += $points->learninghours;
                } else {
                    $headdata[] = '<b>'.get_string('learninghours', 'local_learningpointsystem').' (0)</b>';
                    $headdata[] = '<b>'.get_string('point', 'local_learningpointsystem').' (0)</b>';
                }
            }
            $headdata[] = '';
            $tottalhoursview = display_formatting_hours($totalhours);
            $table->head[] = get_string('totallearninghours', 'local_learningpointsystem').'('.$tottalhoursview.')';
            $table->head[] = get_string('completionstime', 'local_learningpointsystem');
            $table->attributes = ['class' => 'table'];

            $table->headspan = $headspan;
            $table->data[] = $headdata;
            $this->progarm_users_learningpoint($table, $programusers->users, $programid, $page, true);
        } else {
            $table->head = [get_string('fullname', 'local_learningpointsystem'),
                           get_string('pfnumber', 'local_learningpointsystem'),
                           get_string('status', 'local_learningpointsystem')];
            $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
            $totalhours = 0;
            foreach ($sets as $set) {
                $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
                $hoursdisplay = display_formatting_hours($points->learninghours);
                $table->head[] = $set->name.' (hours)('.$hoursdisplay.')';
                $totalhours += $points->learninghours;
            }
            $table->head[] = get_string('totallearninghours', 'local_learningpointsystem').'('.$totalhours.')';
            $table->head[] = get_string('completionstime', 'local_learningpointsystem');
            $table->attributes = ['class' => 'table'];
            $this->progarm_users_learninghours($table, $programusers->users, $programid, $page, true);
        }
        $out .= html_writer::start_tag('div', ['class' => 'db-program-progress no-overflow p-3']);
                    // $out .= '   <div class="circle circle1"></div>
                    //     <div class="circle circle2"></div>
                    //     <div class="circle circle3"></div>
                    //     <div class="circle circle4"></div>';
        $out .= html_writer::tag('p', get_string('noofparticipantscount', 'local_learningpointsystem',
                $programusers->totalusers), ['class' => 'text-right mb-2 mt-3']);
        $out .= html_writer::table($table);
        $out .= html_writer::end_tag('div');
        $url = new moodle_url('/local/learningpointsystem/trainingactivelearners.php',
               ['page' => $page, 'program' => $programid]);
        $out .= $this->output->paging_bar($programusers->totalusers, $page, $perpage, $url);
        return $out;
    }
    /**
     * Display all active learners on system level
     */
    public function display_all_activelearner($activelearners, $page, $perpage) {
        global $DB;
        if (empty($activelearners->users)) {
            return html_writer::div(get_string('nothingtodisplay', 'local_learningpointsystem'), 'alert alert-info mt-3');
        }
        $out = '';
        
        $table = new html_table();
        $table->head = [];
        $table->head[] = get_string('pfnumber', 'local_learningpointsystem');
        $table->head[] = get_string('fullname', 'local_learningpointsystem');
        $table->head[] = get_string('learninghours', 'local_learningpointsystem');
        $table->head[] = get_string('completionstime', 'local_learningpointsystem');
        $table->attributes = ['class' => 'table'];
        $users = $activelearners->users;
        foreach ($users as $user) {
            $data = [];
            $data[] = $user->idnumber;
            $data[] = fullname($user);
            $data[] = display_hours_minutes($user->totalhours);
            $data[] = userdate($user->lastactivitytime, get_string('strtimeformat', 'local_learningpointsystem'));
            $table->data[] = $data;
        }
        $out .= html_writer::start_tag('div', ['class' => 'db-program-progress no-overflow p-3']);
                    // $out .= '   <div class="circle circle1"></div>
                    //     <div class="circle circle2"></div>
                    //     <div class="circle circle3"></div>
                    //     <div class="circle circle4"></div>';
        $out .= html_writer::tag('p', get_string('noofparticipantscount', 'local_learningpointsystem',
                $activelearners->totalusers), ['class' => ' text-right my-2']);
        $out .= html_writer::table($table);
        $out .= html_writer::end_tag('div');
        $url = new moodle_url('/local/learningpointsystem/activelearners.php', ['page' => $page]);
        $out .= $this->output->paging_bar($activelearners->totalusers, $page, $perpage, $url);
        return $out;
    }
    /**
     *  Training learner button
     */
    public function training_learner_downdoad_button($programid, $downloadtype) {
        global $DB, $USER;
        $itemid = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? $programid : $USER->id;
        $filearea = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? 'learner_report' : 'alllearnersreport';
        list($filename, $furl) = get_program_doc_url($itemid, $USER->id, $filearea);
        $url = new moodle_url('/local/learningpointsystem/trainingactivelearners.php',
               ['program' => $programid, 'download' => $downloadtype]);
        echo '<form action="' . $url . '" method="post" id="programuserdownload">';
        $buttonname = isset($filename) ? 'Downloading Latest Report...' : 'Report Downloading...';
        $status = !empty($filename) ? explode('_', $filename) : [];
        $downloadbutton = ($downloadtype == SELECTED_TEAM_DOWNLOAD) ? 'Download' : 'Download All Training ';
        if ($DB->record_exists('program_learner_report', ['programid' => $programid,
            'userid' => $USER->id, 'status' => 0, 'downloadtype' => $downloadtype])) {
            $filename = isset($filename) ? $filename . ' (older)' : $filename;
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::link('#', $buttonname, ['class' => 'btn btn-secondary disabled']);
            echo html_writer::end_div();
            echo html_writer::start_div('col-md-8');
            if (!empty($filename)) {
                echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
            }
            echo html_writer::end_div();
            echo html_writer::end_div();
        } else if (!empty($filename)) {
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                 'class' => 'btn btn-secondary', 'value' => $downloadbutton]);
            echo html_writer::end_div();
            echo html_writer::start_div('col-md-8');
            echo html_writer::tag('p', get_string('instruction', 'local_pointsystem') .
                 html_writer::link($furl, $filename), ['class' => ' mt-2 report-dlink']);
            echo html_writer::end_div();
            echo html_writer::end_div();
        } else {
            echo html_writer::start_div('form-group row fitem mt-4');
            echo html_writer::start_div('col-md-4 text-right');
            echo html_writer::tag('input', "", ['type' => 'submit', 'id' => 'download',
                 'class' => 'btn btn-secondary', 'value' => $downloadbutton]);
            echo html_writer::end_div();
            echo html_writer::end_div();
        }
        echo html_writer::end_tag('form');
    }

}
