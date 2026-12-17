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
global $DB;

global $DB, $USER;
$thisyear = 1617235200; // April timestamp 2021.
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
    $completedactivites = $DB->get_records_sql(" SELECT cm.id, cmc.timemodified FROM {modules} m, {course_modules} cm
                                                  LEFT JOIN {course_modules_completion} cmc ON cmc.coursemoduleid = cm.id
                                                  WHERE cm.module = m.id AND m.visible = 1 AND cmc.userid = $user->id
                                                  AND cmc.completionstate = 1 AND cmc.timemodified >= $thisyear
                                                  ORDER BY cmc.timemodified ASC", []);
    $learninghoursconfiguration = $DB->get_records('learning_hours_activities', []);
    $totalcompleted = 0;
    $lastcompletin = 0;
    $lastactivity = 0;
    if (!$learninghoursconfiguration) {
        continue;
    }
    foreach ($learninghoursconfiguration as $key => $confighours) {
        $hoursconfig = json_decode($confighours->activities_hours);
        foreach ($hoursconfig as $id => $confighours) {
            if (isset($completedactivites[$id])) {
                $totalcompleted += $confighours->hours;
                $lastcompletin = $completedactivites[$id]->timemodified;
                $lastactivity = $id;
            }
        }
    }
    if ($lastactivity == 0) {
        continue;
    }
    $activitydata = $DB->get_record('alluseractivity_compltime', ['userid' => $user->id]);
    if (!$activitydata && ($totalcompleted != 0)) {
        $completionobj = new stdClass();
        $completionobj->userid = $user->id;
        $completionobj->cmid = $lastactivity;
        $completionobj->status = 1;
        $completionobj->totalhours = $totalcompleted;
        $completionobj->timecompleted = $lastcompletin;
        $DB->insert_record('alluseractivity_compltime', $completionobj);
    } else if ($totalcompleted != 0) {
        $activitydata->cmid = $lastactivity;
        $activitydata->status = 1;
        $activitydata->totalhours = $totalcompleted;
        $activitydata->timecompleted = $lastcompletin;
        $DB->update_record('alluseractivity_compltime', $activitydata);
    }
}
echo "Script completed successfully.";


