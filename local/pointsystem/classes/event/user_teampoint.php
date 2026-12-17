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
 * The local_pointsystem event.
 *
 * @package    local_pointsystem
 * @copyright  2014 YOUR NAME
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
namespace local_pointsystem\event;
/**
 * The training_set_completion event class.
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
class user_teampoint extends \core\event\base {
    /**
     * init
     */
    protected function init() {
        $this->data['crud'] = 'c';
        $this->data['edulevel'] = self::LEVEL_PARTICIPATING;
    }
        /**
         * Update user status records
         */
    public static function user_teampoint_status($data) {
        global $DB;
        $params = [
            'context' => \context_user::instance($data['userid']),
        ];
        $data = (object) $data;
        $event = self::create($params);
        if ($record = $DB->get_record('training_teambasedpoint', ['userid' => $data->userid,  'trainingid' => $data->trainingid])) {
            if ($data->teampoint != $record->teampoint) {
                    $record->teampoint = $data->teampoint;
                    $DB->update_record('training_teambasedpoint', $record);
            }
        } else {
            $DB->insert_record('training_teambasedpoint', $data);
        }
        return $event;
    }
}
