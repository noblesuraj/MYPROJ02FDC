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
define('CLI_SCRIPT', true);


require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/clilib.php');      // cli only functions

list($options, $id, $from) = cli_get_params(array('id' => 'id', 'from' => 'from', 'to' => 'to'));
$idsarray = $id[0];
$from = $id[1];
$to = $id[2];

if($idsarray && $from && $to){

    $sql = "SELECT cmc.id, cmc.coursemoduleid, cm.module as moduleid, cm.instance as instanceid, c.fullname as coursename, c.id as courseid, FROM_UNIXTIME(cmc.timemodified, '%d-%M-%Y')  as timemodified,
    uid.data, uid.userid, u.firstname, u.lastname, u.username, 
    (SELECT name FROM {modules} WHERE id = cm.module) as modtablename 
    FROM {course_modules_completion} AS cmc
    LEFT JOIN {user} AS u ON u.id = cmc.userid
    LEFT JOIN {user_info_data} AS uid ON uid.userid = u.id AND fieldid = (SELECT id FROM {user_info_field} WHERE shortname = 'PFNo')  
    LEFT JOIN {course_modules} AS cm ON cm.id = cmc.coursemoduleid
    LEFT JOIN {course} AS c ON c.id = cm.course
    WHERE cmc.completionstate = 1 AND uid.data IN ($idsarray) 
    AND cmc.timemodified between $from AND $to";
    $records = $DB->get_records_sql($sql);
    foreach($records as $record){
        $modtablename = $record->modtablename;
        $dynamic_activity_modules_data = $DB->get_record("$modtablename",array('id' => $record->instanceid));
        $pfno = $record->data;
        $username = $record->username;
        $coursename = $record->coursename;
        $modulename = $dynamic_activity_modules_data->name;
        $completion_time = $record->timemodified;
        echo "$pfno,$username,$coursename,$modulename,$completion_time" . "\n";
    }
}
die;