<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
define('CLI_SCRIPT', true);

require(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/clilib.php');
global $DB, $USER;

// now get cli options
list($options, $ids) = cli_get_params(array('courseid' => 'id', 'moduleid' => 'moduleid', 'criteria' => 'criteria'));
//print_object($ids);die;
if (count($ids) != 3) {
    cli_error('Please input two argument.');
}

if (!$record = $DB->get_record('course', array('id' => $ids[0]))) {
    cli_error('Course record not Found.');
}

$coursecontext = context_course::instance($ids[0], MUST_EXIST);
$modules = $DB->get_record('course_modules', array('id' => $ids[1]));
$gradeitem = $DB->get_record('grade_items', array('courseid' => $ids[0], 'iteminstance' => $modules->instance));
$users = get_enrolled_users($coursecontext);
$countuser = 0;
foreach ($users as $user) {
    $usergrade = $DB->get_record('grade_grades', array('userid' => $user->id, 'itemid' => $gradeitem->id));
    if ($usergrade) {
        $data = new stdClass();
        $cmc_record = $DB->get_record('course_modules_completion', array('coursemoduleid' => $ids[1], 'userid' => $user->id));
        $flag = false;
        if ($cmc_record && ($usergrade->finalgrade >= $ids[2])) {
            $update = new stdClass();
            $update->id = $cmc_record->id;
            $update->completionstate = 1;
            $update->viewed = 1;
            $update->timemodified = time();
            $DB->update_record('course_modules_completion', $update);
            $data->id = $cmc_record->id;
            $data->completionstate = 1;
            $flag = true;
            $countuser++;
        } else if ($usergrade->finalgrade >= $ids[2]) {
            $insert = new stdClass();
            $insert->coursemoduleid = $ids[1];
            $insert->userid = $user->id;
            $insert->completionstate = 1;
            $insert->viewed = 1;
            $insert->timemodified = time();
            $insertid = $DB->insert_record('course_modules_completion', $insert, true);
            $data->id = $insertid;
            $data->completionstate = 1;
            $flag = true;
            $countuser++;
        }
        if ($flag) {
            $cmcontext = context_module::instance($ids[1], MUST_EXIST);
            // Trigger an event for course module completion changed.
            $event = \core\event\course_module_completion_updated::create(array(
                        'objectid' => $data->id,
                        'context' => $cmcontext,
                        'relateduserid' => $user->id,
                        'other' => array(
                            'relateduserid' => $user->id,
                            'overrideby' => $USER->id,
                            'completionstate' => $data->completionstate
                        )
            ));
            $event->trigger();
        }
    }
}
$completioncache = cache::make('core', 'completion');
$completioncache->delete($user->id . '_' . $ids[0]);
echo $countuser;