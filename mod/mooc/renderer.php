<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

defined('MOODLE_INTERNAL') || die();

class mod_mooc_renderer extends plugin_renderer_base {
    
    function markcompletion_table($users, $moduleid, $moocid, $coursecontext, $totalusers, $page, $perpage, $courseid, $status){
        global $DB, $OUTPUT;
        $id = $moduleid;
        $table = new html_table();
        $table->attributes['class'] = 'table';
        $table->id = '';
        $table->head = array(
            '<input type ="checkbox" class="markallonpage" value=""> '.get_string('select','mooc'),
            get_string('status', 'mooc'),
            get_string('name','mooc'),
            get_string('email','mooc'),
            get_string('pfnumber','mooc')
        );
        if($users){
            $userrolename = '--';
            $context = CONTEXT_COURSE::instance($courseid);
            foreach($users as $user){

                if ($roles = get_user_roles($coursecontext, $user->id)) {
                    foreach ($roles as $role) {
                        if($context->id == $role->contextid){
                            $userrolename =  $role->shortname;
                        }
                    }
                }

                $completionstatus = $DB->get_field('mooc_userstatus', 'status', 
                                        array('mooc'=> $moocid, 'userid'=> $user->id));
                $statusrowsuccess = '<i class="fa fa-check text-success successrow" name ="successrow['.$completionstatus.']" value="'.$completionstatus.'"></i>';
                $statusrowdanger = '<i class="fa fa-close text-danger statusrow" value="'.$completionstatus.'"></i>';
                $marked = '<input type ="checkbox" class="mark_checkbox" name="select_user['.$user->id.']" value= '.$user->id.' checked>';
                $marked .= '<input type ="hidden" name="all_user['.$user->id.']" value= '.$user->id.' >';
                $unmarked = '<input type ="checkbox" class="mark_checkbox" name="select_user['.$user->id.']" value= '.$user->id.' >';
                $unmarked .= '<input type ="hidden" name="all_user['.$user->id.']" value= '.$user->id.' >';
                $username =   $user->firstname.' '.$user->lastname;              
                if($status == COMPLETED){
                    if($completionstatus == 1){
                        $mark = $marked;
                        $statusrow = $statusrowsuccess;
                        $table->data[] = array($mark, $statusrow, $username, $user->email, $user->idnumber );
                    }
                }else if($status == NOTCOMPLETED){
                    if($completionstatus == 0){
                        $mark = $unmarked;
                        $statusrow = $statusrowdanger;
                        $table->data[] = array($mark, $statusrow, $username, $user->email, $user->idnumber );
                    }
                }else{
                    if($completionstatus == 1){
                        $mark = $marked;
                        $statusrow = $statusrowsuccess;
                    }else{
                        $mark = $unmarked;
                        $statusrow = $statusrowdanger;
                    }
                    $table->data[] = array($mark, $statusrow, $username, $user->email, $user->idnumber);
                }
            }
            $out = '';
            $out .= '<form action="ajax.php?id=' . $id . '&&action=markcompletion&&moocid='.$moocid.'" method="post" id="selectedusers">';
            $out .= html_writer::start_tag('div', array('class' => 'no-overflow'));
            $out .= html_writer::table($table);
            $baseurl = new moodle_url('/mod/mooc/mark_completion.php', array('page' => $page, 'id' => $moduleid, 'moocid' => $moocid));
            $out .= $OUTPUT->paging_bar($totalusers, $page, $perpage, $baseurl);
            $out .= html_writer::end_tag('div');
            $out .= html_writer::start_tag('div', array('class' => 'bottom-action-btn'));
            $out .= html_writer::tag('input', "", array('type' => 'submit', 'id' => 'save_action', 'class' => 'btn btn-info select_user[]', 'name' => "save", 'value' => 'Save'));
            $cancelurl = new moodle_url('/mod/mooc/view.php',array('id' =>$id));
            $out .= html_writer::link($cancelurl, 'Cancel', array('class' => 'btn btn-secondary btn-rounded ml-1'));
            $out .= html_writer::end_tag('div');
            $out .= '</form>';
            $url = new moodle_url('/mod/mooc/enroluserlist.php', array('id' =>$id, 'moocid' => $moocid, 'status' => $status));
            $out .= $this->downloadtable_btn($url);

        }else{
            $out = html_writer::tag('div', get_string('notenroll', 'mooc'), array('class'=>'alert alert-info'));
        }

        return $out;
    }
    
    function downloadtable_btn($baseurl) {
        return $this->download_dataformat_selector(get_string('downloadas', 'table'), $baseurl->out_omit_querystring(), 'dataformat', $baseurl->params());
    }
}