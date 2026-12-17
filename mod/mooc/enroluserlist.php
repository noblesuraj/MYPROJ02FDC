<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require('../../config.php');
require_once('lib.php');
require_once($CFG->libdir . '/adminlib.php');

$id = optional_param('id', 0, PARAM_INT); // Course Module ID
$moocid = optional_param('moocid', 0, PARAM_INT); // Mooc instance ID
$status = optional_param('status', 0, PARAM_INT); // status
$format = optional_param('dataformat'," ", PARAM_TEXT);
$url = new moodle_url('/mod/mooc/enroluserlist.php');
require_login();
$PAGE->set_url($url);
//die;
$courseid = $DB->get_field('course_modules', 'course', array('id' =>$id)); 
$where = '';
if($status == COMPLETED){
    $where = " AND mu.status = 1";
}elseif ($status == NOTCOMPLETED){
    $where = " AND mu.status = 0";
}
$sql = "SELECT u.id, u.firstname, u.lastname, u.email, u.idnumber FROM {user} u 
        JOIN {user_enrolments} ue ON ue.userid = u.id
        JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = $courseid
        JOIN {course_modules} cm ON cm.id = $id AND cm.course = $courseid AND cm.instance = $moocid
        JOIN {mooc} m ON m.id = cm.instance  
        JOIN {mooc_userstatus} mu ON mu.mooc = m.id AND mu.userid = u.id  
        WHERE  u.deleted = 0 $where ORDER by u.id";
$users = $DB->get_records_sql($sql, null);
$allrecords = $DB->get_records_sql($sql, null);



//$coursecontext = context_module::instance($id);
//$users = get_enrolled_users($coursecontext);

if($users){
//    $userrolename = '--';
    foreach($users as $user){

//        if ($roles = get_user_roles($coursecontext, $user->id)) {
//            foreach ($roles as $role) {
//                $userrolename =  $role->shortname;
//            }
//        }

        $completionstatus = $DB->get_field('mooc_userstatus', 'status', 
                                array('mooc'=>$moocid, 'userid'=> $user->id));
        if($completionstatus == 1){
            $mark = 1;
            $statusrow = get_string('completed', 'mooc');
        }else{
            $mark = 0;
            $statusrow = get_string('notcompleted', 'mooc');
        }
        $data = array();
        $data['name'] = $user->firstname.' '.$user->lastname;
        $data['email'] = $user->email;
        $data['idnumber'] = $user->idnumber;
//        $data['role'] = $userrolename;
        $data['select'] = $mark;
        $data['status'] = $statusrow;
        
        if($status == COMPLETED && $mark == 1){
            $record[$user->id] = $data;
        }else if ($status == NOTCOMPLETED && $mark == 0){
            $record[$user->id] = $data;
        }else if ($status == 0){
            $record[$user->id] = $data;
        }
        
    }    
}
//print_object($record);
$headers = array('name', 'email', 'pfnumber', 'select', 'status');

$file_date = date("Y-m-d");
$moocname = $DB->get_field('mooc', 'name', array('id' => $moocid));
$filename = $moocname.'_userlist_'.$file_date;

$batchs = new ArrayObject($record);
$iterator = $batchs->getIterator();  

$i=0;
\core\dataformat::download_data($filename, $format, $headers, $iterator, function($user) use(&$i) {
    $i++;

    $data = array();
//    $data[] = $i;
    $data[] = $user['name'];
    $data[] = $user['email'];
    $data[] = $user['idnumber'];
    $data[] = $user['select'];
    $data[] = $user['status'];

    return $data;

});
exit;
