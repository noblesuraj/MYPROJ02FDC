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
global $DB, $OUTPUT, $PAGE;
$context = context_system::instance();
$setid = optional_param('setid', '', PARAM_RAW);
$delete = optional_param('delete', '', PARAM_RAW);
$action = optional_param('action', '', PARAM_RAW);
$courseid = optional_param('courseid', '', PARAM_RAW);
$move = optional_param('courseaction', '', PARAM_RAW);
$sortorder = optional_param('sortorder', '', PARAM_RAW);
$PAGE->set_context($context);
global $DB;
require_login();
switch ($action) {
    case 'deleterow':
        if (!empty($delete)) {
            $DB->delete_records('local_training_set_point', ['setidentity' => $delete]);
        }
        break;
    case 'deletesetcourse':
        if (!empty($delete) && $courseid) {
            $set = $DB->get_record('local_training_set', ['set_identity' => $delete], 'id');
            $DB->delete_records('local_training_rule_set', ['setid' => $set->id, 'course' => $courseid]);
            $param = ['setid' => $set->id];
            fix_training_sortorder('local_training_rule_set', $param);
        }
        break;
    case 'deleteset':
        if (!empty($delete)) {
            $set = $DB->get_record('local_training_set', ['set_identity' => $delete], 'id,training');
            $DB->delete_records('local_training_rule_set', ['setid' => $set->id]);
            $param = ['setid' => $set->id];
            fix_training_sortorder('local_training_rule_set', $param);
            $DB->delete_records('local_training_set', ['id' => $set->id]);
            $params = ['training' => $set->training];
            fix_training_sortorder('local_training_set', $params);
        }
        break;
    case 'movecourse':
        if (!empty($move)) {
               $tablename = 'local_training_rule_set';
               course_swap($tablename, $sortorder, $setid, $move);
        }
       break;
    default:
         require_capability('local/pointsystem:manage_training', $context);
         $setuniqueid = generate_unique_id();
         echo $OUTPUT->render_from_template('local_pointsystem/add_row', ['set_id' => $setuniqueid, 'id' => $setid]);
}
