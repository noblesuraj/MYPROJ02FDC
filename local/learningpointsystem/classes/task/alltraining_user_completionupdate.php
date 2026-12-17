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
use local_learningpointsystem\event\program_set_completion;
/**
 * user completion
 */
class alltraining_user_completionupdate extends \core\task\scheduled_task {
    /**
     * Return the task's name as shown in admin screens.
     *
     * @return string
     */
    public function get_name() {
        return get_string('trainingupdate', 'local_learningpointsystem');
    }
    /**
     * execute function
     */
    public function execute() {
        global $CFG, $DB;
        require_once($CFG->dirroot . '/local/learningpointsystem/lib.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/locallib.php');
        require_once($CFG->dirroot . '/local/learningpointsystem/classes/program.class.php');

        $sql = "select lastruntime from {task_scheduled} where classname like '%alltraining_user_completionupdate'";
        $lastruntime = $DB->get_field_sql($sql);

        $array = [];
        $sql = "select *, p.id from {program} p
        inner join {set_learninghourspoint} slhp
        on slhp.programid = p.id where visible = 1";
        $programs = $DB->get_records_sql($sql);
        if ($programs) {
            foreach ($programs as $program) {
                $sql = "select id, program from {program_set}
                where program = $program->id and parentsetidentity = 0 order by id desc";
                $sets = $DB->get_records_sql($sql);
                $array[$program->id]['sid'] = $sets;
                $sql = "select userid from {program_user_enrolment} as pue where pue.program = $program->id";
                $enrolledusers = $DB->get_records_sql($sql);
                foreach ($enrolledusers as $user) {
                    $sql = "select lastaccess from {user} where id = $user->userid";
                    $lastaccess = $DB->get_field_sql($sql);
                    if ($lastaccess > $lastruntime) {
                        $array[$program->id]['uid'][] = $user->userid;
                    }
                }
            }
        }
        foreach ($array as $pid => $set) {
            foreach ($set as $key => $value) {
                foreach ($value as $val) {
                    $setmaxhours = get_max_learninghours($val);
                    foreach ($set['uid'] as $userid) {
                        $userminutes = set_usercompleted_hours($val, $userid);
                        $userhours = hours_formating($userminutes);
                        if ($userhours != 00) {
                            if ($setmaxhours <= $userhours) {
                                if (is_learningpointenable($pid)) {
                                    $point = get_set_points($val, $userhours);
                                    $status = ($point->earnedpoint >= $point->maxpoint) ? 1 : 0;
                                    $scoreobject = new \stdClass();
                                    $scoreobject->point = $point;
                                    $scoreobject->hours = $userminutes;
                                    $data = [];
                                    $data['setid'] = $val->id;
                                    $data['program'] = $val->program;
                                    $data['userid'] = $userid;
                                    $data['status'] = $status;
                                    $data['score'] = json_encode($scoreobject);
                                    $event = program_set_completion::programset_completion_status_update($data);
                                    $event->trigger();
                                    // Program enrolment.
                                    $points = get_program_points($programid, $userid);
                                    // Program completion event based on point.
                                    $status = ($points->earnedpoint >= $points->maxpoint) ? 1 : 0;
                                    $data = [];
                                    $data['userid'] = $userid;
                                    $data['programid'] = $pid;
                                    $data['status'] = $status;
                                    $data['score'] = json_encode($points);
                                    $event = \local_learningpointsystem\event\program_completion::program_completion_status($data);
                                    $event->trigger();
                                } else {
                                    $displayhours = get_formatted_learninghours($val, $userhours);
                                    $status = ($userhours >= $displayhours->totalhours) ? 1 : 0;
                                    $data = [];
                                    $data['setid'] = $val->id;
                                    $data['program'] = $val->program;
                                    $data['userid'] = $userid;
                                    $data['status'] = $status;
                                    $usercompleted = new \stdClass();
                                    $usercompleted->completedhours = $userminutes;
                                    $data['score'] = json_encode($usercompleted);
                                    $event = program_set_completion::programset_completion_status_update($data);
                                    $event->trigger();

                                    $learninghours = program_learninghours($val->program, $userid);
                                    $programhours = $learninghours->completedhours;
                                    // Program completion event  based on learning hours.
                                    $status = program_completion_status($val->program, $userid);
                                    $data = [];
                                    $data['userid'] = $userid;
                                    $data['programid'] = $val->program;
                                    $data['status'] = $status;
                                    $data['score'] = json_encode($learninghours);
                                    $event = \local_learningpointsystem\event\program_completion::program_completion_status($data);
                                    $event->trigger();
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
