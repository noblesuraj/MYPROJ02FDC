<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

if ($hassiteconfig) {
    if (!$ADMIN->locate('course_completion')) {
        $ADMIN->add('root', new admin_category('course_completion', new lang_string('pluginname', 'local_course_completion')), 'users');
    }
    $ADMIN->add('course_completion', new admin_externalpage('markcompletion', get_string('markcompletion', 'local_course_completion'), $CFG->wwwroot . '/local/course_completion/index.php', array('moodle/site:approvecourse')));   
}