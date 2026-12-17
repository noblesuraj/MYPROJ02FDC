<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

defined('MOODLE_INTERNAL') || die();

require_once $CFG->libdir.'/formslib.php';

//UPload user form
class upload_usermark_form extends moodleform {
    function definition () {
        $mform = $this->_form;
        $moduleid = $this->_customdata['moduleid'];
        $moocid = $this->_customdata['moocid'];

        $mform->addElement('header', '', get_string('upload'));
        $url = new moodle_url('/mod/mooc/csvfile/Template for student status upload.csv', array());
        $mform->addElement('static', 'description', '', '<a href="'.$url.'">Download sample csv file</a>');

        $mform->addElement('filepicker', 'userfile', get_string('file'));
//        $mform->addHelpButton('userfile', 'upload_user_form', 'qtype_multichoice');
        $mform->addRule('userfile', null, 'required');
        

        $choices = csv_import_reader::get_delimiter_list();
        $mform->addElement('select', 'delimiter_name', get_string('csvdelimiter', 'tool_uploaduser'), $choices);
        if (array_key_exists('cfg', $choices)) {
            $mform->setDefault('delimiter_name', 'cfg');
        } else if (get_string('listsep', 'langconfig') == ';') {
            $mform->setDefault('delimiter_name', 'semicolon');
        } else {
            $mform->setDefault('delimiter_name', 'comma');
        }

        $choices = core_text::get_encodings();
        $mform->addElement('select', 'encoding', get_string('encoding', 'tool_uploaduser'), $choices);
        $mform->setDefault('encoding', 'UTF-8');

        $choices = array('10'=>10, '20'=>20, '100'=>100, '1000'=>1000, '100000'=>100000);
        $mform->addElement('select', 'previewrows', get_string('rowpreviewnum', 'tool_uploaduser'), $choices);
        $mform->setType('previewrows', PARAM_INT);
        $mform->setDefault('previewrows', 100);
        $mform->addElement('hidden', 'moduleid');
        $mform->setType('moduleid', PARAM_INT);
        $mform->setDefault('moduleid', $moduleid);
        $mform->addElement('hidden', 'moocid');
        $mform->setType('moocid', PARAM_INT);
        $mform->setDefault('moocid', $moocid);
        $this->add_action_buttons(true, get_string('uploadusers', 'tool_uploaduser'));
    }
}



class  upload_usermark_form1 extends moodleform {
    function definition () {
        global $CFG, $USER;

        $mform   = $this->_form;
        $columns = $this->_customdata['columns'];
        $data    = $this->_customdata['data'];


   
        // hidden fields
        $mform->addElement('hidden', 'id');
        $mform->setType('id', PARAM_INT);

        $mform->addElement('hidden', 'previewrows');
        $mform->setType('previewrows', PARAM_INT);
//        // upload settings and file
//        $mform->addElement('header', 'settingsheader', get_string('settings'));
//        $choices = array(UU_USER_ADDNEW     => get_string('uuoptype_addnew', 'tool_uploaduser'),
//                         UU_USER_ADD_UPDATE => get_string('uuoptype_addupdate', 'tool_uploaduser'),
//                         UU_USER_UPDATE     => get_string('uuoptype_update', 'tool_uploaduser'));
//        $mform->addElement('select', 'uutype', get_string('uuoptype', 'tool_uploaduser'), $choices);
        $mform->addElement('hidden', 'moduleid');
        $mform->setType('moduleid', PARAM_INT);
        $mform->addElement('hidden', 'moocid');
        $mform->setType('moocid', PARAM_INT);
        $this->add_action_buttons(true, get_string('uploadusers', 'tool_uploaduser'));
      
        $this->set_data($data);
    }


    /**
     * Server side validation.
     */
    function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $columns = $this->_customdata['columns'];
        return $errors;
    }


}