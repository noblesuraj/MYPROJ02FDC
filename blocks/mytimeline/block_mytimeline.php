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
 * Strings for component 'block_myprofile', language 'en', branch 'MOODLE_45_STABLE'
 *
 * @package    block_mytimeline
 * @copyright  2025 Ballistic Learning Systems
 * @author     Alok Kumar <alok.rai@ballisticlearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class block_mytimeline extends block_base {

    /**
     *
     */
    public function init() {
        $this->title = get_string('pluginname', 'block_mytimeline');
    }

    /**
     *
     * @return string
     */
    public function get_content() {

        if ($this->content !== null) {
            return $this->content;
        }

        if (!isloggedin() || isguestuser()) {
            return '';      // Never useful unless you are logged in as real users.
        }

        return $this->print_timeline_activities();
    }

    /**
     *
     * @return type
     */
    public function print_timeline_activities() {
        global $USER, $DB, $CFG, $OUTPUT;
        require_once($CFG->dirroot . '/question/editlib.php');
        $itemtoshow = $this->config->totalitems ?? 10;
        $this->content = new stdClass();
        $filter = optional_param('filter', 'completed', PARAM_TEXT);
    
        $head_btn = '<div class="mb-4 d-flex justify-content-center py-3">
            <a class="btn btn-header-custom '.($filter=="upcoming"?"active":"").'" href="?filter=upcoming">Upcoming</a>
            <a class="btn btn-header-custom mx-4 '.($filter=="completed"?"active":"").'" href="?filter=completed">Completed</a>
            <a class="btn btn-header-custom '.($filter=="pending"?"active":"").'" href="?filter=pending">Pending</a>
        </div>';

        $this->content->text = '';
        
        if($filter == "pending"){
        $now = time();

        $sql = "SELECT
           DISTINCT cm.id AS coursemoduleid,
            u.id AS userid,
            c.id AS courseid,
            c.fullname AS coursename,
            m.name AS activitytype,
            cm.completionexpected AS completedtime
        FROM {user} u
        JOIN {user_enrolments} ue ON ue.userid = u.id
        JOIN {enrol} e ON e.id = ue.enrolid
        JOIN {course} c ON c.id = e.courseid
        JOIN {course_modules} cm ON cm.course = c.id
        JOIN {modules} m ON m.id = cm.module
        LEFT JOIN {course_modules_completion} cmc
            ON cmc.coursemoduleid = cm.id
            AND cmc.userid = u.id
        WHERE u.id = :userid
        AND cm.deletioninprogress = 0
        AND cm.visible = 1
        AND cm.instance > 0
        AND cm.completionexpected < :completionexpected
        AND cmc.id IS NULL";


        $params = ['userid' => $USER->id,'completionexpected' =>  $now];

        $recentcompletedactivities = $DB->get_records_sql($sql, $params);
        }
        else if ($filter == "upcoming"){

        $now = time();

        $sql = "SELECT
            DISTINCT cm.id AS coursemoduleid,
            u.id AS userid,
            c.id AS courseid,
            c.fullname AS coursename,
            m.name AS activitytype,
            cm.completionexpected AS completedtime
        FROM {user} u
        JOIN {user_enrolments} ue ON ue.userid = u.id
        JOIN {enrol} e ON e.id = ue.enrolid
        JOIN {course} c ON c.id = e.courseid
        JOIN {course_modules} cm ON cm.course = c.id
        JOIN {modules} m ON m.id = cm.module
        LEFT JOIN {course_modules_completion} cmc
            ON cmc.coursemoduleid = cm.id
            AND cmc.userid = u.id
        WHERE u.id = :userid
        AND cm.deletioninprogress = 0
        AND cm.visible = 1
        AND cm.instance > 0
        AND cm.completionexpected > :completionexpected
        AND cmc.id IS NULL;";
        $params = ['userid' => $USER->id,'completionexpected' =>  $now];
        $recentcompletedactivities = $DB->get_records_sql($sql, $params);

        } else{
            $sql = "SELECT cmc.id,cmc.coursemoduleid, c.fullname as coursename, cmc.timemodified as completedtime FROM  "
                . " {course_modules_completion} cmc INNER JOIN {course_modules} cm ON cm.id = cmc.coursemoduleid "
                . "INNER JOIN {user} u ON u.id = cmc.userid "
                . "INNER JOIN {course} c ON c.id = cm.course "
                . "WHERE  u.id = :userid AND cm.instance > 0 AND cmc.completionstate = :completed ORDER BY cmc.timemodified DESC";
        
            $recentcompletedactivities = $DB->get_records_sql($sql, ['userid' => $USER->id, 'completed' =>1]);  
        }

        $activitieslist = [];
        $i = 0;
        $allactivitieslist = [];

        foreach ($recentcompletedactivities as $activity) {

            list($activityinfo, $cminfo) = get_module_from_cmid($activity->coursemoduleid);
            $url = $CFG->wwwroot . '/mod/' . $cminfo->modname . '/view.php?id=' . $cminfo->id;
            if ($activityinfo) {
                $icon = "<img src=\"" . $OUTPUT->image_url('icon', $cminfo->modname) . "\" alt=\"\" />";
                $activitieslist[$i]['icon'] = $icon;
                $activitieslist[$i]['course'] = $activity->coursename;
                $activitieslist[$i]['url'] = $url;
                $activitieslist[$i]['name'] = $activityinfo->name;
                $activitieslist[$i]['time'] = userdate($activity->completedtime);
                $i++;
            }
        }
        if ($activitieslist) {
            $this->content->text = $head_btn.'<hr> <div class="timeline-wrapper"><button class="timeline-content-prev"> <i class="fa fa-solid fa-angle-left"></i> </button><div class="timeline-content">' .
                    $OUTPUT->render_from_template('block_mytimeline/mytimeline', ['activities' => $activitieslist]) . '</div><button class="timeline-content-next"> <i class="fa fa-solid fa-angle-right"></i> </button></div><div class="nav-buttons-block"><button class="timeline-content-prev"> <i class="fa fa-solid fa-angle-left"></i> </button><button class="timeline-content-next"> <i class="fa fa-solid fa-angle-right"></i> </button></div>';
        } else {
            $noactivities = get_string('noactivity', 'block_mytimeline');

             $this->content->text = $head_btn.'<hr> <div class="timeline-wrapper"><button class="timeline-content-prev"> <i class="fa fa-solid fa-angle-left"></i> </button><div class="timeline-content">' .
                    $OUTPUT->render_from_template('block_mytimeline/mytimeline', ['noacitvities' => $noactivities]) . '</div><button class="timeline-content-next"> <i class="fa fa-solid fa-angle-right"></i> </button></div><div class="nav-buttons-block"><button class="timeline-content-prev"> <i class="fa fa-solid fa-angle-left"></i> </button><button class="timeline-content-next"> <i class="fa fa-solid fa-angle-right"></i> </button></div>';
        }
        $this->content->footer = '';
        return $this->content;
    }

    /**
     *
     * @return boolean
     */
    public function instance_allow_config() {
        return true;
    }

    /**
     *
     * @param type $data
     * @param type $nolongerused
     */
    public function instance_config_save($data, $nolongerused = false) {
        global $DB;
        $DB->update_record('block_instances', ['id' => $this->instance->id,
            'configdata' => base64_encode(serialize($data)), 'timemodified' => time()]);
    }

    /**
     * Replace the instance's configuration data with those currently in $this->config;
     */
    public function instance_config_commit($nolongerused = false) {
        global $DB;
        $this->instance_config_save($this->config);
    }

}
