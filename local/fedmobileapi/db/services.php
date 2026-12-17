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
 * External web service functions for local_fedmobileapi.
 *
 * @package    local_fedmobileapi
 * @author     Rakesh Kumar <rakesh.kumar@ballisticlearning.com>
 * @copyright  2025 Ballistic Learning
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_fedmobileapi_generate_user_token' => [
        'classname'   => 'local_fedmobileapi_external',
        'methodname'  => 'generate_user_token',
        'description' => 'Generate user token',
        'classpath'   => 'local/fedmobileapi/externallib.php',
        'type'        => 'write',
        'ajax'        => true,
    ],
    'local_fedmobileapi_get_user_points' => [
        'classname'   => 'local_fedmobileapi_external',
        'methodname'  => 'get_user_points',
        'description' => 'Get courses user points',
        'classpath'   => 'local/fedmobileapi/externallib.php',
        'type'        => 'read',
        'ajax'        => true,
    ],
];
