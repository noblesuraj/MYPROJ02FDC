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
 * Upgrade code for the local_dashboard_manager plugin.
 *
 * @package    local_dashboard_manager
 * @copyright  2024 Your Name <you@example.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade function for local_dashboard_manager plugin.
 *
 * @param int $oldversion The version we are upgrading from.
 * @return bool
 */
function xmldb_local_dashboard_manager_upgrade($oldversion) {
    global $DB;
    $dbman = $DB->get_manager();
    if ($oldversion < 2018051400.04) {

        // Define index cohortuserrole (unique) to be dropped form tool_cohortroles.
        $table = new xmldb_table('category_selector_tabs');
        $index = new xmldb_index('category_selector_tabs', XMLDB_INDEX_UNIQUE, ['courseid']);

        // Conditionally launch drop index cohortuserrole.
        if ($dbman->index_exists($table, $index)) {
            $dbman->drop_index($table, $index);
        }
        // Changing type of field courseid on table category_selector_tabs to text.
        $table = new xmldb_table('category_selector_tabs');
        $field = new xmldb_field('courseid', XMLDB_TYPE_TEXT, null, null, XMLDB_NOTNULL, null, null, 'name');

        // Launch change of type for field courseid.
        $dbman->change_field_type($table, $field);

        // Cohortroles savepoint reached.
        upgrade_plugin_savepoint(true, 2018051400.04, 'local', 'dashboard_manager');
    }
    if ($oldversion < 2018051400.09) {

        // Define table dashboard_roles to be created.
        $table = new xmldb_table('dashboard_roles');

        // Adding fields to table dashboard_roles.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('fullname', XMLDB_TYPE_CHAR, '255', null, XMLDB_NOTNULL, null, null);
        $table->add_field('shortname', XMLDB_TYPE_CHAR, '100', null, XMLDB_NOTNULL, null, null);
        $table->add_field('description', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('sortorder', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, null);
        $table->add_field('status', XMLDB_TYPE_INTEGER, '1', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('timecreated', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '0');

        // Adding keys to table dashboard_roles.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Adding indexes to table dashboard_roles.
        $table->add_index('fullname', XMLDB_INDEX_NOTUNIQUE, ['fullname']);

        // Conditionally launch create table for dashboard_roles.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dashboard_manager savepoint reached.
        upgrade_plugin_savepoint(true, 2018051400.09, 'local', 'dashboard_manager');
    }

    if ($oldversion < 2018051401) {

        // Define field roleenable to be added to category_selector.
        $table = new xmldb_table('category_selector');
        $field = new xmldb_field('roleenable', XMLDB_TYPE_INTEGER, '1', null, null, null, null, 'categoryid');

        // Conditionally launch add field roleenable.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        $field = new xmldb_field('rolesids', XMLDB_TYPE_TEXT, null, null, null, null, null, 'roleenable');

        // Conditionally launch add field rolesids.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        // Dashboard_manager savepoint reached.
        upgrade_plugin_savepoint(true, 2018051401, 'local', 'dashboard_manager');
    }
    if ($oldversion < 2018051401.02) {

        // Define table course_roleconfiguration to be created.
        $table = new xmldb_table('course_roleconfiguration');

        // Adding fields to table course_roleconfiguration.
        $table->add_field('id', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, XMLDB_SEQUENCE, null);
        $table->add_field('roleids', XMLDB_TYPE_TEXT, null, null, null, null, null);
        $table->add_field('courseid', XMLDB_TYPE_INTEGER, '11', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('categoryid', XMLDB_TYPE_INTEGER, '11', null, XMLDB_NOTNULL, null, '0');
        $table->add_field('allowrole', XMLDB_TYPE_INTEGER, '1', null, null, null, null);

        // Adding keys to table course_roleconfiguration.
        $table->add_key('primary', XMLDB_KEY_PRIMARY, ['id']);

        // Conditionally launch create table for course_roleconfiguration.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        // Dashboard_manager savepoint reached.
        upgrade_plugin_savepoint(true, 2018051401.02, 'local', 'dashboard_manager');
    }
    return true;
}
