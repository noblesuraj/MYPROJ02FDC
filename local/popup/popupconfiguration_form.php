<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

require_once('../../config.php');
require_once($CFG->libdir . '/formslib.php');
require_once('lib.php');

class popup_form extends moodleform {

    function definition() {
        global $DB, $CFG, $USER;
        $mform = & $this->_form;
        $id = $this->_customdata['id'];
//        $editoroptions = $this->_customdata['editoroptions'];
        $editoroptions = '';
        $heading = ($id)?'Update Popup':'Create Popup';
        $mform->addElement('header', '', $heading);
        $mform->addElement('text', 'name', get_string('name','local_popup'), array('size' => 100));
        $mform->addRule('name', get_string('nameerror', 'local_popup'), 'required', '', 'client', false, false);
        $mform->setType('name', PARAM_TEXT);
                
        $mform->addElement('editor','description_editor', get_string('description','local_popup'), null, $this->get_description_editor_options());
        $mform->addRule('description_editor', get_string('descriptionerror', 'local_popup'), 'required', '', 'client', false, false);
        $mform->setType('description_editor', PARAM_TEXT);
        
        $category = core_course_category::make_categories_list('moodle/category:manage');
        $categories = array('0' => 'All');
        $categories += category_visible_list($category);
        $mform->addElement('select', 'category', get_string('category','local_popup'), $categories, array('id' => 'selectcategory'));
        
        
        $category = $DB->get_field('popup_config', 'category', array('id' => $id));
        $allcourses = ($category)? get_courses($category):get_courses();
       
        if($allcourses){
            foreach($allcourses as $course){
                if($course->visible ==1){
                $courses[$course->id] = $course->fullname;
                }
            }
            $size = 11;
        }else{
            $courses = array();
            $size = 1;
        }
        $select = $mform->addElement('select', 'course', get_string('course','local_popup'), $courses, array('id' => 'selectcourse', 'size' => $size));
        $select->setMultiple(true);
        
        $mform->addElement('date_selector', 'startdate', get_string('startdate','local_popup'));
        
        $mform->addElement('date_selector', 'enddate', get_string('enddate','local_popup'));
        
        
        $mform->addElement('hidden', 'id', $id, array('id' => 'popupid'));
        $mform->setType('id', PARAM_INT);
        
        $this->add_action_buttons(true, 'save');
    }
    
    public function get_description_editor_options() {
        global $CFG;
        $context = context_system::instance();
        $itemid = $this->_customdata['id'];
        return array(
            'maxfiles'  => EDITOR_UNLIMITED_FILES,
            'maxbytes'  => $CFG->maxbytes,
            'trusttext' => true,
            'context'   => $context,
            'subdirs'   => file_area_contains_subdirs($context, 'local_popup', 'description', $itemid),
        );
    }
    
    function validation($data, $files) {
        $errors = array();
        global $USER, $DB;

        if ($data['startdate'] > $data['enddate']) {
            $errors['startdate'] = get_string('startdateerror', 'local_popup');
        }
        if ($data['enddate'] < $data['startdate']) {
            $errors['enddate'] = get_string('enddateerror', 'local_popup');
        }
        
        return $errors;
    }

}