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
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systemss
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');

global $DB, $PAGE, $CFG;

require_login();
$page = optional_param('page', 0, PARAM_INT);
$gettask = optional_param('gettask', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/userheadsync.php'));
$PAGE->set_title('User Head Sync');
$PAGE->requires->js_call_amd('local_learningpointsystem/quickheadsync', 'init');
$PAGE->set_context(context_system::instance());
echo $OUTPUT->header();
require_capability('local/learningpointsystem:manage_program', $context);
if (has_capability('local/learningpointsystem:manage_program', $PAGE->context)) {
    $renderout = $PAGE->get_renderer('local_learningpointsystem');
    $renderout->userheaddata($page, $gettask);
}
echo $OUTPUT->footer();
