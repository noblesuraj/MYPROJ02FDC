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

defined('MOODLE_INTERNAL') || die();

/**
 * Course restriction management page.
 *
 * This file provides functionality for managing course restrictions.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Gautam Sharma <gautam.sharma@ballisticlearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once(__DIR__ . '/../lib.php');
require_once(__DIR__ . '/edit_courserestrictions.php');

global $DB;
$id = optional_param('id', 0, PARAM_INT);
$catid = optional_param('catid', 0, PARAM_INT);
$tabid = optional_param('tabid', 0, PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 10, PARAM_INT);
$suspend = optional_param('hide', 0, PARAM_INT);
$unsuspend = optional_param('show', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_title(get_string('addcourserestriction', 'local_dashboard_manager'));
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/dashboard_manager/classes/courserestrictions.php', ['catid' => $catid, 'page' => $page]));
$PAGE->navbar->add(get_string(
    'configurerole', 'local_dashboard_manager'),
    new moodle_url('/local/dashboard_manager/classes/roleconfigure.php'));
$PAGE->navbar->add(get_string(
    'editconfigurerole', 'local_dashboard_manager'),
    new moodle_url('/local/dashboard_manager/classes/courserestrictions.php',
    ['catid' => $catid]));
require_login();
admin_externalpage_setup('local_dashboard_manager');
$editeddata = editrules($catid);
$mform = new edit_courserestrictions_form('', ['catid' => $catid, 'page' => $page, 'perpage' => $perpage, 'tabid' => $tabid]);
$mform->set_data($editeddata);
if ($mform->is_cancelled()) {
    // Handle form cancel operation, if cancel button is present on form.
    $url = new moodle_url('/local/dashboard_manager/classes/roleconfigure.php');
    redirect($url);
} else if ($fromform = $mform->get_data()) {
    global $DB;
    $catid = $fromform->catid;
    $page = $fromform->page;
    $data = $fromform;
    unset($fromform->allowroles);
    foreach ($fromform as $key => $value) {
        $courseid = explode('customrole_', $key);
        if (isset($courseid[1])) {
            $courserestrict = $DB->get_record('course_roleconfiguration', ['categoryid' => $catid, 'courseid' => $courseid[1]]);
            $role = new stdClass();
            $role->categoryid = $fromform->catid;
            if ($courserestrict && !empty($fromform->$key)) {
                $role->id = $courserestrict->id;
                $role->roleids = json_encode($fromform->$key);
                $role->allowrole = 1;
                $DB->update_record('course_roleconfiguration', $role);
            } else if (!$courserestrict && !empty($fromform->$key)) {
                $role->roleids = json_encode($fromform->$key);
                $role->allowrole = 1;
                $role->courseid = $courseid[1];
                $DB->insert_record('course_roleconfiguration', $role);
            } else if ($courserestrict && empty($fromform->$key)) {
                $role->id = $courserestrict->id;
                $role->allowrole = null;
                $DB->update_record('course_roleconfiguration', $role);
            }
        }
    }
    $params = [];
    $params['catid'] = $catid;
    $params['page'] = $page;
    if ($fromform->tabid) {
        $params['tabid'] = $fromform->tabid;
    }
    $url = new moodle_url('/local/dashboard_manager/classes/courserestrictions.php', $params);
    redirect($url);
}
echo $OUTPUT->header();
$totalcourse = get_cat_courses($catid);
echo $mform->display();
$baseurl = new moodle_url('/local/dashboard_manager/classes/courserestrictions.php', ['catid' => $catid]);
echo $OUTPUT->paging_bar(count($totalcourse), $page, $perpage, $baseurl);
echo $OUTPUT->footer();
