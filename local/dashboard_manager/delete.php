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
 * Delete a category selector tab.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');

require_login();

$tabid = required_param('delete', PARAM_INT);
$delete = optional_param('action', '', PARAM_ALPHANUM);

global $DB;

$tabdeleted = false;
if ($delete) {
    $tabdeleted = $DB->delete_records('category_selector_tabs', ['id' => $tabid]);
}

$url = new moodle_url('/local/dashboard_manager/dashboard_manager.php');

if ($tabdeleted) {
    redirect($url, 'Tab has been deleted.');
} else {
    redirect($url);
}

