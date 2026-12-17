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

require_once('../../../config.php');
require_once('../lib.php');
require_once('./forms/editprogram_form.php');
require_once('program.class.php');
$id = optional_param('id', 0, PARAM_INT);
$programinfo = new program_info($id);
$program = '';
if ($id) {
    $program = $programinfo->get();
}
global $CFG, $DB;
require_login();
$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('dashboardtab');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/classes/editprogram.php'));
$PAGE->set_title(get_string('editprogram', 'local_learningpointsystem'));
$PAGE->navbar->add(get_string('manageprogram', 'local_learningpointsystem'),
        new moodle_url('/local/learningpointsystem/classes/editprogram.php', ['id' => $id]),
        navigation_node::TYPE_CUSTOM,
        'myprogram');
$mform = new editprogram_form('', ['id' => $id]);

if (isset($program->id)) {
    $data = new stdClass();
    $data->name = $program->name;
    $data->description = $program->intro;
    if (property_exists($program, 'interactions')) {
        $data->interactions = $program->interactions;
    } else {
        $data->interactions = null; // or set to a default value if necessary
    };
    $mform->set_data($data);
}
if ($mform->is_cancelled()) {
    redirect(new moodle_url('/local/learningpointsystem/index.php'));
} else if ($data = $mform->get_data()) {
    $program = new stdClass();
    $program->name = clean_param($data->name, PARAM_NOTAGS);
    $program->intro = clean_text($data->description);
    $program->interactions = clean_text($data->interactions);
    $program->visible = 1;
    $program->timemodified = time();
    if (empty($data->id)) {
        // Add new program.
        $program->timecreated = time();
        $sortorder = $DB->get_field('program', 'MAX(sortorder) + 1', []);
        $program->sortorder = !empty($sortorder) ? $sortorder : 1;
        $programid = $programinfo->add($program);
    } else {
        // Update existing program info.
        $programid = $data->id;
        $program->timemodified = time();
        $programinfo->update($program);
    }

    redirect(new moodle_url('/local/learningpointsystem/classes/editruleset.php', ['programid' => $programid]));
}

echo $OUTPUT->header();
echo html_writer::start_tag('div', ['class' => 'program-setup-container']);
program_tabs($id, 'program');
echo html_writer::start_tag('div', ['class' => 'tab-content']);
$mform->display();
echo html_writer::end_tag('div');
echo html_writer::end_tag('div');
$PAGE->requires->js_call_amd('local_learningpointsystem/learningpointsystem', 'setup');
echo $OUTPUT->footer();
