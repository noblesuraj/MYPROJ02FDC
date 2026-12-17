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

define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');
require_once($CFG->libdir . '/enrollib.php');
global $DB;

// Now get cli options.
list($options, $id) = cli_get_params(['id' => 'id']);

if (count($id) > 2 || count($id) < 2) {
    cli_error('Please input two argument.courseid and enrolmnet timestamp');
}
$context = context_course::instance($id[0]);
$sql = "SELECT u.id
              FROM {user} u
              JOIN (SELECT DISTINCT eu1_u.id
              FROM {user} eu1_u
            JOIN {user_enrolments} ej1_ue ON ej1_ue.userid = eu1_u.id
JOIN {enrol} ej1_e ON (ej1_e.id = ej1_ue.enrolid AND ej1_e.courseid = ?)
             WHERE 1 = 1 AND eu1_u.deleted = 0 AND ej1_ue.timecreated > ?) je ON je.id = u.id
             WHERE u.deleted = 0  ORDER BY u.lastname, u.firstname, u.id";
$users = $DB->get_records_sql($sql, $id);
echo "No of user :". count($users).PHP_EOL;
$i = 0;
foreach ($users as $key => $user) {
    $instance = $DB->get_record('enrol', ['courseid' => $id[0], 'enrol' => 'manual'], '*', MUST_EXIST);
    $plugin = enrol_get_plugin($instance->enrol);
    $plugin->unenrol_user($instance, $user->id);
    echo $user->id.',';
    $i++;
}
echo PHP_EOL.'No of unenrol users: '.$i.PHP_EOL;
