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
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @author     Deependra Kumar Singh (deependra.singh@ballisticlearning.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');
$userid = optional_param('userid', 0, PARAM_INT);
$id = optional_param('learninghoursid', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_url('/local/learning_hours/mylearninghours.php');
require_login();
$PAGE->set_context($context);
$PAGE->set_title('My Learning hours');
$PAGE->set_pagelayout('standard');
$PAGE->set_heading(get_string('myteamlearninghours', 'local_learning_hours'));
echo $OUTPUT->header();
$username = '';
if ($userid) {
    $username = $DB->get_record('user', ['id' => $userid], 'CONCAT(firstname, " ", lastname) as fullname');
    echo '<div class="mytraining-page-title text-center"><h2>'.$username->fullname.
    get_string('learninghours', 'local_learning_hours').'</h2></div>';
} else {
    echo '<div class="mytraining-page-title text-center"><h2>'.get_string('mylearninghours', 'local_learning_hours').'</h2></div>';
}
$learninghours = $DB->get_records('learning_hours', ['visible' => 1]);
if (count($learninghours) > 1) {
    $options = [];
    $options += learning_hours_list($learninghours);
    if (!$id) {
        $learninghours = reset($learninghours);
        $id = $learninghours->id;
    }
    $params = [];
    if ($userid) {
        $params = ['userid' => $userid];
    }
    $select = new single_select(new moodle_url('/local/learning_hours/mylearninghours.php', $params),
    'learninghoursid', $options, $id, []);
    $select->label = get_string('selectlearning', 'local_learning_hours');
    echo html_writer::tag('div', $OUTPUT->render($select), ['class' => 'roledropdown text-center mb-3']);
} else {
    $learninghours = end($learninghours);
    $id = $learninghours->id;
}
if (!$userid) {
    $userid = $USER->id;
}
if ($id) {
    $renderer = $PAGE->get_renderer('local_learning_hours');
    echo $renderer->user_learning_hours_display($userid, $id);
} else {
    echo html_writer::tag('div', get_string('nothingtodisplay', 'local_learning_hours'),
    ['class' => 'alert alert-info text-center mt-5']);
}
echo $OUTPUT->footer();
