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
 * Definition of core event observers.
 *
 * The observers defined in this file are notified when respective events are triggered. All plugins
 * support this.
 *
 * For more information, take a look to the documentation available:
 *     - Events API: {@link http://docs.moodle.org/dev/Event_2}
 *     - Upgrade API: {@link http://docs.moodle.org/dev/Upgrade_API}
 *
 * @package   local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
$functions = [
    'local_learningpointsystem_get_activities_list' => [
        'classname' => 'local_learningpointsystem_external',
        'methodname' => 'get_activities',
        'description' => 'Get all activities of course',
        'classpath' => 'local/learningpointsystem/externallib.php',
        'type' => 'read',
        'ajax' => true,
        'capabilities' => 'local/learningpointsystem:manage_program',
    ],
    'local_learningpointsystem_get_program_users' => [
        'classname' => 'local_learningpointsystem_external',
        'methodname' => 'get_program_users',
        'classpath' => 'local/learningpointsystem/externallib.php',
        'description' => 'Get the list of potential users to enrol',
        'ajax' => true,
        'type' => 'read',
        'capabilities' => 'local/learningpointsystem:manage_program',
    ],
    'local_learningpointsystem_get_program_report' => [
        'classname' => 'local_learningpointsystem_external',
        'methodname' => 'get_program_report',
        'classpath' => 'local/learningpointsystem/externallib.php',
        'description' => 'Get the list of potential users to enrol',
        'ajax' => true,
        'type' => 'read',
        'capabilities' => 'local/learningpointsystem:manage_program',
    ],
    'local_learningpointsystem_get_is_report' => [
        'classname' => 'local_learningpointsystem_external',
        'methodname' => 'get_is_report',
        'classpath' => 'local/learningpointsystem/externallib.php',
        'description' => 'Get the list of course completion list',
        'ajax' => true,
        'type' => 'read',
        'capabilities' => 'local/learningpointsystem:manage_program',
    ],
];
