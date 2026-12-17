<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

defined('MOODLE_INTERNAL') || die();


class local_popup_renderer extends plugin_renderer_base {
    
    // Funciton for display learning pillar tile list
    public function popup_tiles_table($popuprecords) {
        global $OUTPUT, $CFG, $DB;
        $strunsuspend = 'suspended';
        $strsuspend = 'suspend';
        $nooftiles = 0;
        $context = context_system::instance();
        if (!empty($popuprecords)) {

            $table = new html_table();
            $table->head = array(get_string('name', 'local_popup'), 
                                get_string('description', 'local_popup'),
                                get_string('course', 'local_popup'),
                                get_string('startdate', 'local_popup'),
                                get_string('enddate', 'local_popup'),
                                get_string('action', 'local_popup'));

            foreach ($popuprecords as $popup) {

                if (!$popup->visible) {
                    $suspendbutton = "<a href=\"popup_configuration.php?unsuspend=$popup->id&amp;sesskey=" . sesskey() . "\">" . html_writer::empty_tag('img', array('src' => $OUTPUT->image_url('t/show'), 'alt' => $strunsuspend, 'title' => 'Show', 'class' => 'icon')) . "</a>";
                } else {
                    $suspendbutton = "<a href=\"popup_configuration.php?suspend=$popup->id&amp;sesskey=" . sesskey() . "\">" . html_writer::empty_tag('img', array('src' => $OUTPUT->image_url('t/hide'), 'alt' => $strsuspend, 'title' => 'Hide', 'class' => 'icon')) . "</a>";
                }
                
                $edit = html_writer::link(new moodle_url('popup_configuration.php', array('id' => $popup->id)), html_writer::empty_tag('img', array('src' => $OUTPUT->image_url('t/edit'), 'alt' => get_string('edit'), 'title' => get_string('edit'), 'class' => 'icon')));
                $dlink = new moodle_url('/local/popup/popup_configuration.php', array('delete' => $popup->id));
                $deletebutton = html_writer::link('#', html_writer::empty_tag('img', array('src' => $OUTPUT->image_url('t/delete'), 'alt' => get_string('delete'), 'title' => get_string('delete'), 'class' => 'icon')), array('class' => 'deletepopup', 'popupid' => $popup->id));
                $messagetext = file_rewrite_pluginfile_urls($popup->description, 'pluginfile.php', $context->id, 'local_popup', 'description', $popup->id);
                $description = $messagetext;
                $popupname = $popup->name;
                $coursenames = array();
                $courseids = explode(',',$popup->course);
                foreach($courseids as $courseid){
                    $coursenames[] = $DB->get_field('course', 'fullname', array('id' => $courseid));
                }
                $coursename = implode(',<br>',$coursenames);
                $courses = $coursename;

                $startdate = date('d-M-Y', $popup->startdate);
                $enddate = date('d-M-Y', $popup->enddate);
                $table->data[] = array($popupname, $description, $courses, $startdate, $enddate,
                    $edit . $suspendbutton . $deletebutton
                );
                
                $nooftiles++;
            }
        } else {
            echo html_writer::tag('div', get_string('nopopupcreated', 'local_popup'), array('class' => 'alert alert-info'));
        }

        if (!empty($table)) {
            echo html_writer::table($table);
        }
    }
    
}