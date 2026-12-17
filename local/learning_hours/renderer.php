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
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @author     Deependra Kumar Singh (deependra.singh@ballisticlearning.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * renderer
 */
class local_learning_hours_renderer extends plugin_renderer_base {
    /**
     * Dispaly learning hours setup for years
     */
    public function learning_hours($data) {
        global $DB;
         $table = new html_table();
         $table->head = [get_string('sino', 'local_learning_hours'), get_string('name'), 'Programs',
         get_string('description', 'local_learning_hours'),
              get_string('configlearninghours', 'local_learning_hours'), get_string('action')];
         $i = 0;
         foreach ($data as $lhs) {
             ++$i;
             $row = [];
             $row[] = $i;
             $row[] = $lhs->name;
             if (!empty($lhs->programid)) {
                 $row[] = get_programname($lhs->programid);
             } else {
                 $row[] = '--';
             }
             $row[] = $lhs->intro;
             $row[] = html_writer::link( new moodle_url('/local/learning_hours/add_activity_hours.php',
             ['id' => $lhs->id]), 'Configure');
             if ($lhs->visible == 1) {
                    $suspend = new moodle_url('/local/learning_hours/index.php', ['hide' => $lhs->id]);
                    $suspended = html_writer::link($suspend, html_writer::empty_tag('img',
                    ['src' => $this->output->image_url('t/hide'), 'alt' => get_string('hide'),
                    'title' => get_string('hide'), 'class' => 'smallicon']));
             } else {
                    $suspend = new moodle_url('/local/learning_hours/index.php', ['show' => $lhs->id]);
                    $suspended = html_writer::link($suspend, html_writer::empty_tag('img',
                    ['src' => $this->output->image_url('t/show'), 'alt' => get_string('show'),
                    'title' => get_string('show'), 'class' => 'smallicon']));
             }
             $dlink = new moodle_url('/local/learning_hours/index.php', ['id' => $lhs->id]);
             $edit = html_writer::link($dlink,  html_writer::empty_tag('img', ['src' => $this->output->image_url('t/edit'),
             'alt' => get_string('edit'), get_string('edit'), 'class' => 'smallicon']));
             $dlink = new moodle_url('/local/learning_hours/index.php', ['delete' => $lhs->id]);
             $delete = html_writer::link($dlink, html_writer::empty_tag('img', ['src' => $this->output->image_url('t/delete'),
             'alt' => get_string('delete'), 'title' => get_string('delete'), 'class' => 'smallicon']));
             $row[] = $suspended.' '.$edit.' '. $delete;
             $table->data[] = $row;
         }
            $out = '';
            $out .= html_writer::start_div('no-overflow');
            $out .= html_writer::table($table);
            $out .= html_writer::end_div();
            echo $out;
    }
    /**
     * Display user learning hours in details
     */
    public function user_learning_hours_display($userid, $learninghoursid) {
        global $DB, $CFG;
        require_once("{$CFG->libdir}/completionlib.php");
        $learninghours = 0;
        $hours = '<table class="table learning-hour-table"><thead><tr>
                    <th scope="col">'.get_string("learninghourslist", "local_learning_hours").'</th>
                    <th scope="col">' . user_learning_hours($userid, $learninghoursid) . '</th>
                    </tr></thead><tbody>';
        $courses = $DB->get_records('learning_hours_activities', ['learninghoursid' => $learninghoursid]);
        foreach ($courses as $course) {
            $context = CONTEXT_COURSE::instance($course->courseid);
            if (is_enrolled($context, $userid)) {
                $courseinfo = get_course($course->courseid);
                $completion = new \completion_info($courseinfo);
                // First, let's make sure completion is enabled.
                if (!$completion->is_enabled()) {
                    return null;
                }
                // Get the number of modules that support completion.
                $modules = $completion->get_activities();
                // Get the number of modules that have been completed.
                $completed = 0;
                $activityhours = json_decode($course->activities_hours);
                $userlearninghours  = course_learning_hours($courseinfo->id, $userid, $learninghoursid);
                if ($userlearninghours > 0) {
                    $hours .= '<tr><td><b>' . $courseinfo->fullname . '</b></td>'
                            . '<td><b>' . $userlearninghours . '</b></td></tr>';
                    foreach ($modules as $module) {
                        $id = $module->id;
                        if (isset($activityhours->$id->enable) && $activityhours->$id->enable) {
                            $data = $completion->get_data($module, false, $userid);
                            if ($data->completionstate == 1) {
                                $hours .= '<tr><td><span class="ml-4 inline-block">' . $module->name . '</span></td>'
                                        . '<td>' . minute_into_hours($activityhours->$id->hours) . '</td></tr>';
                            }
                        }
                    }
                }
            }
        }
        $hours .= '</tbody></table>';
        echo $hours;
    }

    /**
     * Get all user learning hours report
     */
    public function get_all_user_learninghours($learninghoursid, $page, $perpage) {
        global $DB;
        $users = $DB->get_records('user', ['deleted' => 0, 'suspended' => 0], '  lastaccess DESC ', '*',
        $page * $perpage, $perpage);
            $table = new html_table();
            $table->head = [get_string('fullname'), get_string('pfnumber', 'local_learning_hours'),
            get_string('totalhours', 'local_learning_hours'), get_string('action')];
            $table->attributes = ['class' => ''];
            foreach ($users as $user) {
                $row = new html_table_row();
                $data = [];
                $data[] = fullname($user);
                $data[] = $user->idnumber;
                $hours = user_learning_hours($user->id, $learninghoursid);
                $data[] = $hours;
                $url = new moodle_url('/local/learning_hours/mylearninghours.php',
                ['learninghoursid' => $learninghoursid, 'userid' => $user->id]);
                if ($hours > 0) {
                    $data[] = html_writer::link($url, get_string('details', 'local_learning_hours'),
                    ['target' => '_blank']);
                } else {
                      $data[] = '-';
                }
                $row->cells = $data;
                $table->data[] = $row;
            }
            echo html_writer::start_tag('div', ['class' => 'no-overflow myteam-progress']);
            echo html_writer::table($table);
            echo html_writer::end_tag('div');
            $url = new moodle_url('/local/learning_hours/userlearninghours.php', ['learningid' => $learninghoursid]);
            $totaluser = $DB->get_records('user', ['deleted' => 0, 'suspended' => 0]);
            echo $this->output->paging_bar(count($totaluser), $page, 20, $url);
    }
    /**
     * Get all user learning hours report
     */
    public function get_user_team_learninghours($learninghoursid, $userid, $page, $perpage) {
        global $DB;
        $userobj = $DB->get_record('user', ['id' => $userid], 'id, idnumber');
        $teamusers = user_team_memebers($userobj, $page, $perpage);
        $table = new html_table();
        $table->head = [get_string('fullname'), get_string('pfnumber', 'local_learning_hours'),
        get_string('totalhours', 'local_learning_hours'), get_string('action')];
        $table->attributes = ['class' => 'table'];
        foreach ($teamusers as $teamuser) {
            $user = $DB->get_record('user', ['id' => $teamuser->userid, 'deleted' => 0, 'suspended' => 0]);
            $row = new html_table_row();
            $data = [];
            $data1 = [];
            $cell = new html_table_cell();
            $row1 = new html_table_row();
            $cell->text = '<span class="teamlevel tlevel-0">' . fullname($user) . '</span>';
            $cell->style = 'width: 28%';
            if (have_team($user)) {
                $cell->text = '<span class="teamlevel tlevel-0"><i class="fa fa-sitemap" aria-hidden="true"></i>' .
                fullname($user) . '</span>';
                $cell->attributes = ['userid' => $teamuser->userid, 'learninghurs' => $learninghoursid,
                'idnumber' => $user->idnumber, 'class' => 'haschild team'];
                $cell1 = new html_table_cell();
                $cell1->id = 'user_' . $teamuser->userid . '_' . $learninghoursid;
                $cell1->attributes = ['class' => 'child-ajax'];
                $cell1->colspan = 4;
                $data1[] = $cell1;
            }
            $data[] = $cell;
            $data[] = $user->idnumber;
            $hours = user_learning_hours($user->id, $learninghoursid);
            $data[] = $hours;
            $url = new moodle_url('/local/learning_hours/mylearninghours.php',
            ['learninghoursid' => $learninghoursid, 'userid' => $user->id]);
            if ($hours > 0) {
                $data[] = html_writer::link($url, get_string('details', 'local_learning_hours'),
                ['target' => '_blank']);
            } else {
                $data[] = '-';
            }
            $row->cells = $data;
            $table->data[] = $row;
            if (have_team($user)) {
                $row1->cells = $data1;
                $table->data[] = $row1;
            }
        }
        echo html_writer::start_tag('div', ['class' => 'no-overflow myteam-progress']);
        echo html_writer::table($table);
        echo html_writer::end_tag('div');
        $url = new moodle_url('/local/learning_hours/teamlearninghours.php', ['learningid' => $learninghoursid]);
        $teamusercount = user_team_memebers($userobj, 0, 0);
        echo $this->output->paging_bar(count($teamusercount), $page, $perpage, $url);
    }
}
