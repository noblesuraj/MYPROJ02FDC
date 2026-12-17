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
 * The local_learningpointsystem event.
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_learningpointsystem\event;
/**
 * The program_set_completion event class.
 *
 * @property-read array $other {
 *      Extra information about event.
 *
 *      - PUT INFO HERE
 * }
 *
 * @since     Moodle MOODLEVERSION
 * @copyright 2014 YOUR NAME
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 **/
class program_completion extends \core\event\base {
    /**
     * Initializes event data.
     *
     * Sets CRUD operation type and education level.
     *
     * @return void
     */
    protected function init() {
        // C(reate) r(ead) u(pdate) d(elete).
        $this->data['crud'] = 'c';
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING;
    }
      /**
       * Update user status records
       *
       */
    public static function program_completion_status($data) {
        global $DB;
        $params = [
            'context' => \context_user::instance($data['userid']),
        ];
        $data = (object) $data;
        $event = self::create($params);
        if ( $record = $DB->get_record_sql(
            "SELECT *
            FROM {program_completion}
            WHERE userid = :userid
                AND programid = :programid
            ORDER BY timecompleted DESC",
            [
                'userid'    => $data->userid,
                'programid' => $data->programid
            ],
            IGNORE_MULTIPLE
        )) {
                 $record->status = $data->status;
                 $record->score = $data->score;
                 $record->timecompleted = time();
                 $DB->update_record('program_completion', $record);
        } else {
            $DB->insert_record('program_completion', $data);
        }
        return $event;
    }
}
