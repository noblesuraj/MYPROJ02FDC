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
 * @copyright  Ballistic learning systemss
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require('../../config.php');
require_login();
require('lib.php');
$action = required_param('formaction', PARAM_ALPHANUMEXT);
$programid = required_param('program', PARAM_INT);
$url = $CFG->wwwroot . '/local/learningpointsystem/classes/enrol.php?programid=' . $programid;
switch ($action) {
    case 'singleunenrol':
        $ueid = required_param('ue', PARAM_INT);
        $userunenrol = unenrol_user_from_program($ueid, $programid);
        redirect($url, get_string('unenrol', 'local_learningpointsystem'));
        break;
    case 'cohortunenrol':
        $cohortid = required_param('cohortid', PARAM_INT);
        $userunenrol = unenrol_cohorts_from_program($cohortid, $programid);
        redirect($url, get_string('cohortunenrol', 'local_learningpointsystem'));
        break;
    case 'deleteselectedusers':
        $userids = optional_param_array('userid', [], PARAM_INT);
        if (empty($userids) && $post = data_submitted()) {
            foreach ($post as $k => $v) {
                if (preg_match('/^user(\d+)$/', $k, $m)) {
                    $userids[] = $m[1];
                }
            }
        }
        if (empty($userids)) {
            redirect($url, get_string('noselectedusers', 'local_learningpointsystem'));
        } else {
            foreach ($userids as $uid) {
                $userunenrol = unenrol_user_from_program($uid, $programid);
            }
            redirect($url, get_string('selecteduser', 'local_learningpointsystem'));
        }

        break;
    case 'userremove':
        global $DB;
         $notifyurl = $CFG->wwwroot . '/local/learningpointsystem/classes/notification.php?programid=' . $programid;
         $userid = required_param('userid', PARAM_INT);
         $DB->delete_records('program_notify_userlist', ['userid' => $userid, 'program' => $programid]);
         redirect($notifyurl, get_string('notifyuserdeletion', 'local_learningpointsystem'));
           break;
    default:
        echo 'No condition matched.';
}

