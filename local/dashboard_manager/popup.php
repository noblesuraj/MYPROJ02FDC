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
 * Index page for the Dashboard Manager plugin.
 *
 * @package    local_dashboard_manager
 * @copyright  2025 Your Name
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once(__DIR__ . '/lib.php');

require_login();

use core_course_category as coursecat;

$catid = required_param('catid', PARAM_INT);
$tabid = optional_param('tabid', 0, PARAM_INT);

global $DB, $OUTPUT;

$tabname = '';
if (!empty($catid)) {
    if ($tabid) {
        $tabrecord = $DB->get_record('category_selector_tabs', ['id' => $tabid]);
        $tabname = $tabrecord ? $tabrecord->name : '';
    }

    $category = $DB->get_record('category_selector', ['categoryid' => $catid]);
    $data = tabs_courses($catid);

    $out = '';
    $out .= html_writer::start_div('tabcontent');
    $out .= html_writer::div(
        'Tabs Name: ' . html_writer::empty_tag('input', [
            'type' => 'text',
            'id' => 'tabname',
            'class' => 'form-control',
            'name' => 'fname',
            'value' => $tabname,
        ]),
        'tabname'
    );
    $out .= html_writer::tag('h5', get_string('selectcourses', 'local_dashboard_manager'));
    $out .= html_writer::start_div('dbscroll');

    $categoryname = $DB->get_record('course_categories', [
        'id' => $catid,
        'visible' => 1,
    ], 'name');

    if ($categoryname) {
        $catcheckbox = html_writer::div(
            html_writer::tag('h5', $categoryname->name) .
            html_writer::tag('ul', get_category_courses($catid, $data, $tabid)),
            'catlv cat-level-1'
        );

        $cat = coursecat::get($catid)->get_children();
        $catcheckboxes = '';

        foreach ($cat as $k => $value) {
            $subcheckbox = '';
            $subcategoryname = $DB->get_record('course_categories', [
                'id' => $k,
                'visible' => 1,
            ], 'name');

            if (!empty($subcategoryname)) {
                $subcheckbox .= html_writer::div(
                    html_writer::tag('h5', $subcategoryname->name) .
                    html_writer::tag('ul', get_category_courses($k, $data, $tabid)),
                    'catlv cat-level-2'
                );

                $subcat = coursecat::get($k)->get_children();
                $subsubcheckbox = '';

                foreach ($subcat as $key => $id) {
                    $subsubname = $DB->get_record('course_categories', [
                        'id' => $key,
                        'visible' => 1,
                    ], 'name');

                    if (!empty($subsubname)) {
                        $subsubcheckbox .= html_writer::div(
                            html_writer::tag('h5', $subsubname->name) .
                            html_writer::tag('ul', get_category_courses($key, $data, $tabid)),
                            'catlv cat-level-3'
                        );

                        $subsubcat = coursecat::get($key)->get_children();

                        if (!empty($subsubcat)) {
                            $subsubsubcheck = '';

                            foreach ($subsubcat as $subcatid => $subvalue) {
                                $subsubsubname = $DB->get_record('course_categories', [
                                    'id' => $subcatid,
                                    'visible' => 1,
                                ], 'name');

                                if (!empty($subsubsubname)) {
                                    $subsubsubcheck .= html_writer::div(
                                        html_writer::tag('h5', $subsubsubname->name) .
                                        html_writer::tag('ul', get_category_courses($subcatid, $data, $tabid)),
                                        'catlv cat-level-4'
                                    );
                                }
                            }

                            $subsubcheckbox .= $subsubsubcheck;
                        }
                    }

                    $subcheckbox .= $subsubcheckbox;
                }
            }

            $catcheckboxes .= $subcheckbox;
        }

        $out .= $catcheckbox . $catcheckboxes;
        // Dscroll.
        $out .= html_writer::end_div();
        // Tabcontent.
        $out .= html_writer::end_div();
    } else {
        $out .= html_writer::div('Top category hidden');
    }

    $out .= html_writer::empty_tag('input', [
        'type' => 'hidden',
        'id' => 'custId',
        'name' => 'catid',
        'value' => $catid,
    ]);

    $out .= html_writer::empty_tag('input', [
        'type' => 'hidden',
        'id' => 'tabId',
        'name' => 'tabnameid',
        'value' => $tabid,
    ]);

    echo $out;
}
