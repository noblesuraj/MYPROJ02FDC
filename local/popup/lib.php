<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->libdir.'/completionlib.php');


function popup_file_selector_options($prefix, $optionfor = 'logo') {
    global $CFG;

    $prefix = clean_param($prefix, PARAM_ALPHA);
    // Check file exists.
//    $libpath = $CFG->dirroot . '/corplms/hierarchy/prefix/' . $prefix . '/lib.php';
    $functionname = $prefix . "_" . $optionfor . "_options";
    if (function_exists($functionname)) {
        return $functionname();
    }

    $accepted_types = preg_split('/\s*,\s*/', '.jpg,.gif,.png', -1, PREG_SPLIT_NO_EMPTY);
    foreach ($accepted_types as $i => $type) {
        if (substr($type, 0, 1) !== '.') {
            require_once($CFG->libdir . '/filelib.php');
            if (!count(file_get_typegroup('extension', $type))) {
                // It does not start with dot and is not a valid typegroup, this is most likely extension.
                $accepted_types[$i] = '.' . $type;
            }
        }
    }
    $options = array(
        'maxfiles' => 1,
        'maxbytes' => 5242880, // 5MB (2MB=2097152, 5MB=5242880, 10MB=10485760)
        'subdirs' => 0,
        'accepted_types' => $accepted_types,
        'context' => context_system::instance(),
    );
    return $options;
}


function popup_textfieldoptions(){
    $context = context_system::instance();
    $textfieldoptions = array('trusttext'=>true, 
                                'subdirs'=>true, 
                                'maxbytes'=>5242880, // 5MB (2MB=2097152, 5MB=5242880, 10MB=10485760) 
                                'maxfiles'=>1, 
                                'context'=>$context);
    
    return $textfieldoptions;
}


function local_popup_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = array()) {
    global $CFG, $DB;
    require_once("$CFG->libdir/resourcelib.php");

    $filename = array_pop($args);
//    $itemid = array_pop($args);
    $itemid = array_shift($args);

    $fs = get_file_storage();

    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';
    if (!$file = $fs->get_file($context->id, 'local_popup', $filearea, $itemid, $filepath, $filename) or $file->is_directory()) {
        send_file_not_found();
    }
// finally send the file
    send_stored_file($file, null, 0, $forcedownload, $options);
}

function category_visible_list($categories, $selectedid = null) {
    global $DB;

    foreach ($categories as $id => $name) {
        if (!$DB->get_record('course_categories', array('id' => $id, 'visible' => 1))) {
            unset($categories[$id]);
        }
    }

    return $categories;
}

function popupcustom_modal() {
    $modal = '';
    $modal .= html_writer::start_tag('div', array('id' => "basicModal", 'class' => "modal fade", 'role' => "dialog"));
    $modal .= html_writer::start_tag('div', array('class' => "modal-dialog"));
    $modal .= html_writer::start_tag('div', array('class' => "modal-content"));
    $modal .= html_writer::start_tag('div', array('class' => "modal-header"));
    $modal .= html_writer::tag('h5', '',array('class' => "modal-title"));
    $modal .= html_writer::start_tag('button', array('type' => "button", 'class' => "close dismiss", 'data-dismiss' => "modal"));
    $modal .= '<span aria-hidden="true">&times;</span>';
    $modal .= html_writer::end_tag('button');
    $modal .= html_writer::end_tag('div');
    $outdynamic = html_writer::tag('div', '', array('class' => 'modal-body-data'));
    $modal .= html_writer::tag('div', $outdynamic, array('class' => 'modal-body'));
    $modal .= html_writer::end_tag('div');
    $modal .= html_writer::end_tag('div');
    $modal .= html_writer::end_tag('div');
    return $modal;
    }

