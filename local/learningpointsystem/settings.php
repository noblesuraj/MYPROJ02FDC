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
 * Moodle's Fed Campus theme, an example of how to make a Bootstrap theme
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @author Amit Singh <web.amitsingh@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if ($hassiteconfig) {
    $ADMIN->add('localplugins', new admin_category('learningpointsystem', 'Learning Point'));
    $settings = new admin_externalpage(
        'addroles',
        get_string('configureroles', 'local_learningpointsystem'),
        $CFG->wwwroot . '/local/learningpointsystem/configurerole.php'
    );
    $ADMIN->add('learningpointsystem', $settings);
    $ADMIN->add(
        'users',
        new admin_externalpage(
            'userheadsync',
            new lang_string('userheadsync', 'local_learningpointsystem'),
            $CFG->wwwroot . '/local/learningpointsystem/userheadsync.php'
        )
    );
}
