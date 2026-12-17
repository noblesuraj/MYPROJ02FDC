<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

use core_course_category;
require_once('../../config.php');
require_once($CFG->libdir . '/formslib.php');
require_once($CFG->libdir.'/adminlib.php');
require_once('lib.php');

/**
 * Page for creating or editing course category name/parent/description.
 *
 * When called with an id parameter, edits the category with that id.
 * Otherwise it creates a new category with default parent from the parent
 * parameter, which may be 0.
 *
 * @package    local_dashboard_manager
 * @copyright  2007 Nicolas Connault
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cateogry_selection_form extends moodleform {
    /**
     * Defines the form.
     */
    public function definition() {
        global $CFG, $PAGE, $DB;
        $context = context_system::instance();

        $mform = & $this->_form;
        $categoryid = $this->_customdata['catid'];
        $edit = $this->_customdata['editid'];
        $strrequired = get_string('required');
        $mform->addElement('header', '', get_string('createtile', 'local_dashboard_manager'));
        $mform->addElement('text', 'name', get_string('categoryname', 'local_dashboard_manager'), ['size' => 50]);
        $mform->setType('name', PARAM_NOTAGS);
        $mform->addRule('name', $strrequired, 'required');
        $options = [];
        if (has_capability('moodle/category:manage', context_system::instance()) || $categoryid == 0) {
            $options[0] = get_string('select', 'local_dashboard_manager');
        }
        if ($categoryid) {
            // Editing an existing category.
            $options += core_course_category::make_categories_list('moodle/category:manage', $categoryid);
            $options = filter_category_list($options);
            if (empty($options[$categoryid])) {
                // Ensure the the category parent has been included in the options.
                $options[$categoryid] = $DB->get_field('course_categories', 'name', ['id' => $categoryid, 'visible' => 1]);
            }

            $strsubmit = get_string('update');
        } else {
            // Making a new category.
            $options += core_course_category::make_categories_list('moodle/category:manage');
            $options = filter_category_list($options);
            $strsubmit = 'Save';
        }

        $mform->addElement('select', 'categoryid', 'Select Category:', $options);
        $mform->addRule('categoryid', 'Please Select At least one category', 'required');
        $categorylogooption = category_selector_options('category', 'logo');
        $mform->addElement('filemanager', 'categorylogo_filemanager', 'Upload Icon:', null, $categorylogooption);
        // Category Image.
        $categoryimageoption = category_selector_options('category', 'image');
        $mform->addElement('filemanager', 'categoryimage_filemanager', 'Upload Image:', null, $categoryimageoption);

        $mform->addElement('checkbox', 'enableroles', 'Allow roles');
        $roles = $DB->get_records('dashboard_roles', ['status' => 1]);
        $options = [];
        if ($roles) {
            foreach ($roles as $role) {
                $options[$role->id] = $role->fullname;
            }
        }
            $select = $mform->addElement('select', 'roles', 'Select roles', $options, ['size' => 10]);
            $select->setMultiple(true);
            $mform->disabledIf('roles', 'enableroles', 'notchecked');
            $mform->addElement('hidden', 'id', $edit);
            $mform->setType('id', PARAM_INT);
            $mform->addElement('hidden', 'editid', $edit);
            $mform->setType('editid', PARAM_INT);
            $mform->addElement('hidden', 'catid', $categoryid);
            $mform->setType('catid', PARAM_INT);
            $this->add_action_buttons(true, $strsubmit);
    }

    // Perform some extra moodle validation.
    /**
     * validation
     */
    public function validation($data, $files) {
        global $DB, $CFG;

        $errors = parent::validation($data, $files);
        if (isset( $data['categoryid']) && $data['categoryid'] == 0) {
            $errors['categoryid'] = "Please select the category.";
        }

        if (isset($data['enableroles'])) {
            if (empty($data['roles'])) {
                $errors['roles'] = 'Please select atleast one role.';
            }
        }
        return $errors;
    }

}

$edit = optional_param('editid', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$suspend = optional_param('suspend', 0, PARAM_INT);
$unsuspend = optional_param('unsuspend', 0, PARAM_INT);
$catid = optional_param('catid', 0, PARAM_RAW);
$id = optional_param('id', 0, PARAM_INT);
$move = optional_param('moveup', 0, PARAM_INT);
$down = optional_param('down', 0, PARAM_INT);
global $DB;
require_login();
$context = context_system::instance();
$PAGE->set_url('/local/dashboard_manager/dashboard_manager.php');
$PAGE->set_context($context);
$PAGE->set_title(get_string('pluginname', 'local_dashboard_manager'));
$PAGE->set_pagelayout('admin');
$PAGE->set_heading(get_string('managerheading', 'local_dashboard_manager'));
admin_externalpage_setup('local_dashboard_manager');
$arg = [];

$errorcode = get_string('invalidcategory', 'error');
if ($edit) {
    $category = $DB->get_record('category_selector', ['id' => $edit]);
    $category->enableroles = $category->roleenable;
    $category->roles = json_decode($category->rolesids);
    if (!$category) {
        throw new moodle_exception('invalidcategoryid', 'error');
    }
    $catid = $category->categoryid;
    if ($categorylogooption = category_selector_options('category', 'logo')) {
        file_prepare_standard_filemanager(
            $category,
            'categorylogo',
            $categorylogooption,
            $context,
            'local_dashboard_manager',
            'core_description', $catid
        );
    }
    if ($categoryimageoption = category_selector_options('category', 'image')) {
        file_prepare_standard_filemanager(
            $category,
            'categoryimage',
            $categoryimageoption,
            $context,
            'local_dashboard_manager',
            'cat_image',
            $catid
        );
    }
} else {
    $category = new stdClass();
}
if ($suspend) {
    $catsuspend = $DB->get_record('category_selector', ['id' => $suspend]);
    if ($catsuspend->suspended == 0) {
        $catsuspend->suspended = 1;
        $DB->update_record('category_selector', $catsuspend);
    }
    redirect($PAGE->url);
}
if ($unsuspend) {
    $catsuspend = $DB->get_record('category_selector', ['id' => $unsuspend]);
    if ($catsuspend->suspended == 1) {
        $catsuspend->suspended = 0;
        $DB->update_record('category_selector', $catsuspend);
    }
    redirect($PAGE->url);
}

if ($delete) {
    if ($DB->record_exists('category_selector_tabs', ['categoryid' => $catid])) {
        $DB->delete_records('category_selector_tabs', ['categoryid' => $catid]);
    }
     $DB->delete_records('category_selector', ['id' => $delete]);
     program_fixed_sortorder('category_selector');
    \core\notification::info(get_string('deletetile', 'local_dashboard_manager'));
     redirect($PAGE->url);
}
// Move tiles.
if ($move && !empty($id)) {
    $up = 'up';
    $tablename = "category_selector";
    $tilestatus = movetiles($tablename, $move, $id, $up);
    redirect($PAGE->url);
}
if ($down && !empty($id)) {
    $dwn = 'down';
    $tablename = "category_selector";
    $tilestatus = movetiles($tablename, $down, $id, $dwn);
    redirect($PAGE->url);
}
$mform = new cateogry_selection_form($PAGE->url, ['catid' => $catid, 'editid' => $edit]);
$mform->set_data($category);

if ($mform->is_cancelled()) {
    redirect($PAGE->url);
} else if ($data = $mform->get_data()) {

    $update = isset($data->submitbutton) && $data->submitbutton == 'Update' ? 1 : 0;
    if ($update) {
        if (!isset($data->categoryid)) {
            $category = $DB->get_record('category_selector', ['id' => $data->id]);
            $data->categoryid = $category->categoryid;
        }
        $categorydata = new stdClass();
        $categorydata->id = $data->id;
        $categorydata->name = $data->name;
        $categorydata->categoryid = $data->categoryid;
        $categorydata->roleenable = isset($data->enableroles) ? $data->enableroles : null;
        if (isset($data->enableroles)) {
            $categorydata->rolesids = json_encode($data->roles);
        }
        $DB->update_record('category_selector', $categorydata);
        $categoryid = $categorydata->categoryid;
        $message = get_string('updatemessage', 'local_dashboard_manager');
    } else {
        $categorydata = new stdClass();
        $sortorder = $DB->get_field('category_selector', 'MAX(sortorder) + 1', []);
        $categorydata->id = $data->id;
        $categorydata->name = $data->name;
        $categorydata->sortorder = !empty($sortorder) ? $sortorder : 1;
        $categorydata->categoryid = $data->categoryid;
        $categorydata->roleenable = isset($data->enableroles) ? $data->enableroles : null;
        $categorydata->rolesids = json_encode($data->roles);
        $DB->insert_record('category_selector', $categorydata);
        $categoryid = $data->categoryid;
        $message = get_string('insertmessage', 'local_dashboard_manager');
    }

    if (!empty($data->categorylogo_filemanager)) {
        $categorylogooption = category_selector_options('category', 'logo');
        file_postupdate_standard_filemanager(
            $data,
            'categorylogo',
            $categorylogooption,
            $context,
            'local_dashboard_manager',
            'core_description',
            $categoryid
        );
    }
    if (!empty($data->categoryimage_filemanager)) {
        $categoryimageoption = category_selector_options('category', 'image');
        file_postupdate_standard_filemanager(
            $data,
            'categoryimage',
            $categorylogooption,
            $context,
            'local_dashboard_manager',
            'cat_image',
            $categoryid
        );
    }
    redirect($PAGE->url, $message, null, \core\output\notification::NOTIFY_SUCCESS);

}
echo $OUTPUT->header();
$mform->display();
$categorynames = $DB->get_records('category_selector', [], 'sortorder');
$PAGE->requires->js('/local/dashboard_manager/tab_creation.js');

$wsoutput = $PAGE->get_renderer('local_dashboard_manager');
echo $wsoutput->tile_list($categorynames);
echo $wsoutput->custom_modal();
echo $OUTPUT->footer();

