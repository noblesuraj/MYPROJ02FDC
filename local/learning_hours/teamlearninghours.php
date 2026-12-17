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
$page = optional_param('page', 0, PARAM_INT);
$perpage = optional_param('perpage', 15, PARAM_INT);
$id = optional_param('learningid', 0, PARAM_INT);
$context = context_system::instance();
$PAGE->set_url('/local/learning_hours/teamlearninghours.php');
require_login();
$PAGE->set_context($context);
$PAGE->set_title(get_string('myteamlearninghours', 'local_learning_hours'));
$PAGE->set_pagelayout('standard');
$PAGE->set_heading(get_string('learninghoursmanage', 'local_learning_hours'));
echo $OUTPUT->header();
$PAGE->requires->js_call_amd('local_learning_hours/team', 'init');
echo '<div class="mytraining-page-title text-center"><h2>'.get_string('myteamlearninghours',
'local_learning_hours').'</h2></div>';
$learninghours = $DB->get_records('learning_hours', ['visible' => 1]);
if ($learninghours) {
    if (is_team()) {
        if (count($learninghours) > 1) {
            $options = [];
            $options += learning_hours_list($learninghours);
            if (!$id) {
                $learninghours = reset($learninghours);
                $id = $learninghours->id;
            }
            $select = new single_select(new moodle_url('/local/learning_hours/teamlearninghours.php'),
            'learningid', $options, $id, []);
            $select->label = get_string('selectlearning', 'local_learning_hours');
            echo html_writer::tag('div', $OUTPUT->render($select), ['class' => 'roledropdown text-center mb-3']);
        } else {
            $learninghours = end($learninghours);
            $id = $learninghours->id;
        }
            $renderer = $PAGE->get_renderer('local_learning_hours');
            echo $renderer->get_user_team_learninghours($id, $USER->id, $page, $perpage);
    } else {
         echo html_writer::tag('div', get_string('nothingtodisplay', 'local_learning_hours'),
         ['class' => 'alert alert-info text-center mt-5']);
    }
} else {
      echo html_writer::tag('div', get_string('nothingtodisplay', 'local_learning_hours'),
      ['class' => 'alert alert-info text-center mt-5']);
}
echo $OUTPUT->footer();
