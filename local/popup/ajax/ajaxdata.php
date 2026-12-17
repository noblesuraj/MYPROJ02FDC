<?php

require_once('../../../config.php');

$context = context_system::instance();
$PAGE->set_context($context);
require_login();
$popupid =  optional_param('popupid', 0, PARAM_INT);
$category = optional_param('category', null, PARAM_INT);
$action = optional_param('status', null, PARAM_TEXT);
$data = new stdClass();
global $DB;
if($action === 'selectcourses'){ 
    $courseoptions = array();
    $savedcourses = $DB->get_field('popup_config', 'course', array('id' => $popupid));
    $savedcourses = explode(',', $savedcourses);
    $allcourses = ($category)? get_courses($category):get_courses();
    if($category){
        if($allcourses){
            foreach($allcourses as $course){
                if($course->visible == 1){
                    if(in_array($course->id, $savedcourses)){
                        $option = "<option value=$course->id selected>$course->fullname</option>";
                    }else{
                        $option = "<option value=$course->id>$course->fullname</option>";
                    }
                    $courseoptions[] = $option;
                }
            }
        }
    }else{
        if($allcourses){
            foreach($allcourses as $course){
                if($course->visible ==1){
                    if(in_array($course->id, $savedcourses)){
                        $option = "<option value=$course->id selected>$course->fullname</option>";
                    }else{
                        $option = "<option value=$course->id>$course->fullname</option>";
                    }
                    $courseoptions[] = $option;
                }
            }
        }else{
            $courseoptions = array();
        }
    }
    $data->courseoptions =  $courseoptions;
}

if($action === 'deletepopup'){ 
    
    $modal = '';
    $modal .= get_string('deletepopup', 'local_popup');
    $dlink = new moodle_url('/local/popup/popup_configuration.php', array('delete' => $popupid));
    $deletebutton = html_writer::link($dlink, 'Delete', array('class' => ' btn btn-secondary ml-1'));
    $modal .= html_writer::start_tag('div', array('class' => 'bottom-action-btn mt-4'));
    $modal .= $deletebutton;
    // $modal .= html_writer::tag('input', "", array('type' => 'button','class' => 'btn btn-secondary ml-1','data-dismiss' => "modal", 'value' => 'Cancel'));
    $modal .= html_writer::end_tag('div');

    $data->deletealert = $modal;
    $data->title = 'Confirm';
}
echo json_encode($data);

