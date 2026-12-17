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

/**
 * Role configuration page for local_dashboard_manager.
 *
 * @package    local_dashboard_manager
 * @copyright  2024 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once('../lib.php');

global $DB;

$id = optional_param('id', 0, PARAM_INT);
$catid = optional_param('catid', 0, PARAM_INT);
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 10, PARAM_INT);
$suspend = optional_param('hide', 0, PARAM_INT);
$unsuspend = optional_param('show', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_title(get_string('addcourserestriction', 'local_dashboard_manager'));
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/dashboard_manager/classes/roleconfigure.php'));
$PAGE->navbar->add(
    get_string('configurerole', 'local_dashboard_manager'),
    new moodle_url('/local/dashboard_manager/classes/roleconfigure.php')
);

require_login();
admin_externalpage_setup('local_dashboard_manager');

echo $OUTPUT->header();
echo $OUTPUT->heading(get_string('tileandtabs', 'local_dashboard_manager'));

$sql = "SELECT * FROM {category_selector} WHERE suspended = 0 AND rolesids IS NOT NULL AND roleenable = 1";
$rolesavailable = $DB->get_records_sql($sql, []);

$tiles = get_tabs_and_tile($rolesavailable);

if ($tiles) {
    $wsoutput = $PAGE->get_renderer('local_dashboard_manager');
    echo $wsoutput->configured_category($tiles, $page, $perpage, count($tiles));
} else {
    echo html_writer::tag(
        'div',
        get_string('nothingtodisplay', 'local_dashboard_manager'),
        ['class' => 'alert alert-info text-center mt-5']
    );
}

echo $OUTPUT->footer();
