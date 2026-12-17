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
require_once('training.class.php');
require_once('editpoint_form.php');
require_login();
$trainingid = optional_param('trainingid', 0, PARAM_INT);
$context = context_system::instance();
require_capability('local/pointsystem:manage_training', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/pointsystem/classes/editpoint.php', ['trainingid' => $trainingid]));
$PAGE->set_title(get_string('managepoint', 'local_pointsystem'));
$PAGE->navbar->add(get_string('managetraining', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/edittraining.php', ['id' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('managerules', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/editruleset.php', ['trainingid' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('managepoint', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/editpoint.php', ['trainingid' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
        $PAGE->requires->jquery();
$PAGE->requires->js('/local/pointsystem/addrow.js');
$PAGE->requires->js_call_amd('local_pointsystem/removerows', 'setup');
$mform = new editpoint_form('', ['trainingid' => $trainingid]);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/pointsystem/classes/editruleset.php', ['trainingid' => $trainingid]));
}

if ($data = $mform->get_data()) {
    global $DB;
    $sets = clean_param_array($_POST['set'], PARAM_NUMBER, true);
    foreach ($sets as $setid => $value) {
        if ($setexists = $DB->get_records('local_training_set_point', ['setid' => $setid])) {
            foreach ($setexists as $setrow) {
                update_set_points($setrow, $value);
            }
        } else {
            $setpoint = new stdClass();
            $setpoint->setid = $setid;
            $value['Incompletionpoint'] = isset($value['Incompletionpoint']) ? $value['Incompletionpoint'] : null;
            if ( $value['Incompletionpoint'] != null) {
                  $setpoint->incompletionpoint = $value['Incompletionpoint'];
            }
            unset($value['Incompletionpoint']);
            foreach ($value as $k => $v) {
                $setpoint->setidentity = $k;
                $setpoint->completionprogress = $v['condition'];
                $setpoint->completionpoint = $v['point'];
                $DB->insert_record('local_training_set_point', $setpoint);
            }
        }
    }
    if (isset($data->submitbutton)) {
        redirect(new moodle_url('/local/pointsystem/classes/enrol.php', ['trainingid' => $trainingid]));
    } else {
        redirect(new moodle_url('/local/pointsystem/classes/editpoint.php', ['trainingid' => $trainingid]));
    }
}
echo $OUTPUT->header();
show_tabs('trainingsetpoint');
$mform->display();
echo $OUTPUT->footer();
