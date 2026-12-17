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
 * activelearners.php
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');
require_once('classes/course_search_form.php');
$action = optional_param('action', '', PARAM_TEXT);
global $DB, $OUTPUT, $PAGE;
$context = context_system::instance();
$PAGE->set_context($context);
require_login();
require_capability('local/learningpointsystem:manage_program', $context);
$mform2 = new course_search_form();
ob_start();
$mform2->display();
$data = ob_get_contents();
ob_end_clean();
switch ($action) {
    case 'set':
        $setid = setgenerate_unique_id();
        echo $OUTPUT->render_from_template('local_learningpointsystem/program_set', ['set_id' => $setid]);
        break;
    case 'subset':
        $setid = optional_param('setid', 0, PARAM_TEXT);
        $subsetid = setgenerate_unique_id();
        echo $OUTPUT->render_from_template(
        'local_learningpointsystem/program_subset',
        ['subset_id' => $subsetid, 'setid' => $setid]
        );

        break;
    default:
}
