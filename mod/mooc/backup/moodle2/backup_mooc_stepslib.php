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
 * @package   mod_mooc
 * @category  backup
 * @copyright 2010 onwards Eloy Lafuente (stronk7) {@link http://stronk7.com}
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

/**
 * Define all the backup steps that will be used by the backup_mooc_activity_task
 */

/**
 * Define the complete mooc structure for backup, with file and id annotations
 */
class backup_mooc_activity_structure_step extends backup_activity_structure_step {

    protected function define_structure() {

        // To know if we are including userinfo
        $userinfo = $this->get_setting_value('userinfo');

        // Define each element separated
        $mooc = new backup_nested_element('mooc', array('id'), array(
            'name', 'intro', 'introformat', 'content', 'contentformat',
            'legacyfiles', 'legacyfileslast','completionmark', 'display', 'displayoptions',
            'revision', 'timemodified'));
        
        $userstatus = new backup_nested_element('userstatus');

        $status = new backup_nested_element('status', array('id'), array(
            'userid', 'mooc', 'status', 'updatedby',
            'time'));

        // Build the tree
        $mooc->add_child($userstatus);
        $userstatus->add_child($status);

        // Define sources
        $mooc->set_source_table('mooc', array('id' => backup::VAR_ACTIVITYID));
        
        $status->set_source_table('mooc_userstatus', array('mooc' => backup::VAR_PARENTID));

        // Define id annotations
        $status->annotate_ids('user', 'userid');
        // (none)

        // Define file annotations
        $mooc->annotate_files('mod_mooc', 'intro', null); // This file areas haven't itemid
        $mooc->annotate_files('mod_mooc', 'content', null); // This file areas haven't itemid

        // Return the root element (page), wrapped into standard activity structure
        return $this->prepare_activity_structure($mooc);
    }
}
