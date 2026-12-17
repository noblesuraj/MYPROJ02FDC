<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require_once('../../config.php');
require_once('lib.php');
require_once($CFG->dirroot.'/lib/completionlib.php');

global $DB, $CFG, $OUTPUT, $PAGE;
$context = context_system::instance();
$PAGE->set_context($context);
require_login();
$action = optional_param('action', null, PARAM_TEXT);
$id = optional_param('id', 0, PARAM_INT); //module id
$moocid = optional_param('moocid', 0, PARAM_INT);
$PAGE->set_url(new moodle_url('/mod/mooc/ajax.php', array('id' => $id, 'action' => $action)));

global $DB, $USER;

// for save data manually
if ($action === 'markcompletion') {
    $checkedids = optional_param_array('select_user', array(), PARAM_INT);
    $alluserids = optional_param_array('all_user', array(), PARAM_INT);
    $url = new moodle_url('/mod/mooc/mark_completion.php',array('id' =>$id, 'moocid'=> $moocid));
    $courseid = $DB->get_field('course_modules', 'course', array('id' =>$id)); 
    $activity = $id;
    $uncheckedids = array_diff($alluserids, $checkedids);
 
    if($checkedids){
        foreach($checkedids as $user){
            
            $cmc_record = $DB->get_record('mooc_userstatus', 
                                        array('mooc'=>$moocid, 'userid'=>$user));
            if($cmc_record) {
                    $update = new stdClass();
                    $update->id = $cmc_record->id;
                    $update->status = 1;
                    $update->updatedby = $USER->id;
                    $update->time = time();
                    $DB->update_record('mooc_userstatus', $update);
                    $id = $cmc_record->id;
                    
            } else {
                    $insert = new stdClass();
                    $insert->mooc = $moocid;
                    $insert->userid = $user;
                    $insert->status = 1;
                    $insert->updatedby = $USER->id;
                    $insert->time = time();
                    $id = $DB->insert_record('mooc_userstatus', $insert, true);
            }

            // Update completion state.
            $course = $DB->get_record('course', array('id' => $courseid));
            $mooc = $DB->get_record('mooc', array('id' => $moocid));
            $cm = get_coursemodule_from_instance('mooc', $moocid, $courseid);
            $completion = new completion_info($course);
            if (isloggedin() && !isguestuser() && $completion->is_enabled($cm) && $mooc->completionmark) {
                $completion->update_state($cm, COMPLETION_COMPLETE, $user);
            }
            
            $completioncache = cache::make('core', 'completion');
            $completioncache->delete($user . '_' . $courseid);
            // reset modinfo for user (no need to call rebuild_course_cache())
            get_fast_modinfo($courseid, 0, true);
            
        }
    }
    
    // completion for  not checked user ids
    if($uncheckedids){
        foreach($uncheckedids as $user){
            
            $cmc_record = $DB->get_record('mooc_userstatus', 
                                        array('mooc'=>$moocid, 'userid'=>$user));
            if($cmc_record) {
                    $update = new stdClass();
                    $update->id = $cmc_record->id;
                    $update->status = 0;
                    $update->updatedby = $USER->id;
                    $update->time = time();
                    $DB->update_record('mooc_userstatus', $update);
            }
            
            // Update completion state.
            $course = $DB->get_record('course', array('id' => $courseid));
            $mooc = $DB->get_record('mooc', array('id' => $moocid));
            $cm = get_coursemodule_from_instance('mooc', $moocid, $courseid);
            $completion = new completion_info($course);
            if (isloggedin() && !isguestuser() && $completion->is_enabled($cm) && $mooc->completionmark) {
                $completion->update_state($cm, COMPLETION_INCOMPLETE, $user);
            }
            
            $completioncache = cache::make('core', 'completion');
            $completioncache->delete($user . '_' . $courseid);
            // reset modinfo for user (no need to call rebuild_course_cache())
            get_fast_modinfo($courseid, 0, true);
        }
    }
    
    //update timemodified in mooc table
    $update = new stdClass();
    $update->id = $moocid;
    $update->timemodified = time();
    $DB->update_record('mooc', $update);
    
    redirect($url, get_string('marksuccessfully', 'mooc'), null, \core\output\notification::NOTIFY_SUCCESS);
    exit;
}


// for show filters and pagination data in table
if ($action === 'filters_and_pagination') {
    $pfnumber = optional_param('pfnumber', null, PARAM_RAW);
    $checked = optional_param_array('checked', array(), PARAM_RAW);
    $successrow = optional_param_array('successrow', array(), PARAM_RAW);
    $status = optional_param('statusid', 0, PARAM_INT);
    $moduleid = optional_param('moduleid', null, PARAM_RAW);
    $moocid = optional_param('moocid', null, PARAM_RAW);
    $page = optional_param('page_val', 0, PARAM_INT);
    $perpage = optional_param('perpage', PERPAGE, PARAM_INT);
    $courseid = $DB->get_field('course_modules', 'course', array('id' =>$moduleid));
    $coursecontext = context_module::instance($moduleid);
    $data = new stdClass();
    global $DB;
    
    if($checked  || $successrow){
        $checked = count($checked);
        $successrow = count($successrow);
        if($successrow != $checked){            
            $modal = '';
            $modal .= get_string('moocalert', 'mooc');
            $modal .= html_writer::start_tag('div', array('class' => 'bottom-action-btn mt-4'));
            $modal .= html_writer::tag('input', "", array('type' => 'button', 'id' => 'continue', 'page' => $page, 'moocid' => $moocid, 'pfnumber' => $pfnumber, 'moduleid' => $moduleid, 'statusid' => $status, 'class' => 'btn btn-secondary', 'value' => get_string('continue', 'mooc')));
            $modal .= html_writer::tag('input', "", array('type' => 'button','class' => 'btn btn-secondary ml-1','data-dismiss' => "modal", 'value' => get_string('cancel', 'mooc')));
            $modal .= html_writer::end_tag('div');
            
            $data->alert = $modal;
            $data->title = 'Confirmation';
            echo json_encode($data);

            exit;
        }
    }

    
    $where = '';
    if($status == COMPLETED){
        $where = " AND mu.status = 1";
    }elseif ($status == NOTCOMPLETED){
        $where = " AND mu.status = 0";
    }
    
    $sql = "SELECT u.id, u.firstname, u.lastname, u.email, u.idnumber FROM {user} u 
        JOIN {user_enrolments} ue ON ue.userid = u.id
        JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = $courseid
        JOIN {course_modules} cm ON cm.id = $moduleid AND cm.course = $courseid AND cm.instance = $moocid
        JOIN {mooc} m ON m.id = cm.instance  
        JOIN {mooc_userstatus} mu ON mu.mooc = m.id AND mu.userid = u.id  
        WHERE  u.deleted = 0 AND u.idnumber LIKE '%$pfnumber%' $where ORDER by u.id";
    $users = $DB->get_records_sql($sql, null, $page*$perpage, $perpage);
    $allrecords = $DB->get_records_sql($sql, null);
    $totalusers = count($allrecords);
    
    $renderer = $PAGE->get_renderer('mod_mooc');
    
    if($totalusers){
        $out = $renderer->markcompletion_table($users, $moduleid, $moocid, $coursecontext, $totalusers, $page, $perpage, $courseid, $status);
    }else{
        $out = html_writer::tag('div', get_string('norecord', 'mooc'), array('class'=>'alert alert-info'));
    }
    $data->table = $out;
    echo json_encode($data);
    
}

