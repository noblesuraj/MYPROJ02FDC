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

require('../../config.php');
require('lib.php');
require_login();
$action = required_param('formaction', PARAM_ALPHANUMEXT);
$trainingid = required_param('training', PARAM_INT);
$url = $CFG->wwwroot . '/local/pointsystem/classes/enrol.php?trainingid=' . $trainingid;
switch ($action) {
    case 'singleunenrol':
        $ueid = required_param('ue', PARAM_INT);
        $userunenrol = unenrol_user_from_training($ueid, $trainingid);
        redirect($url, get_string('unenrol', 'local_pointsystem'));
        break;
    case 'cohortunenrol':
        $cohortid = required_param('cohortid', PARAM_INT);
        $userunenrol = unenrol_cohorts_from_training($cohortid, $trainingid);
        redirect($url, get_string('cohortunenrol', 'local_pointsystem'));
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
            redirect($url, get_string('noselectedusers', 'local_pointsystem'));
        } else {
            foreach ($userids as $uid) {
                $userunenrol = unenrol_user_from_training($uid, $trainingid);
            }
            redirect($url, get_string('selecteduser', 'local_pointsystem'));
        }

        break;
    case 'userremove':
        global $DB;
         $notifyurl = $CFG->wwwroot . '/local/pointsystem/classes/notification.php?trainingid=' . $trainingid;
         $userid = required_param('userid', PARAM_INT);
         $DB->delete_records('notify_user_list', ['userid' => $userid, 'training' => $trainingid]);
         redirect($notifyurl, get_string('notifyuserdeletion', 'local_pointsystem'));
           break;
    default:
        echo 'No condition matched.';
}

