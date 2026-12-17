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
require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
require_once($CFG->dirroot . '/local/learningpointsystem/locallib.php');
require_once($CFG->dirroot . '/local/learningpointsystem/classes/program.class.php');

global $DB;
$users = get_users_listing(
    $sort = 'lastaccess',
    $dir = 'ASC',
    $page = 0,
    $recordsperpage = 0,
    $search = '',
    $firstinitial = '',
    $lastinitial = '',
    $extraselect = 'suspended <> 1'
);
foreach ($users as $user) {
    $sql = "SELECT p.id, p.name, tenrol.program
        FROM {program} p
        LEFT JOIN {program_user_enrolment} tenrol ON tenrol.program = p.id
        WHERE tenrol.userid = :userid AND p.visible = 1
        ORDER BY p.sortorder ASC";

    $params = ['userid' => $user->id];

    $programs = $DB->get_records_sql($sql);
    if ($programs) {
        foreach ($programs as $program) {
            $event = new stdClass();
            $event->relateduserid = $user->id;
            if (previously_completed_activity($event, $program->id)) {
                break;
            }
        }
    }
}
echo "Script completed successfully.";


