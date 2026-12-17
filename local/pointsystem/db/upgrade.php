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
/**
 * plugin upgrade
 */
function xmldb_local_pointsystem_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();
    if ($oldversion < 2018110201.01) {

        // Define field instruction to be added to local_training_set.
        $table = new xmldb_table('local_training_set');
        $field = new xmldb_field('instruction', XMLDB_TYPE_TEXT, null, null, null, null, null, 'name');

        // Conditionally launch add field instruction.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.01, 'local', 'pointsystem');
    }

    if ($oldversion < 2018110201.03) {

        // Define field id to be added to changeme.
        $table = new xmldb_table('training_user_report');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('trainingid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch add field id.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dataprivacy savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.03, 'local', 'pointsystem');
    }
    if ($oldversion < 2018110201.04) {

        // Rename field status on table training_set_completion to NEWNAMEGOESHERE.
        $table = new xmldb_table('training_set_completion');
        $field = new xmldb_field('setcompletionpercentage', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null, 'userid');

        // Launch rename field status.
        $dbman->rename_field($table, $field, 'status');

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.04, 'local', 'pointsystem');
    }

    if ($oldversion < 2018110201.05) {

        // Define field setid to be added to training_set_completion.
        $table = new xmldb_table('training_set_completion');
        $field = new xmldb_field('training', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null, 'id');

        // Conditionally launch add field setid.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.05, 'local', 'pointsystem');
    }

    if ($oldversion < 2018110201.06) {

        // Define field id to be added to changeme.
        $table = new xmldb_table('training_completion');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('trainingid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_field('timecompleted', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch add field id.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dataprivacy savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.06, 'local', 'pointsystem');
    }

    if ($oldversion < 2018110201.07) {

        // Define field id to be added to changeme.
        $table = new xmldb_table('training_notificaion');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null, null);
        $table->add_field('training', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('sendas', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('starttime', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('sheduletime', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_field('message', XMLDB_TYPE_TEXT, null, null, null, null, null, null);
        $table->add_field('active', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('lastrun', XMLDB_TYPE_INTEGER, 10, null, null, null, 0, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, 10, null, null, null, 0, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch add field id.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dataprivacy savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.07, 'local', 'pointsystem');
    }
    if ($oldversion < 2018110201.08) {

        // Define field id to be added to changeme.
        $table = new xmldb_table('training_notificaion_log');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null, null);
        $table->add_field('training', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('notifystatus', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_field('notifytime', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch add field id.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dataprivacy savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.08, 'local', 'pointsystem');
    }
    if ($oldversion < 2018110201.11) {

        // Define field id to be added to changeme.
        $table = new xmldb_table('notify_user_list');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null, null);
        $table->add_field('training', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('pfnumber', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        $table->add_index('pfnumber', XMLDB_INDEX_UNIQUE, ['pfnumber']);
        // Conditionally launch add field id.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dataprivacy savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.11, 'local', 'pointsystem');
    }

    if ($oldversion < 2018110201.13) {
        global $DB;
        // Define field sortorder to be added to local_training.
        $table = new xmldb_table('local_training');
        $field = new xmldb_field('sortorder', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '1', 'name');

        // Conditionally launch add field sortorder.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.13, 'local', 'pointsystem');

        $trainings = $DB->get_records('local_training');
        $i = 1;
        foreach ($trainings as $training) {
             $query = "Update {local_training} SET sortorder=".$i." where id=".$training->id;
             $DB->execute($query);
             $i++;
        }
    }

    if ($oldversion < 2018110201.15) {
        global $DB;
        // Define field sortorder to be added to local_training.
        $table = new xmldb_table('local_training_set');
        $field = new xmldb_field('sortorder', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '1', 'set_identity');

        // Conditionally launch add field sortorder.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.15, 'local', 'pointsystem');

        $trainings = $DB->get_records('local_training_set');
        $i = 1;
        foreach ($trainings as $training) {
             $query = "Update {local_training_set} SET sortorder=".$i." where id=".$training->id;
             $DB->execute($query);
             $i++;
        }
    }
    if ($oldversion < 2018110201.22) {
        global $DB;
        // Define field sortorder to be added to local_training.
        $table = new xmldb_table('local_training_rule_set');
        $field = new xmldb_field('sortorder', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '1', 'setid');

        // Conditionally launch add field sortorder.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.22, 'local', 'pointsystem');

        $trainings = $DB->get_records('local_training');

        foreach ($trainings as $training) {
            $sets = $DB->get_records('local_training_set', ['training' => $training->id]);

            foreach ($sets as $set) {
                $courses = $DB->get_records('local_training_rule_set', ['setid' => $set->id]);
                $i = 1;
                foreach ($courses as $coourse) {
                    $query = "Update {local_training_rule_set} SET sortorder=" . $i . " where id=" . $coourse->id;
                    $DB->execute($query);
                    $i++;
                }
            }
        }
    }
    // Function to add set of activities.
    if ($oldversion < 2018110201.23) {

        // Define field completeactivities to be added to local_training_set.
        $table = new xmldb_table('local_training_set');
        $field = new xmldb_field('completeactivities', XMLDB_TYPE_INTEGER, '10', null, null, null, '0', 'completeany');

        // Conditionally launch add field completeactivities.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110201.23, 'local', 'pointsystem');
    }

    if ($oldversion < 2018110202.03) {

        // Changing type of field completionpoint on table local_training_set_point to number.
        $table = new xmldb_table('local_training_set_point');
        $field = new xmldb_field('completionpoint', XMLDB_TYPE_NUMBER, '10, 2', null, XMLDB_NOTNULL,
        null, null, 'completionprogress');

        // Launch change of type for field completionpoint.
        $dbman->change_field_type($table, $field);

        // Pointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2018110202.03, 'local', 'pointsystem');
    }

    // Team point table added.
    if ($oldversion < 2018110202.04) {

        // Define field id to be added to changeme.
        $table = new xmldb_table('training_teambasedpoint');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('trainingid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('teampoint', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch add field id.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dataprivacy savepoint reached.
        upgrade_plugin_savepoint(true, 2018110202.04, 'local', 'pointsystem');
    }
    /*
     * Team dowload report
     *
     */
    if ($oldversion < 2018110202.06) {

        // Define field id to be added to changeme.
        $table = new xmldb_table('training_teamuser_report');
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('trainingid', XMLDB_TYPE_INTEGER, '10', null, null, null, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, null);

        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch add field id.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dataprivacy savepoint reached.
        upgrade_plugin_savepoint(true, 2018110202.06, 'local', 'pointsystem');
    }
    return true;
}
