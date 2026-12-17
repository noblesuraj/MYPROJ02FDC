<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require_once '../../config.php';
$courseid = optional_param('courseid', 0, PARAM_INT);
$moduleid = optional_param('moduleid', 0, PARAM_INT);
require_login();
global $DB;
if(is_siteadmin()){
      $i=0;
if ($courseid) {
    $coursemoduleid = $DB->get_record('course_modules', array('course' => $courseid, 'id' => $moduleid));
    if ($coursemoduleid) {
        $modulecompletion = $DB->get_records('course_modules_completion', array('coursemoduleid' => $moduleid));
        foreach ($modulecompletion as $module) {
            if (!$userrecord = $DB->get_record('local_modules_completion', array('coursemoduleid' => $module->coursemoduleid, 'userid' => $module->userid))) {                 
                $DB->insert_record('local_modules_completion', $module);
                  $i++;
            }
        }
    }
}
echo $i;
}