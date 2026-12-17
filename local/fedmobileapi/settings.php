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
 * Settings for local_fedmobileapi plugin.
 *
 * @copyright  2025 Ballistic Learning Pvt Ltd
 * @package   local_fedmobileapi
 * @author    Rakesh Kumar <rakesh.kumar@ballisticlearning.com>
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($hassiteconfig) {
    // Needs this condition or there is an error on the login page.
    $ADMIN->add('localplugins', new admin_category('local_fedmobileapi', new lang_string('pluginname', 'local_fedmobileapi')));

    $settings = new admin_settingpage('local_fedmobileapi_setting', get_string('setting', 'local_fedmobileapi'));

    $settings->add(new admin_setting_configtext(
        'local_fedmobileapi/validuntil_generate_user_token',
        'Validuntil',
        get_string('validuntil_generate_user_token_setting', 'local_fedmobileapi'),
        730,
        PARAM_INT
    ));

    $ADMIN->add('local_fedmobileapi', $settings);
}
