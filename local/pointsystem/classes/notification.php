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
require_once('notification_setting_form.php');
require_once($CFG->libdir . '/csvlib.class.php');
require_once('manage_table.php');
require_login();
$trainingid = optional_param('trainingid', 0, PARAM_INT);
$perpage = optional_param('perpage', '20', PARAM_INT);
$context = context_system::instance();
require_capability('local/pointsystem:manage_training', $context);
$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/pointsystem/classes/notification.php', ['trainingid' => $trainingid]));
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('notification', 'local_pointsystem'));
global $DB;
$PAGE->requires->js_call_amd('local_pointsystem/manage', 'init');
$record = [];
if ($trainingid) {
    $record = $DB->get_record('training_notificaion', ['training' => $trainingid]);
    if ($record) {
        $record->introduction['text'] = $record->message;
    }
}
$stdfields = ['id', 'training', 'pfnumber'];
$prffields = ['firstname', 'lastname', 'email'];
$returnurl = new moodle_url('/local/pointsystem/classes/notification.php', ['trainingid' => $trainingid]);
$mform = new notification_setting_form('', ['trainingid' => $trainingid]);
$mform->set_data($record);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/pointsystem/classes/supervisorpoint.php', ['trainingid' => $trainingid]));
}
if ($data = $mform->get_data()) {
    if (isset($data->finish)) {
        redirect(new moodle_url('/local/pointsystem/index.php'));
    }
    $infodata = '';
    if (!$record = $DB->get_record('training_notificaion', ['training' => $data->trainingid])) {
        if (!isset($data->active)) {
            $data->active = 0;
            $data->sendas = NO_REPLY;
        } else {
            \core\notification::info(get_string('enablenotification', 'local_pointsystem'));
        }
        $data->training = $data->trainingid;
        $data->message = $data->introduction['text'];
        $data->timecreated = time();
        $DB->insert_record('training_notificaion', $data);
        $infodata = $data;
    } else {
        if (!isset($data->active)) {
            $data->active = 0;
            \core\notification::info(get_string('disablednotification', 'local_pointsystem'));
        } else {
            \core\notification::info(get_string('enablenotification', 'local_pointsystem'));
        }
        $record->message = $data->introduction['text'];
        $record->sheduletime = $data->sheduletime;
        $record->active = $data->active;
        $record->sendas = $data->sendas;
        $record->timemodified = time();
        $DB->update_record('training_notificaion', $record);
        $infodata = $record;
    }

    $iid = csv_import_reader::get_new_iid('uploaduser');
    $cir = new csv_import_reader($iid, 'uploaduser');

    $content = $mform->get_file_content('userfile');

    $readcount = $cir->load_csv_content($content, $data->encoding, $data->delimiter_name);
    $csvloaderror = $cir->get_error();
    unset($content);
    if (is_null($csvloaderror)) {

        require_once($CFG->dirroot . '/local/pointsystem/locallib.php');
        // Test if columns ok.
        $filecolumns = uu_validate_user_upload_columns($cir, $stdfields, $prffields, $returnurl);
        // Continue to form2.
        // Init csv import helper.
        $cir->init();
        $linenum = 1; // Column header is first line.
        $validation = [];
        while ($line = $cir->next()) {
            $linenum++;

            $user = new stdClass();
            // Add fields to user object.
            foreach ($line as $keynum => $value) {
                if (!isset($filecolumns[$keynum])) {
                    // This should not happen.
                    continue;
                }
                $key = $filecolumns[$keynum];

                $user->$key = trim($value);
            }

            if ($existinuser = $DB->get_record('user', ['idnumber' => $user->pfnumber, 'suspended' => 0, 'deleted' => 0])) {
                $user->training = $trainingid;
                $user->timecreated = time();
                $user->userid = $existinuser->id;
                if (!$record = $DB->get_record('notify_user_list', ['userid' => $user->userid,
                'training' => $user->training, 'pfnumber' => $user->pfnumber])) {
                    $DB->insert_record('notify_user_list', $user);
                }
            }
        }
    }
    $cir->close();
    $cir->cleanup(true);
    redirect(new moodle_url('/local/pointsystem/classes/notification.php', ['trainingid' => $trainingid]));
}
echo $OUTPUT->header();
show_tabs('notification');
$mform->display();
$url = new moodle_url('/local/pointsystem/classes/notification.php', ['trainingid' => $trainingid, 'perpage' => $perpage]);
$participanttable = new local_notification_userlist($trainingid);
$participanttable->define_baseurl($url);
ob_start();
$participanttable->out($perpage, true);
$participanttablehtml = ob_get_contents();
ob_end_clean();
echo html_writer::tag('p', get_string('participantscount', 'local_pointsystem', $participanttable->totalrows));
echo $participanttablehtml;
echo $OUTPUT->footer();
