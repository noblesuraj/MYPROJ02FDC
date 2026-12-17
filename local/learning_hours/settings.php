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
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @author     Deependra Kumar Singh (deependra.singh@ballisticlearning.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
// Ensure the configurations for this site are set.
if ($hassiteconfig) {
    $ADMIN->add('localplugins', new admin_category('learning_hours', 'Learning Hours'));
    $settings = new admin_externalpage('addlearninghours', get_string('pluginname', 'local_learning_hours'),
    $CFG->wwwroot . '/local/learning_hours/index.php');
    $ADMIN->add('learning_hours', $settings);
}
