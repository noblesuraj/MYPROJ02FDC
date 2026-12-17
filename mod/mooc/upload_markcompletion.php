<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require('../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->libdir . '/csvlib.class.php');
require_once('lib.php');
require_once('upload_markcompletion_form.php');
require_once($CFG->dirroot.'/lib/completionlib.php');
define('UU_USER_ADDNEW', 0);
define('UU_USER_ADD_UPDATE', 2);
define('UU_USER_UPDATE', 3);

$id = optional_param('id', '', PARAM_INT);
$moduleid = optional_param('moduleid', 0, PARAM_INT); // Course Module ID
$moocid = optional_param('moocid','', PARAM_INT);
$previewrows = optional_param('previewrows', 10, PARAM_INT);
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url('/mod/mooc/upload_markcompletion.php');
$PAGE->set_title('upload mark user');

$courseid = $DB->get_field('course_modules', 'course', array('id' =>$moduleid)); 
$course = $DB->get_record('course', array('id' => $courseid));
$PAGE->navbar->add(get_string('uploaduser', 'mooc'));
if (!$cm = get_coursemodule_from_id('mooc', $moduleid)) {
        throw new moodle_exception('invalidcoursemodule');
    }

require_course_login($course, true, $cm);


$returnurl = new moodle_url('/mod/mooc/upload_markcompletion.php',array('moduleid' =>$id, 'moocid' =>$moocid));
$standardfields = array('name', 'email', 'pfnumber', 'role', 'select', 'status');
$extrafields = array();
$backurl = new moodle_url('/mod/mooc/mark_completion.php',array('id' => $moduleid, 'moocid' => $moocid));
$courseid = $DB->get_field('course_modules', 'course', array('id' =>$moduleid));

if (empty($id)) {
    $mform1 = new upload_usermark_form('', array('moduleid' => $moduleid, 'moocid' => $moocid));
    if ($data = $mform1->is_cancelled()) {
        redirect($backurl);
    } else if ($formdata = $mform1->get_data()) {

        $id = csv_import_reader::get_new_iid('uploaduser');
        $cir = new csv_import_reader($id, 'uploaduser');

        $content = $mform1->get_file_content('userfile');

        $readcount = $cir->load_csv_content($content, $formdata->encoding, $formdata->delimiter_name);
        $csvloaderror = $cir->get_error();
        unset($content);
        $moduleid = $formdata->moduleid;
        $moocid = $formdata->moocid;
        if (!is_null($csvloaderror)) {
            throw new moodle_exception('csvloaderror', '', $returnurl, $csvloaderror);
        }
        $returnurl = new moodle_url('/mod/mooc/upload_markcompletion.php',array('moduleid' =>$moduleid, 'moocid' =>$moocid));
        $filecolumns = validate_usermark_upload_columns($cir, $standardfields, $extrafields, $returnurl);
    } else {
        echo $OUTPUT->header();
        $batchname = get_string('markcomplete', 'mooc');
        $heading = $batchname.' : '. get_string('uploaduser', 'mooc');
        
        $gobackbtn = html_writer::link($backurl, '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back' , array('class' => 'float-right lead'));
        echo html_writer::tag('h2', $gobackbtn.'<span>'.$heading.'</span>', array('class' => 'page-title clearfix mb-5'));

        $mform1->display();
        echo $OUTPUT->footer();
        die;
    }
} else {
    $cir = new csv_import_reader($id, 'uploaduser');
    $filecolumns = validate_usermark_upload_columns($cir, $standardfields, $extrafields, $returnurl);
}


$mform2 = new upload_usermark_form1(null, array('columns' => $filecolumns, 'data' => array('id' => $id, 'previewrows' => $previewrows, 'moocid' => $moocid, 'moduleid' => $moduleid)));

// If a file has been uploaded, then process it
if ($data = $mform2->is_cancelled()) {
    $cir->cleanup(true);
    $returl = new moodle_url('/mod/mooc/upload_markcompletion.php',array('moduleid' =>$moduleid, 'moocid' =>$moocid));
    redirect($returl);
} else if ($data = $mform2->get_data()) { 
    $cir->init();
    $linenum = 1; //column header is first line
    $validation = array();
    $usercreated = 0;
    $userupdated = 0;
    while ($line = $cir->next()) {
        $linenum++;

        $user = new stdClass();
        // add fields to user object
        foreach ($line as $keynum => $value) {
            if (!isset($filecolumns[$keynum])) {
                // this should not happen
                continue;
            }
            $key = $filecolumns[$keynum];

            $user->$key = trim($value);
        }
        $userid = $DB->get_field('user', 'id', array('email' => $user->email, 'idnumber' => $user->pfnumber));

        if($user->select == 1){
            // completion for checked user ids
                $cmc_record = $DB->get_record('mooc_userstatus', 
                                        array('mooc'=>$moocid, 'userid'=>$userid));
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
                        $insert->userid = $userid;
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
                    $completion->update_state($cm, COMPLETION_COMPLETE, $userid);
                }

                $completioncache = cache::make('core', 'completion');
                $completioncache->delete($userid . '_' . $courseid);
                // reset modinfo for user (no need to call rebuild_course_cache())
                get_fast_modinfo($courseid, 0, true);

        }else{

        // completion for  not checked user ids
                $cmc_record = $DB->get_record('mooc_userstatus', 
                                            array('mooc'=>$moocid, 'userid'=>$userid));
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
                    $completion->update_state($cm, COMPLETION_INCOMPLETE, $userid);
                }

                $completioncache = cache::make('core', 'completion');
                $completioncache->delete($userid . '_' . $courseid);
                // reset modinfo for user (no need to call rebuild_course_cache())
                get_fast_modinfo($courseid, 0, true);
        }
        
    }
    //update timemodified in mooc table
    $update = new stdClass();
    $update->id = $moocid;
    $update->timemodified = time();
    $DB->update_record('mooc', $update);
        
    $cir->close();
    $cir->cleanup(true);
    
    $url = new moodle_url('/mod/mooc/mark_completion.php',array('id' =>$moduleid, 'moocid'=> $moocid));
    redirect($url, get_string('marksuccessfully', 'mooc'), null, \core\output\notification::NOTIFY_SUCCESS);

}
// Print the header
echo $OUTPUT->header();
$moocname = get_string('markcomplete', 'mooc');
echo $OUTPUT->heading($moocname.' : '.get_string('uploaduserspreview', 'tool_uploaduser'));

$back = html_writer::link($returnurl, '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back' , array('class' => 'float-right lead'));
echo html_writer::tag('h2', $back, array('class' => 'page-title clearfix mb-5'));


// preview table data
$data = array();
$cir->init();
$linenum = 1; //column header is first line
$noerror = true; // Keep status of any error.
while ($linenum <= $previewrows and $fields = $cir->next()) {
    $linenum++;
    $rowcols = array();
    $rowcols['statuss'] = '';
    $rowcols['csv_line'] = $linenum;
    foreach ($fields as $key => $field) {
        $rowcols[$filecolumns[$key]] = s(trim($field));
    }
    
    $coursecontext = context_module::instance($moduleid);
    $systemusers = get_enrolled_users($coursecontext, '', 0, 'u.id', null, 0, 0);
    $allcourseusers = array();
    foreach($systemusers as $user){
        $allcourseusers[$user->id]= $user->id;
    }
    
    $record = $DB->get_record('user', array('email' => $rowcols['email'], 'idnumber' =>$rowcols['pfnumber']));
    if(!$record){
        $rowcols['statuss'] = get_string('uploadrecorderror', 'mooc');
        $noerror = false;
        $errordata[] = $rowcols;
    }
    if($record){
        if(!array_key_exists($record->id, $allcourseusers)){
            $rowcols['statuss'] = get_string('usernotincourse', 'mooc');
            $noerror = false;
            $errordata[] = $rowcols;
        }
    }
    
    if($noerror == true){
        $data[] = $rowcols;
    }else{    
        $data = $errordata;
    }
}
if ($fields = $cir->next()) {
    $data[] = array_fill(0, count($fields) + 2, '...');
}
$cir->close();

$table = new html_table();
$table->id = "uupreview";
$table->attributes['class'] = 'generaltable';
$table->tablealign = 'center';
$table->summary = get_string('uploaduserspreview', 'tool_uploaduser');
$table->head = array();
$table->data = $data;
$table->head[] = 'status';
$table->head[] = get_string('uucsvline', 'tool_uploaduser');
foreach ($filecolumns as $column) {
    $table->head[] = $column;
}
echo html_writer::tag('div', html_writer::table($table), array('class' => 'no-overflow mb-3 flexible-wrap'));

// Print the form if valid values are available
if ($noerror) {
    $mform2->display();
}else{
    echo html_writer::tag('h2', $back, array('class' => 'page-title clearfix mb-5'));
}

echo $OUTPUT->footer();
