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
 * @package    local_learningpointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../../config.php');
require_once('../lib.php');
require_once('../locallib.php');
require_once('program.class.php');
require_once('./forms/badge_form.php');
require_login();
$programid = optional_param('programid', 0, PARAM_INT);
$delete = optional_param('delete', 0, PARAM_INT);
$id = optional_param('id', 0, PARAM_INT);

global $DB;
$context = context_system::instance();
require_capability('local/learningpointsystem:manage_program', $context);
$PAGE->set_context($context);
$PAGE->set_pagelayout('admin');
$PAGE->set_url(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
$PAGE->set_title(get_string('badge', 'local_learningpointsystem'));
$PAGE->navbar->add(
    get_string('manageprogram', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/editprogram.php',
        ['id' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->navbar->add(
    get_string('managerules', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/editruleset.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->navbar->add(
    get_string('managepoint', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/editpoint.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->navbar->add(
    get_string('programenrollment', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/enrol.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->navbar->add(
    get_string('supervisorpoint', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/supervisorpoint.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
$PAGE->navbar->add(
    get_string('badge', 'local_learningpointsystem'),
    new moodle_url(
        '/local/learningpointsystem/classes/badge.php',
        ['programid' => $programid]
    ),
    navigation_node::TYPE_CUSTOM,
    'myprogram'
);
if ($delete && has_capability('local/learningpointsystem:manage_program', $PAGE->context)) {
    if ($setbadges = $DB->get_record('program_badges', ['id' => $delete])) {
        $fs = get_file_storage();
        $fs->delete_area_files($context->id, 'local_learningpointsystem', 'setbadgesimage', $setbadges->setid);
        $DB->delete_records('program_badges', ['id' => $setbadges->id]);
        \core\notification::info(get_string('badgedeleted', 'local_learningpointsystem'));
        redirect(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
    }
}
$params = [];
$params['programid'] = $programid;
$params['id'] = $id;
$defaultvalues = new stdClass();
if ($id) {
    $defaultvalues = $DB->get_record('program_badges', ['id' => $id]);
    file_prepare_standard_filemanager(
        $defaultvalues,
        'setbadgeimage',
        [],
        $context,
        'local_learningpointsystem',
        'setbadgesimage',
        $defaultvalues->setid
    );
}
$mform = new badge_form('', $params);
$mform->set_data($defaultvalues);
if ($mform->is_previous_clicked()) {
    redirect(new moodle_url('/local/learningpointsystem/classes/supervisorpoint.php', ['programid' => $programid]));
}
if ($data = $mform->get_data()) {
    $submitbutton = false;
    if (isset($data->submitbutton)) {
        $submitbutton = true;
    }
    $badegs = $DB->get_record('program_badges', ['programid' => $data->programid, 'setid' => $data->setid]);
    if (!$badegs) {
        $records = new stdClass();
        $records->setid = $data->setid;
        $records->childuserids = '';
        $records->programid = $data->programid;
        $records->badgename = $data->badgename;
        $records->filereference = $data->setbadgeimage_filemanager;
        $records->timemodified = time();
        $records->timecreated = time();
        $DB->insert_record('program_badges', $records);
        file_postupdate_standard_filemanager(
            $data,
            'setbadgeimage',
            [],
            $context,
            'local_learningpointsystem',
            'setbadgesimage',
            $data->setid
        );
        if ($submitbutton) {
            redirect(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
        } else {
            \core\notification::info(get_string('badgeinsert', 'local_learningpointsystem'));
            redirect(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
        }
    } else {
        $badegs->badgename = $data->badgename;
        $badegs->filereference = $data->setbadgeimage_filemanager;
        $badegs->timemodified = time();
        $badegs->childuserids = '';
        $DB->update_record('program_badges', $badegs);
        file_postupdate_standard_filemanager(
            $data,
            'setbadgeimage',
            [],
            $context,
            'local_learningpointsystem',
            'setbadgesimage',
            $badegs->setid
        );
        if ($submitbutton) {
            redirect(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
        } else {
            \core\notification::info(get_string('badgeupload', 'local_learningpointsystem'));
            redirect(new moodle_url('/local/learningpointsystem/classes/badge.php', ['programid' => $programid]));
        }
    }
}
echo $OUTPUT->header();
program_tabs($programid, 'badge');
$mform->display();
$badgeslist = $DB->get_records('program_badges', ['programid' => $programid]);
$renderer = $PAGE->get_renderer('local_learningpointsystem');
if ($badgeslist) {
    $renderer->badges_images_list($badgeslist);
} else {
    echo html_writer::tag(
        'div',
        get_string('nothingtodisplay', 'local_learningpointsystem'),
        ['class' => 'alert alert-info text-center mt-5']
    );
}
echo $OUTPUT->footer();
