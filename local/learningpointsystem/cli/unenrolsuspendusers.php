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
$context = context_course::instance($id[0]);
$userfields = 'u.*';
$orderby = null;
$limitfrom = 0;
$limitnum = 0;

    list($esql, $params) = get_enrolled_sql($context, '', 0, false, true);
    $sql = "SELECT $userfields
              FROM {user} u
              JOIN ($esql) je ON je.id = u.id
             WHERE u.deleted = 0";

if ($orderby) {
    $sql = "$sql ORDER BY $orderby";
} else {
    list($sort, $sortparams) = users_order_by_sql('u');
    $sql = "$sql ORDER BY $sort";
    $params = array_merge($params, $sortparams);
}

    $users = $DB->get_records_sql($sql, $params, $limitfrom, $limitnum);

echo "No of suspended user :". count($users).PHP_EOL;
$i = 0;
foreach ($users as $key => $user) {
    $instance = $DB->get_record('enrol', ['courseid' => $id[0], 'enrol' => 'manual'], '*', MUST_EXIST);
    $plugin = enrol_get_plugin($instance->enrol);
    $plugin->unenrol_user($instance, $user->id);
    $i++;
}
echo PHP_EOL.'No of unenrol suspended users: '.$i.PHP_EOL;
