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

require_once('../../config.php');
require_once('lib.php');
require_once('locallib.php');
require_once('./classes/program.class.php');
$programid = required_param('programid', PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
$userid = required_param('userid', PARAM_INT);
global $DB, $PAGE, $USER;
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('pointdashboard');
$title = get_string('myteamdashboard', 'local_learningpointsystem');
$PAGE->set_title($title);
$PAGE->set_url(new moodle_url('/local/learningpointsystem/teamuser.php', ['programid' => $programid, 'userid' => $userid]));

$backurl = new  moodle_url('/local/learningpointsystem/myteamprogress.php', ['programid' => $programid]);
echo $OUTPUT->header();
echo html_writer::tag('div', html_writer::link($backurl,
     '<i class="fa fa-arrow-left" aria-hidden="true"></i> Back to My Team'),
     ['class' => 'text-right mb-2 back-tabs']);
echo '<div class="db-page-title text-center"><h2>'.get_string('myteamdashboard', 'local_learningpointsystem').'</h2></div>';
$html = '';
if (empty($programid)) {
    echo $programid = '<div class="alert alert-info">You are not enrolled in any program program</div>';
} else {
    $users = program_teamenrolled_user_dropdown($programid);
    if (count($users) >= 1) {
        $select = new single_select(new moodle_url('/local/learningpointsystem/teamuser.php',
                  ['programid' => $programid]), 'userid', $users, $userid, []);
        $select->label = 'Select User: ';
        $select->formid = 'selectprogram';
        $content = $OUTPUT->container_start('db-selectprogrambox mt-3 mb-3 text-center');
        $content .= $OUTPUT->render($select);
        $content .= $OUTPUT->container_end();
        $html .= $content;
    }
    echo $html;
    $renderer = $PAGE->get_renderer('local_learningpointsystem');
    echo $renderer->dashboarddisplay($programid, $userid);
}
$PAGE->requires->js_call_amd('local_learningpointsystem/dashboard', 'setup');
echo $OUTPUT->footer();
