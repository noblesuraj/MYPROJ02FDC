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
 * @package    local_pointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');
require_once('classes/course_search_form.php');
global $DB, $OUTPUT, $PAGE;
$context = context_system::instance();
$PAGE->set_context($context);
require_login();
require_capability('local/pointsystem:manage_training', $context);
$mform2 = new course_search_form();
ob_start();
$mform2->display();
$data = ob_get_contents();
ob_end_clean();
$setuniqueid = generate_unique_id();
 $test = [1, 3, 4, 5];
echo $OUTPUT->render_from_template('local_pointsystem/training_set', ['set_id' => $setuniqueid, 'names' => $test]);
