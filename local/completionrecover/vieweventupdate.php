<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
use core_cache\cache;
require_once '../../config.php';
$courseid = optional_param('courseid', 0, PARAM_INT);
$moduleid = optional_param('moduleid', 0, PARAM_INT);
require_once $CFG->dirroot.'/course/lib.php';
require_login();
global $DB;
if (is_siteadmin()) {
    $i=0;
    $sql = 'SELECT *  FROM {logstore_standard_log} WHERE eventname LIKE "%course_module_viewed%" AND action LIKE "viewed" AND contextinstanceid = ' . $moduleid . ' AND courseid = ' . $courseid . '';
    $viewuserdata = $DB->get_recordset_sql($sql);
    foreach ($viewuserdata as $record) {
        $context = context_course::instance($courseid);
        if (is_enrolled($context, $record->userid)) {
           if(!$notexist = $DB->get_records('course_modules_completion', array('coursemoduleid'=> $moduleid, 'userid' => $record->userid ))){
               $module =new stdClass();
               $module->coursemoduleid = $moduleid;
               $module->userid = $record->userid;
               $module->completionstate = 1;
               $module->viewed = 1;
               $module->timemodified = $record->timecreated;
               $DB->insert_record('course_modules_completion', $module);
               $completioncache = cache::make('core', 'completion');
               $completioncache->delete($module->userid . '_' . $courseid);
                 $i++;
           }
        }
    }
    echo $i;
}