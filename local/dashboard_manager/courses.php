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
 * Courses listing page based on category and roles.
 *
 * @package   local_dashboard_manager
 * @copyright 2024 Your Name
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('lib.php');

$categoryid = optional_param('catid', 0, PARAM_INT);
$roleid = optional_param('roleid', 0, PARAM_INT);
$tabid = optional_param('tabid', 0, PARAM_INT);

$context = context_system::instance();
$PAGE->set_url(new moodle_url('/local/dashboard_manager/courses.php', ['catid' => $categoryid]));
$PAGE->set_context($context);
$PAGE->set_title(get_string('availablecourses', 'local_dashboard_manager'));
$PAGE->set_pagelayout('dashboardtab');
$PAGE->requires->js('/local/dashboard_manager/tab_creation.js');

require_login();

if (!$categoryid) {
    throw new moodle_exception('invalidcategory', 'error');
}

$category = $DB->get_record('category_selector', ['categoryid' => $categoryid]);
if (!$category) {
    throw new moodle_exception('invalidcategory', 'error');
}

$PAGE->set_heading($category->name);
$PAGE->navbar->add(get_string('dashboard', 'local_dashboard_manager'),
    new moodle_url('/local/dashboard_manager/index.php'), navigation_node::TYPE_CUSTOM);
$PAGE->navbar->add($category->name, null, navigation_node::TYPE_CONTAINER);

echo $OUTPUT->header();

$component = 'local_dashboard_manager';
$filearea = 'core_description';
$tileimage = get_courseimage_url($category, $component, $filearea);

echo html_writer::tag(
    'div',
    html_writer::empty_tag('img', ['src' => $tileimage, 'class' => 'catimage']) . $category->name,
    ['class' => 'tile-heading']
);

$tabs = $DB->get_records('category_selector_tabs', ['categoryid' => $categoryid]);
$options = get_roledropdown($categoryid);

if (!empty($tabs)) {
    if ($options && is_configured_rolefor_courses($categoryid)) {
        $options = ['0' => 'All'] + $options;
        $select = new single_select(
            new moodle_url('/local/dashboard_manager/courses.php', ['catid' => $categoryid]),
            'roleid',
            $options,
            $roleid,
            []
        );
        $select->label = get_string('selectrole', 'local_dashboard_manager');

        echo html_writer::tag('div', $OUTPUT->render($select), ['class' => 'roledropdown text-center mb-3']);
    }

    $tabcourses = $PAGE->get_renderer('local_dashboard_manager');
    echo $tabcourses->tabs($tabs, $roleid);
} else {
    if ($options && is_configured_rolefor_courses($categoryid)) {
        $options = ['0' => 'All'] + $options;
        $select = new single_select(
            new moodle_url('/local/dashboard_manager/courses.php', ['catid' => $categoryid]),
            'roleid',
            $options,
            $roleid,
            []
        );
        $select->label = get_string('selectrole', 'local_dashboard_manager');

        echo html_writer::tag('div', $OUTPUT->render($select), ['class' => 'roledropdown text-center mb-3']);
    }

    $allcourses = $PAGE->get_renderer('local_dashboard_manager');
    echo $allcourses->all_courses($categoryid, $roleid);
}

echo $OUTPUT->footer();
