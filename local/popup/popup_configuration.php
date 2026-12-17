<?php

require_once('../../config.php');
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->libdir . '/adminlib.php');
require_once('lib.php');
require_once('popupconfiguration_form.php');


$edit = optional_param('editid', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$suspend = optional_param('suspend', 0, PARAM_INT);
$unsuspend = optional_param('unsuspend', 0, PARAM_INT);
$id = optional_param('id', 0, PARAM_INT);

require_login();
global $DB, $CFG;
$context = context_system::instance();
$PAGE->set_url('/local/popup/popup_configuration.php');
$PAGE->set_context($context);
$PAGE->set_title(get_string('popupconfig', 'local_popup'));
$PAGE->set_pagelayout('admin');
$url = new moodle_url('/local/popup/popup_configuration.php');
$PAGE->requires->js_call_amd('local_popup/popup', 'popup');

if ($suspend) {
    $popupsuspend = $DB->get_record('popup_config', array('id' => $suspend));
    if ($popupsuspend->visible == 1) {
        $popupsuspend->visible = 0;
        $DB->update_record('popup_config', $popupsuspend);
    }
}
if ($unsuspend) {
        $popupunsuspend = $DB->get_record('popup_config', array('id' => $unsuspend));
        if ($popupunsuspend->visible == 0) {
            $popupunsuspend->visible = 1;
            $DB->update_record('popup_config', $popupunsuspend);
        }
    
    $DB->execute("UPDATE {popup_config} SET visible=0 WHERE id != ?", [$unsuspend]);
}

if ($delete) {
    $DB->delete_records('popup_config', array('id' => $delete));
    \core\notification::info(get_string('popupdelete', 'local_popup'));
    redirect($url);
}


$mform = new popup_form($PAGE->url, array('id' => $id));
if($id){
    $update_data = $DB->get_record('popup_config', array('id' => $id));
    if($update_data){
        $itemid = $update_data->id;
        $editoroptions = array('maxfiles' => EDITOR_UNLIMITED_FILES, 'maxbytes'=>$CFG->maxbytes, 'trusttext'=>false, 'noclean'=>true, 'context' => context_system::instance(), 'format' => $update_data->descriptionformat);
        $update_data =  file_prepare_standard_editor($update_data, 'description', $mform->get_description_editor_options(), $context, 'local_popup', 'description', $itemid);
    }
    $mform->set_data($update_data);
}
if ($mform->is_cancelled()) {
    redirect($PAGE->url);
} else if ($data = $mform->get_data()) {
    
    
    if ($id) {
        $data->course = $_POST['course'];
        $popupdata = new stdClass();
        $popupdata->id = $data->id;
        $popupdata->name = clean_param($data->name, PARAM_TEXT);
        $popupdata->description = $data->description_editor['text'];
        $popupdata->descriptionformat = $data->description_editor['format'];
        $course = (is_array($data->course))?implode(',',$data->course):'';
        $popupdata->category = $data->category;
        $popupdata->course = $course;
        $popupdata->startdate = $data->startdate;
        $popupdata->enddate = $data->enddate;
        $popupdata->timemodified = time();
        $DB->update_record('popup_config', $popupdata);
        $recordid = $id;
        $message = get_string('popupupdated', 'local_popup');
    } else {
        $currenttime = time();
        $popupdata = new stdClass();
        $popupdata->name = clean_param($data->name, PARAM_TEXT);
        $popupdata->description = $data->description_editor['text'];
        $popupdata->descriptionformat = $data->description_editor['format'];
        $course = implode(',',$data->course);
        $popupdata->category = $data->category;
        $popupdata->course = $course;
        $popupdata->startdate = $data->startdate;
        $popupdata->enddate = $data->enddate;
        $popupdata->timecreated = $currenttime;
        $popupdata->timemodified = $currenttime;
        $recordid = $DB->insert_record('popup_config', $popupdata, $returnid = true);
        $message = get_string('popupcreated', 'local_popup');
    }
    $context = context_system::instance();
    if(!empty($data->description_editor['text'])){
        $editoroptions = array('maxfiles' => EDITOR_UNLIMITED_FILES, 'maxbytes'=>$CFG->maxbytes, 'trusttext'=>false, 'noclean'=>true);
        $context = context_system::instance();
        if ($editoroptions) {
            $filearea = 'description';
            $itemid = $recordid;
            $record = $DB->get_record('popup_config', array('id' => $recordid));
            $data = file_postupdate_standard_editor($data, 'description', $mform->get_description_editor_options(), $context, 'local_popup', $filearea, $itemid);
            $data->id = $record->id;
            $data->course = $record->course;
            $DB->update_record('popup_config', $data);
        }
    }

    redirect($PAGE->url, $message, null, \core\output\notification::NOTIFY_SUCCESS);
}
echo $OUTPUT->header();
$ajaxurl = new moodle_url('/local/popup/ajax/ajaxdata.php');
echo "<input type='hidden' value='" . $ajaxurl . "' class='ajaxurl'>";

$mform->display();
$popuprecords = $DB->get_records('popup_config', array(), 'timecreated DESC');
$popuprenderer = $PAGE->get_renderer('local_popup');

echo html_writer::start_tag('div', array('class' => 'poplistlist-container'));
echo $OUTPUT->heading(count($popuprecords) . " Popup list");
echo $popuprenderer->popup_tiles_table($popuprecords);
echo html_writer::end_tag('div');
echo popupcustom_modal();
echo $OUTPUT->footer();