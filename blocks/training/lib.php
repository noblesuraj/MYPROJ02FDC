<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

//user enrolled in the training or not
function enrolled_trainings() {
    global $USER, $DB;
    $trainingid = [];
    $trainings = $DB->get_records('training_user_enrolment', array('userid' => $USER->id), 'training DESC', 'training');
    foreach ($trainings as $id) {
        $trainingid [] = $id->training;
    }
    return $trainingid;
}

//get set details

function get_set_details($id) {
    global $DB;
    $sets = $DB->get_records('local_training_set', array('training' => $id), 'sortorder ASC');
    $setlist = '';
    $setlist .= html_writer::start_tag('div', array('class'=>'accordion', 'id'=>'accordionset'.$id));    
    foreach ($sets as $set) {
        if($set->mandatory == 1){
         $name = $set->name .'<span class="text-danger font-italic ml-1 d-inline">(Mandatory)</span>';
        }else{
            $name = $set->name;
        }
        $setlist .= html_writer::start_tag('div', array('class'=>'card'));
        $setlist .= html_writer::start_tag('div', array('class'=>'card-header', 'id'=>'heading'.$set->id));
        $setlist .= html_writer::tag('h5', '<i class="fa fa-chevron-circle-right" aria-hidden="true"></i>'.$name, array('class'=>'mb-0 collapsed', 'data-toggle'=>'collapse', 'data-target'=>'#collapse'.$set->id, 'aria-expanded'=>'false', 'aria-controls'=>'collapse'.$set->id));
        $setlist .= html_writer::end_tag('div');
        $setlist .= html_writer::start_tag('div', array('class'=>'collapse', 'id'=>'collapse'.$set->id, 'aria-labelledby'=>'heading'.$set->id, 'data-parent'=>'accordionset'.$id));
        $setlist .= html_writer::tag('div', get_set_courses($set->id), array('class'=>'card-body'));
        $setlist .= html_writer::end_tag('div');        
        $setlist .= html_writer::end_tag('div');
    }
    $setlist .= html_writer::end_tag('div');
    return $setlist;
}

//get course list
function get_set_courses($id) {
    global $DB, $CFG, $USER;
    $courses = $DB->get_records('local_training_rule_set', array('setid' => $id), 'sortorder DESC', 'course');
    $courselist = html_writer::start_tag('ul', array('class' => 'course-list'));
    foreach ($courses as $course) {
        $restriction = $DB->get_field('config', 'value', array('name' => 'courserestriction_' . $course->course));
        if ($restriction) {
            $roles = explode(',', $restriction);
            $userroles = explode(',', $USER->profile['roles']);
            $rolecodemeet = hasrolebased_access($roles, $userroles);
            if ($rolecodemeet || is_siteadmin()) {
                $courseinfo = get_course($course->course);
                $courselistitem = '<a href="' . $CFG->wwwroot . '/course/view.php?id=' . $course->course . '" target="_blank">' . $courseinfo->fullname . '</a>';
                $courselist .= html_writer::tag('li', $courselistitem);
            }
        } else {
            $courseinfo = get_course($course->course);
            $courselistitem = '<a href="' . $CFG->wwwroot . '/course/view.php?id=' . $course->course . '" target="_blank">' . $courseinfo->fullname . '</a>';
            $courselist .= html_writer::tag('li', $courselistitem);
        }
    }
    $courselist .= html_writer::end_tag('ul');
    return $courselist;
}

//User enrolled trainings 
function get_user_trainings($uid) {
    global $DB;
    $trainingid = [];
    $trainings = $DB->get_records('training_user_enrolment', array('userid' => $uid), 'training DESC', 'training');
    foreach ($trainings as $id) {
        $trainingid [] = $id->training;
    }
    return $trainingid;
}

//Get Points of Users
function get_user_point($uid){
    $uid = 13;
    $test = get_user_trainings($uid); 
}

//role based access
function hasrolebased_access($roles, $userroles) {
        $rolecode = array();
        foreach ($roles as $role) {
            $rolecode[] = trim($role);
        }
        if (!empty($rolecode) && !empty($userroles)) {
            foreach ($userroles as $value) {
                if (in_array($value, $rolecode)) {
                    return true;
                }
            }
        }
        return false;
}

