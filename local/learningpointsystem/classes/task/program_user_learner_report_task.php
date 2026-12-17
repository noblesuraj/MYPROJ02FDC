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

namespace local_learningpointsystem\task;

/**
 * An example of a scheduled task.
 */
class program_user_learner_report_task extends \core\task\scheduled_task {

    /**
     * Return the task's name as shown in admin screens.
     *
     * @return string
     */
    public function get_name() {
        return get_string('learnerdownload', 'local_learningpointsystem');
    }
    /**
     * execute function
     */
    public function execute() {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/locallib.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/classes/program.class.php');

        $requests = $DB->get_records('program_learner_report', ['status' => 0]);
        if ($requests) {
            foreach ($requests as $data) {
                $userid = $data->userid;
                if ($data->downloadtype == SELECTED_TEAM_DOWNLOAD) {
                    user_program_learner_report_export($data->programid, $userid, $data->downloadtype);
                }
                if ($data->downloadtype == FULL_TEAM_DOWNLOAD) {
                    $files = [];
                    $programs = $DB->get_records('program', ['visible' => 1]);
                    if ($programs) {
                        foreach ($programs as $program) {
                            $programuser = $DB->record_exists('program_user_enrolment', ['program' => $program->id]);
                            if (!$programuser) {
                                continue;
                            }
                            $result = allprogram_learner_report_export($program->id, $userid);

                            $files[$result['filepath']] = $result['filename'];
                        }
                    }

                    $path = make_temp_directory('program/alllearnerprogramreport/');
                    $zippath = $CFG->tempdir . '/program/alllearnerprogramadmin' . $userid . '.zip';
                    $zip = "/usr/bin/zip -rj $zippath $path ";
                    $zipcommandtorun = sprintf($zip);
                    $runzip = exec($zipcommandtorun);
                    $filename = 'All_training_learner_report' . date("l jS \of F Y h:i A", time()) . '.zip';
                    $context = \context_user::instance($userid);
                    $fileinfo = [
                        'contextid' => $context->id,
                        'component' => 'local_learningpointsystem', // Mod_[your-mod-name].
                        'filearea' => 'alllearnersreport', // Arbitrary string.
                        'itemid' => $userid, // Use a unique id in the context of the filearea and you should be safe.
                        'filepath' => '/', // Virtual path.
                        'filename' => $filename];      // Virtual filename.
                    $filestorage = get_file_storage();
                    $file = $filestorage->get_file($fileinfo['contextid'],
                            $fileinfo['component'], $fileinfo['filearea'],
                            $fileinfo['itemid'], $fileinfo['filepath'], $fileinfo['filename']);
                    if ($file) {
                        $file->delete();
                        $file = $filestorage->create_file_from_pathname($fileinfo, $zippath);
                    } else {
                        $file = $filestorage->create_file_from_pathname($fileinfo, $zippath);
                    }
                    foreach ($files as $key => $file) {
                        if (file_exists($key)) {
                            unlink($key);
                            unset($files[$key]);
                        }
                    }
                    if (file_exists($zippath)) {
                        unlink($zippath);
                    }
                    $sql = 'UPDATE {program_learner_report} SET status=1 ,
                    timemodified=' . time() . ' WHERE programid=:program AND userid=:userid';
                    $params = ['program' => $data->programid, 'userid' => $userid, 'downloadtype' => $data->downloadtype];
                    $DB->execute($sql, $params);
                }
            }
        }
    }

}
