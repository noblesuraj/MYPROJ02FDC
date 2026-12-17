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
 * Index page for the Dashboard Manager plugin.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');

require_login();

$context = context_system::instance();
$edit = optional_param('edit', -1, PARAM_BOOL);

$PAGE->set_url('/local/dashboard_manager/index.php');
$PAGE->set_context($context);
$PAGE->set_title(get_string('dashboard', 'local_dashboard_manager'));
$PAGE->set_pagelayout('dashboard');
// $PAGE->set_heading('Create Category Link');

global $DB, $PAGE;
$PAGE->navbar->ignore_active();
$PAGE->navbar->add(get_string('dashboard', 'local_dashboard_manager'));
if (($edit != -1) && $PAGE->user_allowed_editing()) { // Set edit mode if permitted.
    $USER->editing = $edit;
}

echo $OUTPUT->header();

$categorylist = $DB->get_records('category_selector', [], 'sortorder'); // Retrieve category list.
$tilesmanager = $PAGE->get_renderer('local_dashboard_manager');

echo $tilesmanager->tiles($categorylist);
echo $OUTPUT->footer();
