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
 * External local_pointsystem API
 *
 * @package    local_pointsystem
 * @since      Moodle 3.5
 * @copyright  2018 Sumit Negi
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die;

require_once("$CFG->libdir/externallib.php");
require_once("$CFG->dirroot/user/externallib.php");
/**
 * web service
 */
class local_pointsystem_external extends external_api {
    /**
     * get activities params
     */
    public static function get_activities_parameters() {
        return new external_function_parameters(
                [
            'courseids' => new external_value(PARAM_SEQUENCE, 'courseids'),
            'setid' => new external_value(PARAM_ALPHANUMEXT, 'setid'),
                ]
        );
    }
    /**
     * get activities
     */
    public static function get_activities($courses, $setid) {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->libdir . '/completionlib.php');
        $params = self::validate_parameters(self::get_activities_parameters(), [
                    'courseids' => $course,
                    'setid' => $setid,
        ]);
        $courses = explode(',', $courses);
        $setinfo = $DB->get_record('local_training_set', ['set_identity' => $setid], 'id');
        $existingcourse = $DB->get_records('local_training_rule_set', ['setid' => $setinfo->id]);
        $newarray = [];
        foreach ($existingcourse as $test) {
            $newarray[] = $test->course;
        }
        $courses = array_merge($newarray, $courses);
        $courses = array_reverse(array_unique($courses));
        $activities = [];
        foreach ($courses as $course) {
            if (!$course) {
                return [['id' => 0, 'name' => get_string('all')]];
            }
            $course = $DB->get_record('course', ['id' => $course], '*', MUST_EXIST);
            $completion = new completion_info($course);
            $cmactivities = $completion->get_activities();
            $totalactivities = count($cmactivities);
            if ($totalactivities) {
                $activities[$course->id]['setcourseid'] = $course->id;
                $activities[$course->id]['course'] = $course->fullname;
                $activities[$course->id]['totalitems'] = range(1, $totalactivities);
                if ($cmactivities) {

                    foreach ($cmactivities as $activity) {
                        $tempobj = new stdClass();

                        $tempobj->instance = $activity->instance;
                        $tempobj->modname = $activity->modname;
                        $tempobj->name = $activity->name;
                        $tempobj->courseid = $course->id;
                        $tempobj->cmid = $activity->id;
                        $activities[$course->id]['activities'][] = $tempobj;
                    }
                }
            }
        }

        if ($activities) {

            $html = '';
            $html .= '<input type="hidden" name="trainingsets[]" value=' . $setid . '>';
            foreach ($activities as $courseid => $courseactvities) {
                $courseactvities = (object) $courseactvities;
                $setcourseinfo = $DB->get_record('local_training_rule_set', ['setid' => $setinfo->id, 'course' => $courseid]);
                $html .= html_writer::start_tag('div', ['class' => 'course_actvitiy_container',
                'id' => 'container-'.$setid.'-'.$courseid]);
                $html .= html_writer::start_tag('div', ['class' => 'course-box']);
                $deletecoursebox = '<a href="#" remove-set-course ="container-'.$setid.'-'.$courseid.'
                "  title= "'.get_string('removecourse', 'local_pointsystem').'
                " class="removesetcourse text-danger"><i class="fa fa-times" aria-hidden="true"></i></a>';
                $html .= html_writer::tag('h5', $courseactvities->course.''.$deletecoursebox, ['class' => 'course-box-title']);
                $html .= html_writer::start_tag('div', ['class' => 'row']);
                $html .= html_writer::start_tag('div', ['class' => 'col-4']);
                $totalactivies = range(1, count($courseactvities->activities));
                if ($totalactivies) {
                    if ($total = count($courseactvities->activities)) {
                        $html .= "<input type='hidden' value=$total name=set[$setid][totalactivities][$courseid] />";
                    }
                    $html .= '<label>Select any: </label>';
                    $html .= "<select name='set[$setid][any][$courseid]' class='numberofactivityitems'
                    course-set = '$setid#$courseid'>";
                    $html .= "<option value=''>" . get_string("select") . "</option>";
                    foreach ($totalactivies as $value) {
                        $selected = '';
                        if ($setcourseinfo->complete_any == $value) {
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
                $html .= html_writer::start_tag('ul', ['class' => 'activitiesitemslist',
                'set-id' => $setid, 'course-set' => $setid.'#'.$courseid]);
                $disabled = '';
                if ($setcourseinfo->complete_any) {
                    $disabled = 'disabled="disabled"';
                }
                $html .= html_writer::start_tag('li');
                $html .= "<input type='checkbox' $disabled set-id='$setid' class='checkall'
                course-set='$setid#$courseid' />&nbsp;".get_string('all');
                $html .= html_writer::end_tag('li');
                $completedactivites = $setcourseinfo->complete_activities ? explode(',', $setcourseinfo->complete_activities) : 0;
                foreach ($courseactvities->activities as $activity) {
                    $checked = '';
                    if (is_array($completedactivites) && in_array($activity->cmid, $completedactivites)) {
                        $checked = "checked='checked'";
                    }
                    $html .= '<input type="hidden" value=' . $activity->cmid . ' name=set[' . $setid . ']
                    [allactivities][' . $activity->courseid . '][]/>';
                    $html .= html_writer::start_tag('li');
                    $html .= "<input type='checkbox' $disabled $checked class = 'activityitem-$setid'
                    name='set[$setid][activities][$activity->courseid][]' value='$activity->cmid' > &nbsp;";
                    $html .= $activity->name;
                    $html .= html_writer::end_tag('li');
                }
                $html .= html_writer::end_tag('ul');
                $html .= html_writer::end_tag('div');
                $html .= html_writer::end_tag('div');
                $html .= html_writer::end_tag('div');
                $html .= html_writer::start_tag('div', ['class' => 'text-center mt-3 mb-3']);
                $html .= '<select class="btn btn-secondary dropdown-toggle"  name=set[' . $setid . ']
                [courseconditionbtw_' . $courseid . ']">';
                if ($setcourseinfo->cousecondition == 1) {
                    $html .= '<option value="1" selected>AND</option><option value="0" >OR</option></select>';
                } else if ($setcourseinfo->cousecondition == 0) {
                    $html .= '<option value="1" >AND</option><option value="0" selected>OR</option></select>';
                }
                $html .= html_writer::end_tag('div');
                $html .= html_writer::end_tag('div');
            }
        }

        return $html;
    }
    /**
     * get activities return
     */
    public static function get_activities_returns() {
        $data = new external_single_structure([
            'html' => new external_value(PARAM_RAW, 'html'),
        ]);
    }

}
