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

namespace local_learningpointsystem\task;
/**
 * Scheduled task for syncing user enrolments to courses based on program settings.
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class user_enrolment_sync extends \core\task\scheduled_task {

    /**
     * Return the task's name as shown in admin screens.
     *
     * @return string
     */
    public function get_name() {
        return get_string('enrolmentsync', 'local_learningpointsystem');
    }
    /**
     * Execute enrolment sync task:
     * - Fetch unsynced program enrolments.
     * - Enrol users into all courses of the program.
     * - Mark sync status as complete.
     *
     * @return void
     */
    public function execute() {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
        $records = $DB->get_records('program_enrolment_sync', ['syncstatus' => 0]);
        if ($records) {
            foreach ($records as $record) {
                    $programid = $record->programid;
                    $roleid = 5; // Every user enroll as student.
                    $courseids = get_programset_courses_id($programid);
                    $programusers = $DB->get_records_menu('program_user_enrolment', ['program' => $programid], '', 'id, userid');
                if ($programusers) {
                        $userenrolment = userenrol__intocourse($courseids, $programusers, $roleid, $programid);
                        $record->programid = $programid;
                        $record->syncstatus = 1;
                        $record->timemodified = time();
                        $DB->update_record('program_enrolment_sync', $record);
                } else {
                        $record->syncstatus = 1;
                        $record->timemodified = time();
                        $DB->update_record('program_enrolment_sync', $record);
                }
            }
        }
    }

}
