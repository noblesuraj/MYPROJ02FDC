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

global $DB, $PAGE;

require_login();
$suspend = optional_param('hide', 0, PARAM_INT);
$unsuspend = optional_param('show', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$trainingid = optional_param('id', 0, PARAM_INT);
$move = optional_param('moveup', 0, PARAM_INT);
$down = optional_param('down', 0, PARAM_INT);
$context = context_system::instance();
require_capability('local/pointsystem:manage_training', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_title('Training List');
$PAGE->set_url(new moodle_url('/local/pointsystem/index.php'));
$PAGE->requires->js_call_amd('local_pointsystem/pointsystem', 'setup');
if ($suspend) {
    $training = $DB->get_record('local_training', ['id' => $suspend]);
    if ($training->visible == 1) {
        $training->visible = 0;
        $DB->update_record('local_training', $training);
    }
    redirect(new moodle_url('/local/pointsystem/index.php'));
}
if ($unsuspend) {
    $training = $DB->get_record('local_training', ['id' => $unsuspend]);
    if ($training->visible == 0) {
        $training->visible = 1;
        $DB->update_record('local_training', $training);
    }
    redirect(new moodle_url('/local/pointsystem/index.php'));
}
if ($delete) {
    delete_training($delete);
    \core\notification::info(get_string('deletetraining', 'local_pointsystem'));
    redirect(new moodle_url('/local/pointsystem/index.php'));
}

// Move Training.
if ($move && !empty($trainingid)) {
    $up = 'up';
    $tablename = "local_training";
    $tilestatus = swaprecords($tablename, $move, $trainingid, $up);
}
if ($down && !empty($trainingid)) {
    $dwn = 'down';
    $tablename = "local_training";
    $tilestatus = swaprecords($tablename, $down, $trainingid, $dwn);
}
$trainings = $DB->get_records('local_training', [], 'sortorder');

echo $OUTPUT->header();
$table = new html_table();
if ($trainings) {
    $count = 0;
    $table->head = [get_string('name'), get_string('description'), get_string('action')];
    foreach ($trainings as $training) {
        $data = [];
        $data[] = $training->name;
        $data[] = $training->intro;
        $count++;
        $buttons = [];
        if ($training->visible) {
            $buttons[] = html_writer::link(new moodle_url('/local/pointsystem/classes/edittraining.php',
            ['id' => $training->id]), html_writer::empty_tag('img',
            ['src' => $OUTPUT->image_url('t/edit'), 'alt' => get_string('edit'), get_string('edit'), 'class' => 'smallicon']));
            $suspend = new moodle_url('/local/pointsystem/index.php', ['hide' => $training->id]);
            $buttons[] = html_writer::link($suspend, html_writer::empty_tag('img',
            ['src' => $OUTPUT->image_url('t/hide'), 'alt' => get_string('hide'),
            'title' => get_string('hide'), 'class' => 'smallicon']));
        } else {
            $unsuspend = $dlink = new moodle_url('/local/pointsystem/index.php', ['show' => $training->id]);
            $buttons[] = html_writer::link($unsuspend, html_writer::empty_tag('img',
            ['src' => $OUTPUT->image_url('t/show'), 'alt' => get_string('show'),
            'title' => get_string('show'), 'class' => 'smallicon']));
        }
        $moveup = html_writer::link(new moodle_url('/local/pointsystem/index.php',
        ['moveup' => $training->sortorder, 'id' => $training->id]),
        html_writer::empty_tag('img', ['src' => $OUTPUT->image_url('t/up'),
        'alt' => get_string('up'), 'title' => get_string('up'), 'class' => 'smallicon']));
        $down = html_writer::link(new moodle_url('/local/pointsystem/index.php',
        ['down' => $training->sortorder, 'id' => $training->id]),
        html_writer::empty_tag('img', ['src' => $OUTPUT->image_url('t/down'),
        'alt' => get_string('down'), 'title' => get_string('down'), 'class' => 'smallicon']));
        if ($count == 1) {
            $moveup = '';
            $buttons[] = $down;
        } else if ($count == count($trainings)) {
            $down = '';
            $buttons[] = $moveup;
        } else {
            $buttons[] = $down;
            $buttons[] = $moveup;
        }
        $dlink = new moodle_url('/local/pointsystem/index.php', ['delete' => $training->id]);
        $buttons[] = html_writer::link($dlink, html_writer::empty_tag('img',
        ['src' => $OUTPUT->image_url('t/delete'), 'alt' => get_string('delete'),
        'title' => get_string('delete'), 'class' => 'smallicon']), ['class' => 'deletetraining']);
        $data[] = implode('|', $buttons);
        $table->data[] = $data;
    }
}
echo $OUTPUT->single_button(new moodle_url('/local/pointsystem/classes/edittraining.php'),
get_string('addtraining', 'local_pointsystem'), 'get');

if (!empty($table)) {
    echo html_writer::tag('p', '');
    echo html_writer::start_tag('div', ['class' => 'no-overflow training-table']);
    echo html_writer::table($table);
    echo html_writer::end_tag('div');
}
echo $OUTPUT->footer();
