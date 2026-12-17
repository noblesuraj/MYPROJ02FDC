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

require_once('../../../config.php');
require_once('../lib.php');
global $DB, $OUTPUT, $PAGE;

require_login();
$userids = required_param('userids', PARAM_TEXT);
$cohortids = required_param('cohortids', PARAM_TEXT);
$trainingid = required_param('trainingid', PARAM_INT);
$roleid = required_param('roleid', PARAM_INT);
$action = required_param('action', PARAM_TEXT);
switch ($action) {
    case 'user':
        $courseids = get_setcourses_id($trainingid);
        $users = explode(',', $userids);
        $userenrolment = enrol_user_intocourse($courseids, $users, $roleid, $trainingid);
        echo 'Sucessfull user';
        break;
    case 'cohort':
        $courseids = get_setcourses_id($trainingid);
        $cohorts = explode(',', $cohortids);
        $userenrolment = enrol_cohorts_intocourse($courseids, $cohorts, $roleid, $trainingid);
        echo 'Sucessfull';
        break;
    default:
        echo 'false';
}
