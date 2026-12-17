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
global $DB, $CFG, $pusharray;


$usage = "Put a one line summary of what the script does here.

Usage:
    # php path --variable=<value>
    # php path.php [--help|-h]

Options:
    -h --help               Print this help.
    --createchild=insert    Create all user hierarchy list .
    --createoldhead=insert  Create all oldhead list .
";

list($options, $unrecognised) = cli_get_params([
    'help' => false,
    'createchild' => null,
    'createoldhead' => null,
        ], [
            'h' => 'help',
        ]);


if ($options['help']) {
    cli_writeln($usage);
    exit(2);
} else if ($options['createchild'] === 'insert') { // Create userhierarchy list.
    $userrecords = $DB->get_records('user', ['deleted' => '0', 'suspended' => '0'], '', 'id, idnumber');
    if (!empty($userrecords)) {
        echo "No of user :" . count($userrecords) . PHP_EOL;
        $i = 0;
        foreach ($userrecords as $userrecord) {
            if (!empty($userrecord->idnumber)) {
                if ($getuserdata = $DB->get_record('usershierarchy_records', ['userid' => $userrecord->id])) {
                    echo "No of id :" . $userrecord->id . PHP_EOL;
                    $pusharray = [];
                    $datarecords = all_userteam($userrecord->idnumber, $userrecord->id);
                    if (!empty($datarecords)) {
                        $childusers = implode(",", $datarecords);
                        $records = new stdClass();
                        $records->id = $getuserdata->id;
                        $records->userid = $userrecord->id;
                        $records->childuserids = $childusers;
                        $records->totalchildusers = count($datarecords);
                        $records->timemodified = time();
                        if ($DB->update_record('usershierarchy_records', $records)) {
                            echo PHP_EOL . 'Updated user' . PHP_EOL;
                            echo PHP_EOL . "Userid :.$records->userid.---Total User: $records->totalchildusers" . PHP_EOL;
                        }
                    }
                    $i++;
                } else {
                    echo "No of id :" . $userrecord->id . PHP_EOL;
                    $pusharray = [];
                    $datarecords = all_userteam($userrecord->idnumber, $userrecord->id);
                    if (!empty($datarecords)) {
                        $childusers = implode(",", $datarecords);
                        $records = new stdClass();
                        $records->userid = $userrecord->id;
                        $records->childuserids = $childusers;
                        $records->totalchildusers = count($datarecords);
                        $records->timemodified = time();
                        $records->timecreated = time();
                        if ($DB->insert_record('usershierarchy_records', $records)) {
                            echo PHP_EOL . 'Inserted user' . PHP_EOL;
                            echo PHP_EOL . "Userid :.$records->userid.---Total User: $records->totalchildusers" . PHP_EOL;
                        }
                    }
                    $i++;
                }
            }
        }
    }

    echo PHP_EOL . 'No of list users: ' . $i . PHP_EOL;
} else if ($options['createoldhead'] === 'insert') {
    echo PHP_EOL . 'creating: '. PHP_EOL;
    $data = useroldhead_sync();
    echo $data . ',';
}


