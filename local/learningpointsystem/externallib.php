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
 * @copyright 2018 sumit negi
 */

defined('MOODLE_INTERNAL') || die;

require_once("$CFG->libdir/externallib.php");
require_once("$CFG->dirroot/user/externallib.php");
use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use core\output\html_writer;
/**
 * web services
 */
class local_learningpointsystem_external extends external_api {
    /**
     * Describes the parameters for the get_activities external function.
     *
     * @return external_function_parameters List of parameters: courseids, setid, and subsetid.
     */
    public static function get_activities_parameters() {
        return new external_function_parameters(
                [
            'courseids' => new external_value(PARAM_SEQUENCE, 'courseids'),
            'setid' => new external_value(PARAM_ALPHANUMEXT, 'setid'),
            'subsetid' => new external_value(PARAM_ALPHANUMEXT, 'subsetid'),
                ]
        );
    }
    /**
     * Retrieves activities for the given courses, set ID, and subset ID.
     *
     * @param string $courses Comma-separated list of course IDs.
     * @param string $setid The set ID (alphanumeric).
     * @param string $subsetid The subset ID (alphanumeric).
     * @return array List of activities based on the input parameters.
     * @throws invalid_parameter_exception If parameters are invalid.
     */
    public static function get_activities($courses, $setid, $subsetid) {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->libdir . '/completionlib.php');
        $params = self::validate_parameters(self::get_activities_parameters(), [
                    'courseids' => $course,
                    'setid' => $setid,
                    'subsetid' => $subsetid,
        ]);
        $courses = explode(',', $courses);
        $setid = $subsetid != 0 ? $subsetid : $setid;
        $setinfo = $DB->get_record('program_set', ['set_identity' => $setid], 'id');
        $existingcourse = $DB->get_records('program_rule_set', ['setid' => $setinfo->id]);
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
            foreach ($activities as $courseid => $courseactvities) {
                $courseactvities = (object) $courseactvities;
                $setcourseinfo = $DB->get_record('program_rule_set', ['setid' => $setinfo->id, 'course' => $courseid]);
                $html .= html_writer::start_tag('div',
                         ['class' => 'course-actvitiy-box mt-2', 'id' => 'container-'.$setid.'-'.$courseid]);
                $html .= html_writer::start_tag('div', ['class' => 'course-box']);
                $deletecoursebox = '<a href="#" remove-set-course ="container-'.$setid.'-'.$courseid.'"
                                    title= "'.get_string('removecourse', 'local_learningpointsystem').'"
                                    class="removesetcourse text-danger"><i class="fa fa-times" aria-hidden="true"></i></a>';
                $html .= html_writer::tag('h5', $courseactvities->course.''.$deletecoursebox, ['class' => 'course-box-title']);
                $html .= html_writer::start_tag('div', ['class' => 'row']);
                $html .= html_writer::start_tag('div', ['class' => 'col-4']);
                $totalactivies = range(1, count($courseactvities->activities));
                if ($totalactivies) {
                    if ($total = count($courseactvities->activities)) {
                        $html .= "<input type='hidden' value=$total name=set[$setid][totalactivities][$courseid] />";
                    }
                    $html .= '<label>Select any: </label>';
                    $html .= "<select name='set[$setid][any][$courseid]'
                             class='numberofactivityitems' course-set = '$setid#$courseid'>";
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
                $html .= html_writer::tag('h5', get_string("or", "local_learningpointsystem"));
                $html .= html_writer::end_tag('div');
                $html .= html_writer::start_tag('div', ['class' => 'col-6']);
                $html .= html_writer::start_tag('ul',
                         ['class' => 'activitiesitemslist', 'set-id' => $setid, 'course-set' => $setid.'#'.$courseid]);
                $disabled = '';
                if ($setcourseinfo->complete_any) {
                    $disabled = 'disabled="disabled"';
                }
                $html .= html_writer::start_tag('li');
                $html .= "<input type='checkbox' $disabled set-id='$setid'
                         class='checkall' course-set='$setid#$courseid' />&nbsp;".get_string('all');
                $html .= html_writer::end_tag('li');
                $completedactivites = $setcourseinfo->complete_activities ? explode(',', $setcourseinfo->complete_activities) : 0;
                foreach ($courseactvities->activities as $activity) {
                    $checked = '';
                    if (is_array($completedactivites) && in_array($activity->cmid, $completedactivites)) {
                        $checked = "checked='checked'";
                    }
                    $html .= '<input type="hidden" value=' . $activity->cmid .
                            ' name=set[' . $setid . '][allactivities][' . $activity->courseid . '][]/>';
                    $html .= html_writer::start_tag('li');
                    $html .= "<input type='checkbox' $disabled $checked
                             class = 'activityitem-$setid' name='set[$setid][activities][$activity->courseid][]'
                             value='$activity->cmid' > &nbsp;";
                    $html .= $activity->name;
                    $html .= html_writer::end_tag('li');
                }
                $html .= html_writer::end_tag('ul');
                $html .= html_writer::end_tag('div');
                $html .= html_writer::end_tag('div');
                $html .= html_writer::end_tag('div');
                $html .= html_writer::end_tag('div');
            }
        }

        return $html;
    }
    /**
     * Returns the structure of the data returned by the get_activities function.
     *
     * @return external_single_structure The structure containing the HTML content.
     */
    public static function get_activities_returns() {
        $data = new external_single_structure([
            'html' => new external_value(PARAM_RAW, 'html'),
        ]);
    }
    /**
     * Function parameters of Get Program User
     */
    public static function get_program_users_parameters() {
        return new external_function_parameters(
            [
                 'programid' => new external_value(PARAM_INT, 'Program id'),
                 'search' => new external_value(PARAM_RAW, 'query'),
                 'searchanywhere' => new external_value(PARAM_BOOL, 'find a match anywhere, or only at the beginning'),
                 'page' => new external_value(PARAM_INT, 'Page number'),
                 'perpage' => new external_value(PARAM_INT, 'Number per page'),
            ]
        );
    }
    /**
     * Function Get Program User
     */
    public static function get_program_users($programid, $search, $searchanywhere, $page, $perpage) {
        global $PAGE, $DB, $CFG;
        require_once($CFG->dirroot . '/local/learningpointsystem/locallib.php');
        require_once($CFG->dirroot.'/user/lib.php');
        $context = context_system::instance();
        $PAGE->set_context($context);
        $params = self::validate_parameters(
                        self::get_program_users_parameters(), [
                                    'programid' => $programid,
                                    'search' => $search,
                                    'searchanywhere' => $searchanywhere,
                                    'page' => $page,
                                    'perpage' => $perpage,
                        ]
        );

        $users = get_program_users($params['programid'],
                                  $params['search'],
                                  $params['searchanywhere'],
                                  $params['page'],
                                  $params['perpage']);
        $results = [];
        // Add also extra user fields.
        $requiredfields = array_merge(
                ['id', 'fullname', 'profileimageurl', 'profileimageurlsmall'],
                \core_user\fields::for_identity($context)->get_required_fields()
        );
        foreach ($users['users'] as $id => $user) {
            // Note: We pass the course here to validate that the current user can at least view user details in this course.
            // The user we are looking at is not in this course yet though - but we only fetch the minimal set of
            // user records, and the user has been validated to have course:enrolreview in this course. Otherwise
            // there is no way to find users who aren't in the course in order to enrol them.
            if ($userdetails = user_get_user_details($user, null, $requiredfields)) {
                $results[] = $userdetails;
            }
        }
        return $results;
    }

    /**
     * Returns description of method result value
     *
     * @return external_description
     */
    public static function get_program_users_returns() {
        return new external_multiple_structure(
            new external_single_structure(
                [
                     'id' => new external_value(core\user::get_property_type('id'), 'ID of the user'),
                     'username' => new external_value(core\user::get_property_type('username'), 'The username', VALUE_OPTIONAL),
                     'firstname' => new external_value(core\user::get_property_type('firstname'),
                                    'The first name(s) of the user', VALUE_OPTIONAL),
                     'lastname' => new external_value(core\user::get_property_type('lastname'),
                                    'The family name of the user', VALUE_OPTIONAL),
                     'fullname' => new external_value(core\user::get_property_type('firstname'), 'The fullname of the user'),
                     'email' => new external_value(core\user::get_property_type('email'),
                                    'An email address - allow email as root@localhost', VALUE_OPTIONAL),
                     'address' => new external_value(core\user::get_property_type('address'), 'Postal address', VALUE_OPTIONAL),
                     'idnumber'    => new external_value(PARAM_RAW,
                                    'An arbitrary ID code number perhaps from the institution', VALUE_OPTIONAL),
                ]
            )
        );
    }
    /**
     * Describes the parameters for the get_program_report external function.
     *
     * @return external_function_parameters List of input parameters: pfnumber, fullname, programid, and page.
     */
    public static function get_program_report_parameters() {
        return new external_function_parameters(
            [
                'pfnumber' => new external_value(PARAM_RAW, 'pfnumber'),
                'fullname' => new external_value(PARAM_RAW, 'fullname'),
                'programid' => new external_value(PARAM_INT, 'programid'),
                'page' => new external_value(PARAM_INT, 'page'),
            ]
        );
    }
    /**
     * Retrieves the program report data based on user details and program ID.
     *
     * @param string $pfnumber The PF number of the user.
     * @param string $fullname The full name of the user.
     * @param int $programid The ID of the program.
     * @param int $page The page number for pagination.
     * @return array The program report data, typically includes rendered HTML or structured data.
     * @throws invalid_parameter_exception If parameters are invalid.
     */
    public static function get_program_report($pfnumber, $fullname, $programid, $page) {
        global $DB, $CFG, $PAGE;
        require_once($CFG->dirroot . '/local/learningpointsystem/classes/program.class.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');

        $params = self::validate_parameters(self::get_program_report_parameters(), [
                    'pfnumber' => $pfnumber,
                    'fullname' => $fullname,
                    'programid' => $programid,
                    'page' => $page,
        ]);
        $context = context_system::instance();
        $PAGE->set_context($context);
        $program = new program_info($params['programid']);
        $where = '';
        if (!empty($params['pfnumber'])) {
            $pfnumber = $params['pfnumber'];
            $where .= " AND u.idnumber LIKE '%".$pfnumber."%'";
        }
        if (!empty($params['fullname'])) {
            $fullname = $params['fullname'];
            $where .= " AND CONCAT(u.firstname,' ',u.lastname)  LIKE  '%".$fullname."%'";
        }
        $programusers = $program->get_program_user($page, 20, $where);
        $programusers = (object) $programusers;
        $renderer = $PAGE->get_renderer('local_learningpointsystem');
        $out = "";
        $out .= $renderer->program_report_display($programusers, $programid, $page, 20);
        $html = [];
        $html['html'] = $out;
        return $html;
    }

    /**
     * Returns description of method result value
     *
     * @return external_description
     */
    public static function get_program_report_returns() {
        return  $data = new external_single_structure([
            'html' => new external_value(PARAM_RAW, 'html'),
        ]);
    }
    /**
     * Describes the parameters for the get_is_report external function.
     *
     * @return external_function_parameters List of input parameters: pfnumber, fullname, programid, and page.
     */
    public static function get_is_report_parameters() {
        return new external_function_parameters(
                [
                    'pfnumber' => new external_value(PARAM_RAW, 'pfnumber'),
                    'fullname' => new external_value(PARAM_RAW, 'fullname'),
                    'programid' => new external_value(PARAM_INT, 'programid'),
                    'page' => new external_value(PARAM_INT, 'page'),
                ]
        );
    }
    /**
     * Retrieves the IS report data based on user details and program ID.
     *
     * @param string $pfnumber The PF number of the user.
     * @param string $fullname The full name of the user.
     * @param int $programid The ID of the program.
     * @param int $page The current page number for pagination.
     * @return array The IS report data, usually including HTML or structured content.
     * @throws invalid_parameter_exception If input parameters are invalid.
     */
    public static function get_is_report($pfnumber, $fullname, $programid, $page) {
        global $DB, $CFG, $PAGE;
        require_once($CFG->dirroot . '/local/learningpointsystem/classes/program.class.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');

        $params = self::validate_parameters(self::get_is_report_parameters(), [
                    'pfnumber' => $pfnumber,
                    'fullname' => $fullname,
                    'programid' => $programid,
                    'page' => $page,
        ]);
        $context = context_system::instance();
        $PAGE->set_context($context);
        $program = new program_info($params['programid']);
        $where = '';
        if (!empty($params['pfnumber'])) {
            $pfnumber = $params['pfnumber'];
            $where .= " AND u.idnumber LIKE '%".$pfnumber."%'";
        }
        if (!empty($params['fullname'])) {
            $fullname = $params['fullname'];
            $where .= " AND CONCAT(u.firstname,' ',u.lastname)  LIKE  '%".$fullname."%'";
        }
        $programusers = $program->get_program_user($page, 20, $where);
        $programusers = (object) $programusers;
        $renderer = $PAGE->get_renderer('local_learningpointsystem');
        $out = "";
        $out .= $renderer->usersisreport_report_display($programusers, $programid, $page, 20);
        $html = [];
        $html['html'] = $out;
        return $html;
    }

    /**
     * Returns description of method result value
     *
     * @return external_description
     */
    public static function get_is_report_returns() {
        return  $data = new external_single_structure([
            'html' => new external_value(PARAM_RAW, 'html'),
        ]);
    }
}
