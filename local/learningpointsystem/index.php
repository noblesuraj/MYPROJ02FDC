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
$programid = optional_param('id', 0, PARAM_INT);
$move = optional_param('moveup', 0, PARAM_INT);
$down = optional_param('down', 0, PARAM_INT);
$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('training');
$PAGE->set_title('Program List');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/index.php'));
$PAGE->requires->js_call_amd('local_learningpointsystem/learningpointsystem', 'setup');
if ($suspend) {
    $program = $DB->get_record('program', ['id' => $suspend]);
    if ($program->visible == 1) {
        $program->visible = 0;
        $DB->update_record('program', $program);
    }
    redirect(new moodle_url('/local/learningpointsystem/index.php'));
}
if ($unsuspend) {
    $program = $DB->get_record('program', ['id' => $unsuspend]);
    if ($program->visible == 0) {
        $program->visible = 1;
        $DB->update_record('program', $program);
    }
    redirect(new moodle_url('/local/learningpointsystem/index.php'));
}
if ($delete) {
    delete_program($delete);
    \core\notification::info(get_string('deleteprogram', 'local_learningpointsystem'));
    redirect(new moodle_url('/local/learningpointsystem/index.php'));
}

// Move program.
if ($move && !empty($programid)) {
    $up = 'up';
    $tablename = "program";
    $tilestatus = program_swaprecords($tablename, $move, $programid, $up);
}
if ($down && !empty($programid)) {
    $dwn = 'down';
    $tablename = "program";
    $tilestatus = program_swaprecords($tablename, $down, $programid, $dwn);
}
$programs = $DB->get_records('program', [], 'sortorder');

echo $OUTPUT->header();
$table = new html_table();
if ($programs) {
    $count = 0;
    $table->head = [get_string('name'), get_string('description'), get_string('action')];
    foreach ($programs as $program) {
        $data = [];
        $data[] = $program->name;
        $data[] = $program->intro;
        $count++;
        $buttons = [];
        if ($program->visible) {
            $buttons[] = html_writer::link(
                new moodle_url(
                    '/local/learningpointsystem/classes/editprogram.php',
                    ['id' => $program->id]
                ),
                html_writer::empty_tag(
                    'img',
                    [
                        'src' => $OUTPUT->image_url('t/edit'),
                        'alt' => get_string('edit'),
                        get_string('edit'),
                        'class' => 'smallicon',
                    ]
                )
            );
            $suspend = new moodle_url('/local/learningpointsystem/index.php', ['hide' => $program->id]);
            $buttons[] = html_writer::link(
                $suspend,
                html_writer::empty_tag(
                    'img',
                    [
                        'src' => $OUTPUT->image_url('t/hide'),
                        'alt' => get_string('hide'),
                        'title' => get_string('hide'),
                        'class' => 'smallicon',
                    ]
                )
            );
        } else {
            $unsuspend = $dlink = new moodle_url('/local/learningpointsystem/index.php', ['show' => $program->id]);
            $buttons[] = html_writer::link(
                $unsuspend,
                html_writer::empty_tag(
                    'img',
                    [
                        'src' => $OUTPUT->image_url('t/show'),
                        'alt' => get_string('show'),
                        'title' => get_string('show'),
                        'class' => 'smallicon',
                    ]
                )
            );
        }
        $moveup = html_writer::link(new moodle_url('/local/learningpointsystem/index.php',
                  ['moveup' => $program->sortorder, 'id' => $program->id]),
                  html_writer::empty_tag('img', ['src' => $OUTPUT->image_url('t/up'),
                  'alt' => get_string('up'), 'title' => get_string('up'), 'class' => 'smallicon']));
        $down = html_writer::link(new moodle_url('/local/learningpointsystem/index.php',
                  ['down' => $program->sortorder, 'id' => $program->id]),
                  html_writer::empty_tag('img', ['src' => $OUTPUT->image_url('t/down'),
                  'alt' => get_string('down'), 'title' => get_string('down'), 'class' => 'smallicon']));
        if ($count == 1) {
            $moveup = '';
            $buttons[] = $down;
        } else if ($count == count($programs)) {
            $down = '';
            $buttons[] = $moveup;
        } else {
            $buttons[] = $down;
            $buttons[] = $moveup;
        }
        $dlink = new moodle_url('/local/learningpointsystem/index.php', ['delete' => $program->id]);
        $buttons[] = html_writer::link($dlink, html_writer::empty_tag('img',
                     ['src' => $OUTPUT->image_url('t/delete'),
                     'alt' => get_string('delete'), 'title' => get_string('delete'),
                     'class' => 'smallicon']), ['class' => 'deleteprogram']);
        $data[] = implode('|', $buttons);
        $table->data[] = $data;
    }
}
echo $OUTPUT->single_button(new moodle_url('/local/learningpointsystem/classes/editprogram.php'),
              get_string('addprogram', 'local_learningpointsystem'), 'get');

if (!empty($table)) {
    echo html_writer::tag('p', '');
    echo html_writer::start_tag('div', ['class' => 'no-overflow program-table']);
    echo html_writer::table($table);
    echo html_writer::end_tag('div');
}
echo $OUTPUT->footer();
