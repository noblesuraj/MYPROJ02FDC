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
define('NO_REPLY', 1);
define('SEND_AS_ADMIN', 0);
/**
 * notification setting form class
 */
class notification_setting_form extends moodleform {
    /**
     * definition
     */
    public function definition() {
        $mform = $this->_form;
        $trainingid = $this->_customdata['trainingid'];
        $replychoices = [SEND_AS_ADMIN => get_string('sendasadmin', 'local_pointsystem'),
        NO_REPLY => get_string('sendasnoreply', 'local_pointsystem')];
        $mform->addElement('checkbox', 'active', 'Enable');
        $mform->addElement('select', 'sendas', 'Send as:', $replychoices);
        $mform->disabledIf('sendas', 'active', 'notchecked');
        $mform->addElement('date_selector', 'starttime', 'Start Date');
        $mform->disabledIf('starttime', 'active', 'notchecked');
        $options = ['optional' => false, 'defaultunit' => 86400];
        $mform->addElement('duration', 'sheduletime', get_string('schedule', 'local_pointsystem'), $options);
        $mform->disabledIf('sheduletime', 'active', 'notchecked');
        $editoroptions = ['maxfiles' => 0, 'maxbytes' => 0, 'trusttext' => false, 'forcehttps' => false, ''];
        $mform->addElement('editor', 'introduction', get_string('message', 'local_pointsystem'), null, $editoroptions);
        $mform->disabledIf('introduction', 'active', 'notchecked');
        $mform->addHelpButton('introduction',  'message', 'local_pointsystem');
        $mform->setDefault('introduction', ['text' => get_string('messagetext', 'local_pointsystem'),
                'format' => FORMAT_HTML]);
        $mform->addElement('filepicker', 'userfile', get_string('file'), null,
                   ['maxbytes' => 300, 'accepted_types' => '*']);
        $choices = csv_import_reader::get_delimiter_list();
        $mform->addElement('select', 'delimiter_name', get_string('csvdelimiter', 'local_pointsystem'), $choices);
        $choices = core_text::get_encodings();
        $mform->addElement('select', 'encoding', get_string('encoding', 'local_pointsystem'), $choices);
        $mform->setDefault('encoding', 'UTF-8');
        $mform->addElement('hidden', 'trainingid', $trainingid);
        $mform->setType('trainingid', PARAM_INT);
        $classarray = ['class' => 'form-submit'];
        $action[] = $mform->createElement('submit', 'previous', get_string('previous'), $classarray);
        $action[] = $mform->createElement('submit', 'save', 'Save', $classarray);
        $action[] = $mform->createElement('submit', 'finish', 'Finish', $classarray);
        $mform->addGroup($action, 'buttonar', '', [' '], false);
    }
    /**
     * previous clicked
     */
    public function is_previous_clicked() {
        $mform = & $this->_form;
        if ($mform->isSubmitted()) {
            if (optional_param('previous', 0, PARAM_RAW)) {
                return true;
            }
        }
        return false;
    }
    /**
     * Custom validation should be added here
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (isset($data['active']) &&$data['active'] == 1) {
            if ($data['sheduletime'] == 0) {
                $errors['sheduletime'] = 'Shedule Time must be greater than 0;';
            }
        }
        return $errors;
    }

}
