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
 * activelearners.php
 *
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
function xmldb_local_learning_hours_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2019110502.3) {

        // Define field programid to be added to learning_hours.
        $table = new xmldb_table('learning_hours');
        $field = new xmldb_field('programid', XMLDB_TYPE_TEXT, null, null, null, null, null, 'intro');

        // Conditionally launch add field programid.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Learning_hours savepoint reached.
        upgrade_plugin_savepoint(true, 2019110502.3, 'local', 'learning_hours');
    }

    if ($oldversion < 2019110502.4) {

        // Define table learning_hours to be created.
        $table = new xmldb_table('learning_hours');
        $index = new xmldb_index('visible', XMLDB_INDEX_NOTUNIQUE, ['visible']);

        // Adding index to table learning_hours.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Define table learning_hours_activities to be created.
        $table = new xmldb_table('learning_hours_activities');
        $index = new xmldb_index('learninghoursid', XMLDB_INDEX_NOTUNIQUE, ['learninghoursid']);

        // Adding index to table learning_hours_activities.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        $index = new xmldb_index('courseid', XMLDB_INDEX_NOTUNIQUE, ['courseid']);

        // Adding index to table learning_hours_activities.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }
        // Learning_hours savepoint reached.
        upgrade_plugin_savepoint(true, 2019110502.4, 'local', 'learning_hours');
    }

    return true;
}
