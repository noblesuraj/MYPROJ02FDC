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

require_once('../../../config.php');
require_once('../lib.php');
require_once('edittraning_form.php');
require_once('training.class.php');
$id = optional_param('id', 0, PARAM_INT);
$traininginfo = new training_info($id);
$training = '';
if ($id) {
    $training = $traininginfo->get();
}
global $CFG, $DB;
require_login();
$context = context_system::instance();
require_capability('local/pointsystem:manage_training', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/pointsystem/classes/edittraining.php'));
$PAGE->set_title(get_string('edittraining', 'local_pointsystem'));
$PAGE->navbar->add(get_string('managetraining', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/edittraining.php', ['id' => $id]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$mform = new edittraining_form('', ['id' => $id]);

if (isset($training->id)) {
    $data = new stdClass();
    $data->name = $training->name;
    $data->description = $training->intro;
    $mform->set_data($data);
}
if ($mform->is_cancelled()) {
    redirect(new moodle_url('/local/pointsystem/index.php'));
} else if ($data = $mform->get_data()) {
    $training = new stdClass();
    $training->name = $data->name;
    $training->intro = $data->description;
    $training->visible = 1;
    $training->timemodified = time();
    if (empty($data->id)) {
        // Add new training.
        $training->timecreated = time();
        $sortorder = $DB->get_field('local_training', 'MAX(sortorder) + 1', []);
        $training->sortorder = !empty($sortorder) ? $sortorder : 1;
        $trainingid = $traininginfo->add($training);
    } else {
        // Update existing training info.
        $trainingid = $data->id;
        $training->timemodified = time();
        $traininginfo->update($training);
    }

    redirect(new moodle_url('/local/pointsystem/classes/editruleset.php', ['trainingid' => $trainingid]));
}

echo $OUTPUT->header();
echo html_writer::start_tag('div', ['class' => 'training-setup-container']);
show_tabs('training');
echo html_writer::start_tag('div', ['class' => 'tab-content']);
$mform->display();
echo html_writer::end_tag('div');
echo html_writer::end_tag('div');
echo $OUTPUT->footer();
