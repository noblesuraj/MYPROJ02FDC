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
require_once('supervisorpoint_form.php');
require_login();
$trainingid = optional_param('trainingid', 0, PARAM_INT);
$context = context_system::instance();
require_capability('local/pointsystem:manage_training', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/pointsystem/classes/supervisorpoint.php', ['trainingid' => $trainingid]));
$PAGE->set_title(get_string('trainingenrollment', 'local_pointsystem'));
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
$PAGE->navbar->add(get_string('trainingenrollment', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/enrol.php', ['trainingid' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
$PAGE->navbar->add(get_string('supervisorpoint', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/classes/supervisorpoint.php', ['trainingid' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
global $DB;
$point = $DB->get_record('training_supervisor_point', ['training' => $trainingid]);
$mform = new supervisorpoint_form('', ['trainingid' => $trainingid]);
$mform->set_data($point);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/pointsystem/classes/enrol.php', ['trainingid' => $trainingid]));
}
if ($data = $mform->get_data()) {
    $submitbutton = false;
    if (isset($data->submitbutton)) {
        $submitbutton = true;
    }
    if (!$supervisor = $DB->get_record('training_supervisor_point', ['training' => $data->trainingid])) {
        $records = new stdClass();
        $records->ninetoten = $data->ninetoten;
        $records->training = $data->trainingid;
        $records->seventoeight = $data->seventoeight;
        $records->fivetosix = $data->fivetosix;
        $records->twentyfivetofifty = $data->twentyfivetofifty;
        $records->lessthantwentyfive = $data->lessthantwentyfive;
        $DB->insert_record('training_supervisor_point', $records);
        if ($submitbutton) {
            redirect(new moodle_url('/local/pointsystem/classes/notification.php', ['trainingid' => $trainingid]));
        } else {
             \core\notification::info(get_string('insertrecord', 'local_pointsystem'));
            redirect(new moodle_url('/local/pointsystem/classes/supervisorpoint.php', ['trainingid' => $trainingid]));
        }
    } else {
        $records = new stdClass();
        $records->id = $supervisor->id;
        $records->ninetoten = $data->ninetoten;
        $records->training = $data->trainingid;
        $records->seventoeight = $data->seventoeight;
        $records->fivetosix = $data->fivetosix;
        $records->twentyfivetofifty = $data->twentyfivetofifty;
        $records->lessthantwentyfive = $data->lessthantwentyfive;
        $DB->update_record('training_supervisor_point', $records);
        if ($submitbutton) {
            redirect(new moodle_url('/local/pointsystem/classes/notification.php', ['trainingid' => $trainingid]));
        } else {
             \core\notification::info(get_string('updaterecord', 'local_pointsystem'));
            redirect(new moodle_url('/local/pointsystem/classes/supervisorpoint.php', ['trainingid' => $trainingid]));
        }
    }
}
echo $OUTPUT->header();
show_tabs('supervisorpoint');
$mform->display();
echo $OUTPUT->footer();
