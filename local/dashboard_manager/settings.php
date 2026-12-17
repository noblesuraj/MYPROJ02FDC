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
 * Index page for the Dashboard Manager plugin.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
// Ensure the configurations for this site are set.
defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // Add dashboard manager category to the admin settings tree.
    $ADMIN->add(
        'localplugins',
        new admin_category(
            'local_dashboard_manager_settings',
            get_string('dashboardconfig', 'local_dashboard_manager')
        )
    );

    // Add main plugin settings page.
    $settings = new admin_externalpage(
        'local_dashboard_manager',
        get_string('pluginname', 'local_dashboard_manager'),
        new moodle_url('/local/dashboard_manager/dashboard_manager.php')
    );
    $ADMIN->add('local_dashboard_manager_settings', $settings);

    // Add roles configuration page.
    $settings = new admin_externalpage(
        'dashboard_manager',
        get_string('addroles', 'local_dashboard_manager'),
        new moodle_url('/local/dashboard_manager/classes/addroles.php')
    );
    $ADMIN->add('local_dashboard_manager_settings', $settings);

    // Add role configuration page.
    $settings = new admin_externalpage(
        'roleconfiguration',
        get_string('configurerole', 'local_dashboard_manager'),
        new moodle_url('/local/dashboard_manager/classes/roleconfigure.php')
    );
    $ADMIN->add('local_dashboard_manager_settings', $settings);
}
