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
 * Local stuff for module status update
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
use local_learningpointsystem\task;
use core\event\user_loggedin;
use core\plugininfo\local;

/**
 * Event observer for Point system.
 */
class local_learningpointsystem_observer {

    /**
     * Triggered when 'course_module_completion_updated' event is triggered.
     *
     * @param \core\event\course_module_completion_updated
     *  $event /var/www/rkumar/public_html/federal/local/learningpointsystem/lib.php
     */
    public static function course_module_completion_review(\core\event\course_module_completion_updated $event) {
        global $DB, $CFG;
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/locallib.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/classes/program.class.php');

        $eventdata = $event->get_record_snapshot('course_modules_completion', $event->objectid);
        $completedtime = $eventdata->timemodified;
        $userid = $event->relateduserid;
        global $USER, $DB;
        $sql = "SELECT p.id, p.name, tenrol.program FROM {program} p "
                . "LEFT JOIN {program_user_enrolment} tenrol ON tenrol.program = p.id "
                . "WhERE tenrol.userid =" . $userid . " AND p.visible =1 "
                . "ORDER BY p.sortorder ASC ";
        $programs = $DB->get_records_sql($sql);
        if ($programs) {
            foreach ($programs as $program) {
                if (is_learningpointenable($program->id)) {
                    program_points_update($program->id, $userid);
                    if (($event->other['completionstate'] == 0) && previously_completed_activity($event, $program->id)) {
                        break;
                    }
                    if ($event->other['completionstate'] == 1) {
                        user_activity_completion($event, $program->id, $completedtime);
                    }
                } else {
                    program_learninghours_update($program->id, $userid);
                    if (($event->other['completionstate'] == 0) && previously_completed_activity($event, $program->id)) {
                        break;
                    }
                    if ($event->other['completionstate'] == 1) {
                        user_activity_completion($event, $program->id, $completedtime);
                    }
                }
            }
        }
        recalculate_user_learninghours($userid); // Calculate user learning hours on system level.
    }

    /**
     * user created function capturing user creation event.
     */
    public static function user_created_data(\core\event\user_created $event) {
        global $CFG, $DB, $USER, $COURSE;
        $data = $event->get_data();
        if (!empty($fieldinfo = $DB->get_record('user_info_field', ['shortname' => 'yourhead'], 'id, shortname'))) {
            if (!empty($yourheadid = $DB->get_record('user_info_data',
             ['fieldid' => $fieldinfo->id, 'userid' => $data['relateduserid']], 'id, data'))) {
                if (!empty($yourheadid->data)){
                if (!empty($yourheaddetails = $DB->get_record('user', ['idnumber' => $yourheadid->data], 'id, idnumber'))) {
                    if ($yourheaddetails->id && $yourheaddetails->idnumber) {
                        // Current _userheadsync adhoc_task start.
                        if ($getuserdata = $DB->get_record('users_updatedhead_records', ['userid' => $data['relateduserid']])) {
                            $adhocgradesync = new task\current_userheadsync_task();
                            // $adhocgradesync->set_blocking(false);
                            $adhocgradesync->set_component('current_userheadsync_task');
                            $adhocgradesync->set_custom_data([
                                'id' => $getuserdata->id,
                                'userid' => $getuserdata->userid,
                                'userhead' => $getuserdata->userhead,
                                'userheadidnumber' => $getuserdata->userheadidnumber,
                                'blocking' => false,
                            ]);
                            \core\task\manager::queue_adhoc_task($adhocgradesync, true);
                        } else {
                            $adhocgradesync = new task\current_userheadsync_task();
                            // $adhocgradesync->set_blocking(false);
                            $adhocgradesync->set_component('current_userheadsync_task');
                            $adhocgradesync->set_custom_data([
                                'userhead' => $yourheaddetails->id,
                                'userheadidnumber' => $yourheaddetails->idnumber,
                                'blocking' => false,
                            ]);
                            \core\task\manager::queue_adhoc_task($adhocgradesync, true);
                        }
                        // Current _userheadsync adhoc_task end.

                        if ($getuserdata = $DB->get_record('users_updatedhead_records',
                            ['userid' => $data['relateduserid'], 'updated' => '0'])) {
                            $userheadupdate = new stdClass;
                            $userheadupdate->id = $getuserdata->id;
                            $userheadupdate->userid = $data['relateduserid'];
                            $userheadupdate->userhead = $yourheaddetails->id;
                            $userheadupdate->userheadidnumber = $yourheaddetails->idnumber;
                            $userheadupdate->timemodified = time();
                            $DB->update_record('users_updatedhead_records', $userheadupdate);
                        } else {
                            $userheadsync = new stdClass;
                            $userheadsync->userid = $data['relateduserid'];
                            $userheadsync->userhead = $yourheaddetails->id;
                            $userheadsync->userheadidnumber = $yourheaddetails->idnumber;
                            $userheadsync->timemodified = time();
                            $userheadsync->timecreated = time();
                            $DB->insert_record('users_updatedhead_records', $userheadsync);
                        }

                    }
                }
            }
            }
        }
    }
    /**
     * Handle user loggedin event.
     * - Destroy all other Moodle sessions for this user.
     * - Revoke corresponding Oracle IDCS sessions asynchronously.
     * - Record the current session in custom table.
     *
     * @param user_loggedin $event
     */
    public static function user_loggedin(\core\event\user_loggedin $event) {
        global $DB, $CFG, $SESSION;

        $userid = $event->userid;
        $current_sessionid = session_id();

        $old_sessions = $DB->get_records_sql(
            'SELECT sessionid, userid, id_token FROM {auth_oauth2_sessions} WHERE userid = :userid',
            ['userid' => $userid]
        );
        $sessions_to_destroy = self::auth_session_to_destroy($userid, $current_sessionid);
        if ($sessions_to_destroy) {
            $issuerid = $DB->get_field('auth_oauth2_linked_login', 'issuerid', ['userid' => $userid]);
            $logouturl = null;
            if ($issuerid) {
                $logouturl = $DB->get_field('oauth2_endpoint', 'url', [
                    'issuerid' => $issuerid,
                    'name' => 'end_session_endpoint'
                ]);
            }

            foreach ($sessions_to_destroy as $old) {
                if ($old === $current_sessionid) {
                    continue;
                }
                if(empty($old_sessions[$old]) || empty($old_sessions[$old]->id_token)) {
                    continue;
                }
                if ($logouturl && !empty($old)) {
                    $params = [
                        'id_token_hint' => $old_sessions[$old]->id_token,
                        'post_logout_redirect_uri' => $CFG->wwwroot . '/login/index.php',
                    ];
                    $finalurl = new \moodle_url($logouturl, $params);
                    $ch = curl_init($finalurl->out(false));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    // Follow redirects
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

                    // Optional: max redirects
                    curl_setopt($ch, CURLOPT_MAXREDIRS, 20);
                    curl_exec($ch);
                }

                $DB->delete_records('auth_oauth2_sessions', ['sessionid' => $old]);
            }
        }

        $record = new \stdClass();
        $record->userid = $userid;
        $record->sessionid = $current_sessionid;
        $record->id_token = $SESSION->id_token ?? '';
        $record->timecreated = time();
        $DB->insert_record('auth_oauth2_sessions', $record);
    }

    /**
     * Terminate other sessions of current user depending
     * on $CFG->limitconcurrentlogins restriction.
     *
     * This is expected to be called right after complete_user_login().
     *
     * NOTE:
     *  * Do not use from SSO auth plugins, this would not work.
     *  * Do not use from web services because they do not have sessions.
     *
     * @param int $userid
     * @param string $sid session id to be always keep, usually the current one
     * @return array of session ids that were destroyed
     */
    public static function auth_session_to_destroy($userid, $sid = null) {
        global $CFG, $DB;

        // NOTE: the $sid parameter is here mainly to allow testing,
        //       in most cases it should be current session id.
        $sessions_to_destroy = [];
        if (isguestuser($userid) or empty($userid)) {
            // This applies to real users only!
            return;
        }

        if (empty($CFG->limitconcurrentlogins) or $CFG->limitconcurrentlogins < 0) {
            return;
        }

        $sessions = \core\session\manager::get_sessions_by_userid($userid);

        $count = count($sessions);

        if ($count <= $CFG->limitconcurrentlogins) {
            return;
        }

        $i = 0;
        if ($sid) {
            foreach ($sessions as $key => $session) {
                if ($session->sid == $sid && $session->userid == $userid) {
                    $i = 1;
                    unset($sessions[$key]);
                }
            }
        }

        // Order records by timecreated DESC.
        usort($sessions, function($a, $b){
            return $b->timecreated <=> $a->timecreated;
        });

        foreach ($sessions as $session) {
            $i++;
            if ($i <= $CFG->limitconcurrentlogins) {
                continue;
            }
            $sessions_to_destroy [] = $session->sid;
            \core\session\manager::destroy($session->sid);
        }
        return $sessions_to_destroy;
    }
}
