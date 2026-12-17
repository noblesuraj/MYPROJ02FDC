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

defined('MOODLE_INTERNAL') || die;
require_once($CFG->libdir . '/formslib.php');
/**
 * enrol user in set form
 */
class enrol_user_in_set_form extends moodleform {
    /**
     * definition
     */
    public function definition() {
        global $DB, $CFG;
        $mform = $this->_form;
        $searchuser = $DB->get_records('user', ['suspended' => 0, 'deleted' => 0]);
        $userlists = [];
        foreach ($searchuser as $userlist) {
            $userlists[$userlist->id] = $userlist->username;
        }
        $options = [
            'multiple' => true,
            'noselectionstring' => get_string('noselection', 'form'),
        ];
        $mform->addElement('header', 'main', get_string('enrolmentoptions', 'enrol'));
        $mform->addElement('html', '<div class = "userlists">');
        $mform->addElement('autocomplete', 'userids', get_string('selectusers', 'local_pointsystem'), $userlists, $options);
        $mform->addElement('html', '</div>');
        $context = context_course::instance(SITEID);

        // Confirm the user can search for cohorts before displaying select.
        if (has_capability('moodle/cohort:manage', $context) || has_capability('moodle/cohort:view', $context)) {
            // Check to ensure there is at least one visible cohort before displaying the select box.
            // Ideally it would be better to call external_api::call_external_function('core_cohort_search_cohorts')
            // (which is used to populate the select box) instead of duplicating logic but there is an issue with globals
            // being borked (in this case $PAGE) when combining the usage of fragments and call_external_function().
            require_once($CFG->dirroot . '/cohort/lib.php');
            $availablecohorts = cohort_get_cohorts($context->id, 0, 1, '');
            $availablecohorts = $availablecohorts['cohorts'];
            if (!($context instanceof context_system)) {
                $availablecohorts = array_merge($availablecohorts,
                    cohort_get_available_cohorts($context, COHORT_ALL, 0, 1, ''));
            }
            if (!empty($availablecohorts)) {
                $options = ['contextid' => $context->id, 'multiple' => true];
                $mform->addElement('html', '<div class = "cohortlist">');
                $mform->addElement('cohort', 'cohortlist', get_string('selectcohorts', 'enrol_manual'), $options);
                $mform->addElement('html', '</div>');
            }
        }
        $roles = get_assignable_roles($context);
        $mform->addElement('select', 'roletoassign', get_string('assignrole', 'enrol_manual'), $roles);
        $mform->setDefault('roletoassign', 5);
    }

}
