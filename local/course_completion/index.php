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
 * @package    local-course_completion
 * @author     Surendra Prasad <surendra.prasad@ballisticlearning.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// File: /local/course_completion/index.php
require_once('../../config.php');
require_once('lib.php');
require_once $CFG->dirroot.'/course/lib.php';
require_once $CFG->dirroot.'/course/format/lib.php';
require_once('course_completion_form.php');

$args   =   array();
$data = array();

$context = context_system::instance();
$PAGE->set_context($context);
require_login();
$PAGE->set_url('/local/course_completion/index.php');
$PAGE->set_title('Set course completion');
$PAGE->set_heading('Set course completion');
$PAGE->set_pagelayout('standard');
$PAGE->requires->js('/local/course_completion/module.js');
$returnurl  = new moodle_url('/local/course_completion/index.php');

if(!has_capability('local/course_completion:manage', $context)){
    print_error('accessDenied','admin');
}


$courseid	=	optional_param('course', 1, PARAM_INT);
$mform = new course_completion_form(null, array(
    'courseid' => $courseid,
));

 if ($mform->is_cancelled()) {
    redirect(new moodle_url('/local/course_completion/index.php'));
} else if ($fromform = $mform->get_data()) {
        local_course_completion_setinflightcourse_completion($fromform->course, $fromform->users, $fromform->modules);
        redirect(new moodle_url('/local/course_completion/index.php'), get_string('activity_success', 'local_course_completion'));
 }
 else {  
  $mform->set_data($data);
  echo $OUTPUT->header();
  echo html_writer::start_tag('h2', array('class'=>'heading'));
  echo get_string('course_completion', 'local_course_completion');
  echo html_writer::end_tag('h2');
  $mform->display();
  echo $OUTPUT->footer();
}
