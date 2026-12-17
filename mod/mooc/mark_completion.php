<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require('../../config.php');
require_once('lib.php');

$id = optional_param('id', 0, PARAM_INT); // Course Module ID
$moocid = optional_param('moocid', 0, PARAM_INT); // Mooc instance ID
$userstatus = optional_param('status', 0, PARAM_INT); // status
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', PERPAGE, PARAM_INT);

$context = context_system::instance();
$PAGE->set_url('/mod/mooc/mark_completion.php', array('id' => $id, 'moocid' => $moocid));
$PAGE->set_context($context);
$PAGE->set_title(get_string('markcomplete', 'mooc'));
require_login();

$PAGE->set_heading(get_string('markactivitycomplete', 'mooc'));
$courseid = $DB->get_field('course_modules', 'course', array('id' =>$id)); 
$course = $DB->get_record('course', array('id' => $courseid));

if (!$cm = get_coursemodule_from_id('mooc', $id)) {
        throw new moodle_exception('invalidcoursemodule');
    }

require_course_login($course, true, $cm);

$PAGE->navbar->add(get_string('markcomplete', 'mooc'));
$PAGE->requires->js_call_amd('mod_mooc/mooc', 'filterandpagination');
global $DB; 

//insert new enrol users in mooc_userstatus table
$coursecontext = context_module::instance($id);
$systemusers = get_enrolled_users($coursecontext, '', 0, 'u.id', null, 0, 0);
$allsysusers = array();
foreach($systemusers as $user){
    $allsysusers[]= $user->id;
}
$sql = "SELECT u.id FROM {user} u 
        JOIN {user_enrolments} ue ON ue.userid = u.id
        JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = $courseid
        JOIN {course_modules} cm ON cm.id = $id AND cm.course = $courseid AND cm.instance = $moocid
        JOIN {mooc} m ON m.id = cm.instance  
        JOIN {mooc_userstatus} mu ON mu.mooc = m.id AND mu.userid = u.id  
        WHERE  u.deleted = 0 ORDER by u.id";
$myusers = $DB->get_records_sql($sql, null);
$allmyusers = array();
foreach($myusers as $user){
    $allmyusers[]= $user->id;
}

$newuserids = array_diff($allsysusers, $allmyusers);
foreach($newuserids as $userid){
    $adddata = new stdClass();
    $adddata->userid = $userid;
    $adddata->mooc = $moocid;
    $adddata->status = 0;
    $adddata->updatedby = $USER->id;
    $adddata->time = time();
    $DB->insert_record('mooc_userstatus', $adddata);
}


// start code for show table data 
$sql = "SELECT u.id, u.firstname, u.lastname, u.email, u.idnumber FROM {user} u 
        JOIN {user_enrolments} ue ON ue.userid = u.id
        JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = $courseid
        JOIN {course_modules} cm ON cm.id = $id AND cm.course = $courseid AND cm.instance = $moocid
        JOIN {mooc} m ON m.id = cm.instance  
        JOIN {mooc_userstatus} mu ON mu.mooc = m.id AND mu.userid = u.id  
        WHERE  u.deleted = 0 ORDER by u.id";
$users = $DB->get_records_sql($sql, null, $page*$perpage, $perpage);
$allrecords = $DB->get_records_sql($sql, null);
$totalusers = count($allrecords);

echo $OUTPUT->header();
$renderer = $PAGE->get_renderer('mod_mooc');
$ajaxurl = new moodle_url('/mod/mooc/ajax.php');
echo "<input type='hidden' value='" . $ajaxurl . "' class='ajaxurl'>";

$heading = get_string('markcomplete', 'mooc');
$backurl = html_writer::link(new moodle_url('/mod/mooc/view.php', array('id' =>$id)), '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back', array('class' => 'float-right lead'));
echo html_writer::tag('h2', $backurl.'<span>'.$heading.'</span>', array('class' => 'page-title clearfix mb-4'));

//status filter
$status_list= html_writer::select(array(1 => 'Completed', 2 => 'Not completed'), "statusid", 0, array(0 => get_string('all')), array('id' => 'statusid', 'moduleid' => $id, 'moocid' => $moocid));
echo html_writer::start_tag('div', array('class' => 'text-center mb-2'));
echo html_writer::label('<b>'.get_string('status', 'mooc').'</b> '. $status_list, 'statusid', '');
echo html_writer::end_tag('div');

//upload user button
$uploadurl = new moodle_url('/mod/mooc/upload_markcompletion.php', array('moduleid' =>$id, 'moocid' =>$moocid));
echo html_writer::start_tag('div', array('class' => 'text-right mb-2'));
echo html_writer::link($uploadurl, get_string('uploadusertomarkcompletion', 'mooc'), array('class' => 'btn btn-success'));
echo html_writer::end_tag('div');

//pf number filter
echo html_writer::start_tag('div', array('class'=>'form-group'));
echo html_writer::label(get_string('searchpfnumber','mooc'), 'pfnumber', true, array('class'=>'sr-only'));
echo html_writer::empty_tag('input', array('type' => 'search', 'class' => 'form-control w-25', 'placeholder' => 'PF number', 'id' => 'pfnumberfilter', 'moduleid' => $id, 'moocid' => $moocid));
echo html_writer::end_tag('div');

//display table
echo html_writer::start_tag('div', array('class' => 'mark-container'));
echo $renderer->markcompletion_table($users, $id, $moocid, $coursecontext, $totalusers, $page, $perpage, $courseid, $userstatus);
echo html_writer::end_tag('div');
echo custom_modal();
echo $OUTPUT->footer();
