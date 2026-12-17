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
if(is_siteadmin()){
    $i=0;
if ($courseid) {
    $coursemoduleid = $DB->get_record('course_modules', array('course' => $courseid, 'id' => $moduleid));
    
    if ($coursemoduleid) {

        $modulecompletion = $DB->get_records('local_modules_completion', array('coursemoduleid' => $moduleid));
        foreach ($modulecompletion as $module) {
            if (!$userrecord = $DB->get_record('course_modules_completion', array('coursemoduleid' => $module->coursemoduleid, 'userid' => $module->userid))) {
                $module->completionstate = 1;
                $module->viewed = 1;
                $DB->insert_record('course_modules_completion', $module);
                  $completioncache = cache::make('core', 'completion');
                  $completioncache->delete($module->userid . '_' . $courseid);
                   $i++;
                
            }
        }
    }
}
echo $i;
}