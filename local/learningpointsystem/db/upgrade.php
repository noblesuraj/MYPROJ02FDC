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
/**
 * Executes database upgrades for the local_learningpointsystem plugin.
 *
 * This function is called automatically when the plugin version is updated.
 * Use it to define upgrade steps using XMLDB functions.
 *
 * @param int $oldversion The version of the plugin currently installed.
 * @return bool True on success.
 */
function xmldb_local_learningpointsystem_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    if ($oldversion < 2020040700.01) {

        // Define table program_badges to be created.
        $table = new xmldb_table('program_badges');

        // Adding fields to table program_badges.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('programid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('setid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('badgename', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('filereference', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table program_badges.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Adding indexes to table program_badges.
        $table->add_index('setid', XMLDB_INDEX_NOTUNIQUE, ['setid']);

        // Conditionally launch create table for program_badges.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.01, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020040700.02) {

        // Define field hourspointenable to be added to set_learninghourspoint.
        $table = new xmldb_table('set_learninghourspoint');
        $field = new xmldb_field('hourspointenable', XMLDB_TYPE_INTEGER, '10', null, null, null, null, 'incompletionpoint');

        // Conditionally launch add field hourspointenable.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.02, 'local', 'learningpointsystem');
    }
    if ($oldversion < 2020040700.05) {

        // Define table user_enrolment_sync to be created.
        $table = new xmldb_table('program_enrolment_sync');

        // Adding fields to table user_enrolment_sync.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('programid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('syncstatus', XMLDB_TYPE_INTEGER, '2', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table user_enrolment_sync.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for user_enrolment_sync.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }
        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.05, 'local', 'learningpointsystem');
    }
    if ($oldversion < 2020040700.07) {

        // Define table program_teamuser_report to be created.
        $table = new xmldb_table('program_teamuser_report');

        // Adding fields to table program_teamuser_report.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('programid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table program_teamuser_report.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for program_teamuser_report.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.07, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020040700.08) {

        // Define field score to be added to program_set_completion.
        $table = new xmldb_table('program_set_completion');
        $field = new xmldb_field('score', XMLDB_TYPE_TEXT, null, null, null, null, null, 'status');

        // Conditionally launch add field score.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.08, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020040700.09) {

        // Define field score to be added to program_completion.
        $table = new xmldb_table('program_completion');
        $field = new xmldb_field('score', XMLDB_TYPE_TEXT, null, null, null, null, null, 'status');

        // Conditionally launch add field score.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.09, 'local', 'learningpointsystem');
    }
    if ($oldversion < 2020040700.11) {

        // Define field downloadtype to be added to program_teamuser_report.
        $table = new xmldb_table('program_teamuser_report');
        $field = new xmldb_field('downloadtype', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, 'userid');

        // Conditionally launch add field downloadtype.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.11, 'local', 'learningpointsystem');
    }
    if ($oldversion < 2020040700.13) {

        // Define field downloadtype to be added to program_user_report.
        $table = new xmldb_table('program_user_report');
        $field = new xmldb_field('downloadtype', XMLDB_TYPE_INTEGER, '10', null, null, null, 0, 'status');

        // Conditionally launch add field downloadtype.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.13, 'local', 'learningpointsystem');
    }
    if ($oldversion < 2020040700.14) {

        // Define table program_set_completion to be dropped.
        $table = new xmldb_table('program_set_completion');

        // Conditionally launch drop table for program_set_completion.
        if ($dbman->table_exists($table)) {
            $sql = "TRUNCATE TABLE {program_set_completion}";
            $DB->execute($sql);
        }
        // Define table program_set_completion to be dropped.
        $table = new xmldb_table('program_completion');
        // Conditionally launch drop table for program_set_completion.
        if ($dbman->table_exists($table)) {
            $sql = "TRUNCATE TABLE {program_completion}";
            $DB->execute($sql);
        }
        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.14, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020040700.18) {

        // Changing type of field perhours on table set_learninghourspoint to number.
        $table = new xmldb_table('set_learninghourspoint');
        $field = new xmldb_field('learninghours', XMLDB_TYPE_NUMBER, '10, 2', null, null, null, null, 'setid');

        // Launch change of type for field perhours.
        $dbman->change_field_type($table, $field);

        // Changing type of field perhours on table set_learninghourspoint to number.
        $table = new xmldb_table('set_learninghourspoint');
        $field = new xmldb_field('learningpoint', XMLDB_TYPE_NUMBER, '10, 2', null, null, null, null, 'learninghours');

        // Launch change of type for field perhours.
        $dbman->change_field_type($table, $field);

        // Changing type of field perhours on table set_learninghourspoint to number.
        $table = new xmldb_table('set_learninghourspoint');
        $field = new xmldb_field('perhours', XMLDB_TYPE_NUMBER, '10, 2', null, null, null, null, 'learningpoint');

        // Launch change of type for field perhours.
        $dbman->change_field_type($table, $field);

        // Changing type of field perhours on table set_learninghourspoint to number.
        $table = new xmldb_table('set_learninghourspoint');
        $field = new xmldb_field('point', XMLDB_TYPE_NUMBER, '10, 2', null, null, null, null, 'perhours');

        // Launch change of type for field perhours.
        $dbman->change_field_type($table, $field);

        // Changing type of field perhours on table set_learninghourspoint to number.
        $table = new xmldb_table('set_learninghourspoint');
        $field = new xmldb_field('incompletionpoint', XMLDB_TYPE_NUMBER, '10, 2', null, null, null, null, 'point');

        // Launch change of type for field perhours.
        $dbman->change_field_type($table, $field);

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020040700.18, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020070100) {

        // Define table selection_stages_log to be created.
        $table = new xmldb_table('usershierarchy_records');

        // Adding fields to table selection_stages_log.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '20', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('childuserids', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('totalchildusers', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table selection_stages_log.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch create table for useractivity_completedtime.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Seatcreation savepoint reached.
        upgrade_plugin_savepoint(true, 2020070100, 'local', 'learningpointsystem');
    }
    // Conditionally launch create table for selection_stages_log.
    if ($oldversion < 2020070100.2) {

        // Define table useractivity_completedtime to be created.
        $table = new xmldb_table('useractivity_completedtime');

        // Adding fields to table useractivity_completedtime.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('cmid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('programid', XMLDB_TYPE_INTEGER, '10', null, null, null, '0');
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('totalhours', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecompleted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table useractivity_completedtime.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for useractivity_completedtime.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Seatcreation savepoint reached.
        upgrade_plugin_savepoint(true, 2020070100.2, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020070100) {

        // Define table selection_stages_log to be created.
        $table = new xmldb_table('users_updatedhead_records');

        // Adding fields to table selection_stages_log.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '20', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('userhead', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('userheadidnumber', XMLDB_TYPE_CHAR, '255', null, null, null, null);
        $table->add_field('updated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table selection_stages_log.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);
        // Conditionally launch create table for selection_stages_log.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Seatcreation savepoint reached.
        upgrade_plugin_savepoint(true, 2020070100, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020070100.3) {

        // Define table alluseractivity_compltime to be created.
        $table = new xmldb_table('alluseractivity_compltime');

        // Adding fields to table alluseractivity_compltime.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('cmid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('totalhours', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('timecompleted', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table alluseractivity_compltime.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for alluseractivity_compltime.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020070100.3, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020070100.4) {

        // Define table program_learner_report to be created.
        $table = new xmldb_table('program_learner_report');

        // Adding fields to table program_learner_report.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('programid', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('downloadtype', XMLDB_TYPE_INTEGER, '10', null, null, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timemodified', XMLDB_TYPE_INTEGER, '20', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '20', null, XMLDB_NOTNULL, null, '0');
        // Adding keys to table program_learner_report.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for program_learner_report.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020070100.4, 'local', 'learningpointsystem');
    }

    if ($oldversion < 2020070102.1) {

        // Define table program to be created.
        $table = new xmldb_table('program');
        $index = new xmldb_index('visible', XMLDB_INDEX_NOTUNIQUE, ['visible']);

        // Adding index to table program.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Define table program_user_enrolment to be created.
        $table = new xmldb_table('program_user_enrolment');
        $index = new xmldb_index('program', XMLDB_INDEX_NOTUNIQUE, ['program']);

        // Adding index to table program_user_enrolment.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Define table program_set to be created.
        $table = new xmldb_table('program_set');
        $index = new xmldb_index('parentsetidentity', XMLDB_INDEX_NOTUNIQUE, ['parentsetidentity']);

        // Adding index to table program_set.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        $index = new xmldb_index('program', XMLDB_INDEX_NOTUNIQUE, ['program']);
        // Adding index to table program_set.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Define table program_completion to be created.
        $table = new xmldb_table('program_completion');
        $index = new xmldb_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);

        // Adding index to table program_completion.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        $index = new xmldb_index('programid', XMLDB_INDEX_NOTUNIQUE, ['programid']);
        // Adding index to table program_completion.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Define table set_learninghourspoint to be created.
        $table = new xmldb_table('set_learninghourspoint');
        $index = new xmldb_index('setid', XMLDB_INDEX_NOTUNIQUE, ['setid']);

        // Adding index to table set_learninghourspoint.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        $index = new xmldb_index('programid', XMLDB_INDEX_NOTUNIQUE, ['programid']);
        // Adding index to table set_learninghourspoint.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }
        $index = new xmldb_index('hourspointenable', XMLDB_INDEX_NOTUNIQUE, ['hourspointenable']);
        // Adding index to table set_learninghourspoint.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Define table program_set_completion to be created.
        $table = new xmldb_table('program_set_completion');
        $index = new xmldb_index('setid', XMLDB_INDEX_NOTUNIQUE, ['setid']);

        // Adding index to table program_set_completion.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        $index = new xmldb_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);
        // Adding index to table program_set_completion.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        // Define table program_user_report to be created.
        $table = new xmldb_table('program_user_report');
        $index = new xmldb_index('programid', XMLDB_INDEX_NOTUNIQUE, ['programid']);

        // Adding index to table program_user_report.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }

        $index = new xmldb_index('userid', XMLDB_INDEX_NOTUNIQUE, ['userid']);
        // Adding index to table program_user_report.
        if (!$dbman->index_exists($table, $index)) {
            $dbman->add_index($table, $index);
        }
        // Learningpointsystem savepoint reached.
        upgrade_plugin_savepoint(true, 2020070102.1, 'local', 'learningpointsystem');
    }
    if ($oldversion < 2020070106) {

        $table = new xmldb_table('auth_oauth2_sessions');

        // Fields
        $table->add_field('id', XMLDB_TYPE_INTEGER, '20', null, XMLDB_NOTNULL, XMLDB_SEQUENCE);
        $table->add_field('userid', XMLDB_TYPE_INTEGER, '20', null, XMLDB_NOTNULL);
        $table->add_field('sessionid', XMLDB_TYPE_CHAR, '256', null, XMLDB_NOTNULL);
        $table->add_field('id_token', XMLDB_TYPE_TEXT, null, null, null);
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '20', null, XMLDB_NOTNULL);

        // Keys
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Index
        $table->add_index('userid_idx', XMLDB_INDEX_NOTUNIQUE, ['userid']);

        // Create table if not exists
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(true, 2020070106, 'local', 'learningpointsystem');
    }

    return true;
}
