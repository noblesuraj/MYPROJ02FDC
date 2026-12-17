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

require_once('../../config.php');
require_once('lib.php');
$trainingid = optional_param('training', 0, PARAM_INT);
$download = optional_param('download', 0, PARAM_INT);
$userid = optional_param('userid', 0, PARAM_INT);
global $DB, $PAGE, $USER;
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_pagelayout('training');
$PAGE->set_title(get_string('leaderboard', 'local_pointsystem'));
$PAGE->set_url(new moodle_url('/local/pointsystem/leaderboard.php'));
if (empty($trainingid)) {
    $trainingid = get_first_enrolled_training();
}
$PAGE->navbar->add(get_string('leaderboard', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/leaderboard.php', ['training' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
if (!is_siteadmin()) {
        $PAGE->navbar->add(get_string('leaderboard', 'local_pointsystem'),
        new moodle_url('/local/pointsystem/leaderboard.php', ['training' => $trainingid]),
        navigation_node::TYPE_CUSTOM,
        'mytraining');
}
echo $OUTPUT->header();
echo '<div class="mytraining-page-title text-center"><h2>'.get_string('leaderboard', 'local_pointsystem').'</h2></div>';
if (empty($trainingid)) {
    echo $trainingid = '<div class="alert alert-info">You are not enrolled in any training program</div>';
} else {
    $renderer = $PAGE->get_renderer('local_pointsystem');
    echo $renderer->display_user_training($trainingid, $userid);
}

echo $OUTPUT->footer();
