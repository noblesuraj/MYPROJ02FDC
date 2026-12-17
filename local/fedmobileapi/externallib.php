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

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');
 /**
  * External API functions for the local_fedmobileapi plugin.
  *
  * @package    local_fedmobileapi
  * @author     Rakesh Kumar <rakesh.kumar@ballisticlearning.com>
  * @copyright  2025 Ballistic Learning Pvt Ltd
  * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
  */
class local_fedmobileapi_external extends external_api {

    /**
     * Returns the parameters required for the generate_user_token web service function.
     *
     * This function defines the input parameters that the external function expects.
     * It is used by the web service API to validate and document the inputs.
     *
     * @return external_function_parameters The expected parameters for the web service call.
     */
    public static function generate_user_token_parameters() {
        return new external_function_parameters(
                [
                  'pfnumber' => new external_value(PARAM_INT, 'PF number'),
                ]);
    }

    /**
     * Generates a user token for the given PF number.
     *
     * @param int $pfnumber The PF number of the user.
     * @return string The generated token string.
     * @throws moodle_exception If the user cannot be found or token generation fails.
     */
    public static function generate_user_token(int $pfnumber) {
        global $DB;
        $params = self::validate_parameters(self::generate_user_token_parameters(), ['pfnumber' => $pfnumber]);
        $user = $DB->get_record('user', ['idnumber' => $pfnumber]);

        \core_user::require_active_user($user);
        $userid = $user->id;

        $webservicemanager = new webservice();
        // Check the user is allowed for the service.
        $shortname = 'fed_mobile_api';
        $selectedservice = $webservicemanager->get_external_service_by_shortname($shortname);
        $conditions = [
            'userid' => $userid,
            'externalserviceid' => $selectedservice->id,
        ];

        $tokenexist = $DB->get_record('external_tokens', $conditions);
        if ($tokenexist) {
            if ($tokenexist->validuntil < time()) {
                // Token has expired. Delete that token and generate a new one.
                $DB->delete_records('external_tokens', ['id' => $tokenexist->id]);
                $config = get_config('local_fedmobileapi');
                $days = $config->validuntil_generate_user_token ?? 1;
                $validuntil = time() + ($days * 86400);
                $bltoken = external_generate_token(
                    EXTERNAL_TOKEN_PERMANENT,
                    $selectedservice->id,
                    $user->id,
                    context_system::instance(),
                    $validuntil,
                        ''
                );
            } else {
                // Return the already generated token.
                $validuntil = $tokenexist->validuntil;
                $bltoken = $tokenexist->token;
            }
        } else {
            $validuntil = ((time() + (get_config('local_fedmobileapi')->validuntil_generate_user_token) * 86400) ?? 24 * 60 * 60);
            $bltoken = external_generate_token(
                EXTERNAL_TOKEN_PERMANENT,
                $selectedservice->id,
                $user->id,
                context_system::instance(),
                $validuntil,
                ''
            );
        }
        return ['token' => $bltoken, 'validuntil' => $validuntil];
    }

    /**
     * Returns description of the return value for the generate_user_token function.
     *
     * @return external_single_structure
     */
    public static function generate_user_token_returns() {
        return new external_single_structure(
                [
            'token' => new external_value(PARAM_RAW, 'token of user'),
            'validuntil' => new external_value(PARAM_RAW, 'validuntil time of token'),
                ]
        );
    }

    // Get user points.
    /**
     * Returns description of parameters for get_user_points().
     *
     * @return external_function_parameters
     */
    public static function get_user_points_parameters() {
        return new external_function_parameters(
                [
                  'pfnumber' => new external_value(PARAM_INT, 'PF number'),
                ]);
    }

    /**
     * Retrieves the user points for a given PF number.
     *
     * @param int $pfnumber PF number of the user.
     * @return int User points.
     */
    public static function get_user_points(int $pfnumber) {

        global $DB, $CFG, $USER;
        require_once("$CFG->dirroot/local/learningpointsystem/lib.php");
        require_once("$CFG->dirroot/local/learningpointsystem/classes/program.class.php");
        $params = self::validate_parameters(self::generate_user_token_parameters(), ['pfnumber' => $pfnumber]);
        $user = $DB->get_record('user', ['idnumber' => $pfnumber]);
        \core_user::require_active_user($user);
        $context = context_system::instance();
        self::validate_context($context);

        if (empty($USER->idnumber) || empty($user->idnumber)) {
            throw new moodle_exception('pfnumbernotvalid', 'local_fedmobileapi');
        }
        if ($USER->idnumber != $user->idnumber) {
            throw new moodle_exception('usernotmatch', 'local_fedmobileapi');
        }
        /**
         * Retrieves all point records for a given user.
         *
         * @param int $userid The ID of the user.
         * @return array Array of point records.
         */
        function get_user_point_records($userid) {
            global $DB;
            $user = $DB->get_record('user', ['id' => $userid]);
            $userprograms = get_user_program_dropdown($userid);

            $userobjectabc = [];
            foreach ($userprograms as $userprogramid => $userprograms) {
                $setclass = new program_set(null, $userprogramid);
                $sets = $setclass->get_program_sets();

                $userobject = new \stdClass();
                $userobject->pfnumber = $user->idnumber;
                $userobject->userprogramid = $userprogramid;
                $userobject->userprogramidname = $userprograms;

                $geruserobject = [];
                foreach ($sets as $set) {
                    $userminutes = set_usercompleted_hours($set, $userid);
                    $setmaxhours = get_max_learninghours($set);

                    $object = new \stdClass();
                    $object->name = $set->name;
                    $object->programid = $set->program;
                    $object->total_hours = display_formatting_hours($setmaxhours);
                    $object->completed_hours = hours_formating($userminutes);

                    $userhours = hours_formating($userminutes);
                    $badges = $DB->get_field(
                        'program_badges',
                        'badgename',
                        [
                            'programid' => $set->program,
                            'setid' => $set->id,
                        ]
                    );

                    $badgesname = !empty($badges) ? $badges : $set->name;
                    $a = new stdClass();
                    $a->remaininghours = ($setmaxhours >= $userhours) ? ($setmaxhours - $userhours) : $userhours;
                    $a->badgename = $badgesname;
                    $message = ($userhours >= $setmaxhours) ? 'setcompleted' : 'setprogress';
                    $status = get_string($message, 'local_learningpointsystem', $a);

                    if (is_learningpointenable($set->program)) {
                        $point = get_set_points($set, $userhours);
                        $displaydata = display_formating_points($point);
                    } else {
                        $displaydata = get_formatted_learninghours($set, $userhours);
                    }

                    $object->points_scored = $displaydata->earnedpoint . '/' . $displaydata->maxpoint;
                    $object->status = $status;
                    $object->instruction = $set->instruction;

                    $geruserobject[] = (array) $object;
                }

                $userobject->getprogram = $geruserobject;

                if (empty($userobject)) {
                    throw new moodle_exception('recordnotavailible', 'local_fedmobileapi');
                }

                $userobjectabc[] = $userobject;
            } /// edn foreach

            return $userobjectabc;
        }

        return get_user_point_records($USER->id);
    }

    /**
     * Returns description of the return values for get_user_points().
     *
     * @return external_single_structure
     */
    public static function get_user_points_returns() {
        return new external_multiple_structure(
                new external_single_structure(
                        [
                    'pfnumber' => new external_value(PARAM_INT, 'pfnumber'),
                    'userprogramid' => new external_value(PARAM_INT, 'userprogramid'),
                    'userprogramidname' => new external_value(PARAM_RAW, 'userprogramidname'),
                    'getprogram' => new external_multiple_structure(
                            new external_single_structure(
                                    [
                                'name' => new external_value(PARAM_RAW, 'name'),
                                'programid' => new external_value(PARAM_RAW, 'programid'),
                                'total_hours' => new external_value(PARAM_RAW, 'total_hours'),
                                'completed_hours' => new external_value(PARAM_RAW, 'completed_hours'),
                                'points_scored' => new external_value(PARAM_RAW, 'points_scored'),
                                'status' => new external_value(PARAM_RAW, 'status'),
                                'instruction' => new external_value(PARAM_RAW, 'instruction'),
                                    ], 'getprogram'
                            ), 'List of getprogram status'
                    ),
                        ])
        );
    }

}
