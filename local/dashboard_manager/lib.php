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

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');
require_once($CFG->dirroot . '/course/classes/category.php');

/**
 * Returns options for the category selector.
 *
 * @param string $prefix A prefix to be added to option keys.
 * @param string $optionfor (optional) Specifies the type of option, defaults to 'logo'.
 * @return array The options array for the category selector.
 */
function category_selector_options($prefix, $optionfor = 'logo') {
    global $CFG;

    $prefix = clean_param($prefix, PARAM_ALPHA);
    // Check file exists.
    $functionname = $prefix . "_" . $optionfor . "_options";
    if (function_exists($functionname)) {
        return $functionname();
    }

    $acceptedtypes = preg_split('/\s*,\s*/', '.jpg,.gif,.png', -1, PREG_SPLIT_NO_EMPTY);
    foreach ($acceptedtypes as $i => $type) {
        if (substr($type, 0, 1) !== '.') {
            require_once($CFG->libdir . '/filelib.php');
            if (!count(file_get_typegroup('extension', $type))) {
                // It does not start with dot and is not a valid typegroup, this is most likely extension.
                $acceptedtypes[$i] = '.' . $type;
            }
        }
    }
    $options = [
        'maxfiles' => 1,
        // File size limits in bytes:
        // 2MB = 2097152
        // 5MB = 5242880
        // 10MB = 10485760.
        'maxbytes' => 5242880, // 5MB limit
        'subdirs' => 0,
        'accepted_types' => $acceptedtypes,
        'context' => context_system::instance(),
    ];
    return $options;
}

// Remove Selected categories from list.
/**
 * Filters a list of categories and optionally marks one as selected.
 *
 * @param array $categories List of categories to filter.
 * @param int|null $selectedid Optional ID of the category to mark as selected.
 * @return array Filtered list of categories with selection information.
 */
function filter_category_list($categories, $selectedid = null) {
    global $DB;

    foreach ($categories as $id => $name) {
        if (
            !$DB->get_record('course_categories', ['id' => $id, 'parent' => 0, 'visible' => 1])
            && $id != 0
            || $DB->get_record('category_selector', ['categoryid' => $id])
        ) {
            unset($categories[$id]);
        }
    }

    return $categories;
}

// Course Images.
/**
 * Returns the URL of the course image for a given category, component, and file area.
 *
 * @param stdClass $category The category object containing course/category info.
 * @param string $component The component name, e.g. 'local_dashboard_manager'.
 * @param string $filearea The file area within the component, e.g. 'courseimage'.
 * @return moodle_url|null The URL of the course image file if found, or null if no image exists.
 */
function get_courseimage_url($category, $component, $filearea) {

    global $DB, $CFG;
    $url = '';
    $context = context_system::instance();
    $fs = get_file_storage();
    $files = $fs->get_area_files($context->id, $component, $filearea, $category->categoryid);
    $mycourseicon = '';
    if (count($files)) {
        foreach ($files as $file) {
            $isimage = $file->is_valid_image();
            if ($isimage) {
                $mycourseicon = moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                $category->categoryid,
                $file->get_filepath(),
                $file->get_filename()
                );

            }
        }
    }
    if (!$mycourseicon) {
        $mycourseicon = $CFG->wwwroot . '/local/dashboard_manager/pix/course-noimage.jpg';
    }
    return $mycourseicon;
}

/**
 * Serves plugin files for the local_dashboard_manager plugin.
 *
 * @param stdClass $course The course object.
 * @param stdClass $cm The course module object.
 * @param context $context The context object.
 * @param string $filearea The file area being requested.
 * @param array $args Additional arguments for the file.
 * @param bool $forcedownload Whether to force download.
 * @param array $options Additional options.
 * @return bool|\stored_file False if file not found, stored_file object otherwise.
 */
function local_dashboard_manager_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {

    if ($filearea) {
        $fs = get_file_storage();
        $filename = $args[1];
        $itemid = $args[0];
        if (($file = $fs->get_file($context->id, 'local_dashboard_manager', $filearea, $itemid, '/', $filename))
        || $file->is_directory()) {

            send_stored_file($file, 0, 0, $forcedownload);
        } else {
            send_file_not_found();
        }
    }
}

// Course optional or Mandatory.
/**
 * Determines whether a course is optional based on its category.
 *
 * @param stdClass $category The course category object.
 * @return bool True if the course is optional, false otherwise.
 */
function course_optional($category) {
    $str = '';
    $courses = get_courses($category->categoryid);

    foreach ($courses as $course) {
        $str .= $course->id . ',';
    }
    return rtrim($str, ',');
}

// Validate tabs created.
/**
 * Checks or retrieves created tabs related to a category, optionally filtered by suspension status.
 *
 * @param stdClass $category The category object to check tabs for.
 * @param bool|null $suspended Optional suspension status to filter tabs (true, false, or null for all).
 * @return mixed Returns information about the created tabs (boolean, array, or other depending on implementation).
 */
function tabs_created($category, $suspended = null) {
    global $DB, $OUTPUT;
    $taburl = '';
    $tabs = $DB->get_records('category_selector_tabs', ['categoryid' => $category->categoryid]);
    if ($tabs) {
        foreach ($tabs as $tab) {
            if (empty($suspended)) {
                $icon = $OUTPUT->pix_icon('t/edit', 'edit');
                $deleteicon = $OUTPUT->pix_icon('t/delete', 'delete');
                $url = new moodle_url('/local/dashboard_manager/dashboard_manager.php', ['eidtid' => $tab->id]);
                $durl = new moodle_url('/local/dashboard_manager/delete.php', ['delete' => $tab->id, 'action' => 'delete']);
                $taburl .= html_writer::link(
                    $url, $tab->name . ' ' . $icon,
                    ['class' => 'edittabs', 'tabid' => $tab->id,
                    'catid' => $category->categoryid, 'tilename' => $category->name,
                    'data-toggle' => "modal"]
                );
                $taburl .= html_writer::link(
                    $durl, $deleteicon,
                    ['class' => 'deletetab',
                    'tabid' => $tab->id,
                    'catid' => $category->categoryid,
                    'data-toggle' => "modal"]
                );
            } else {
                $icon = $OUTPUT->pix_icon('t/edit', 'edit');
                $deleteicon = $OUTPUT->pix_icon('t/delete', 'delete');
                $taburl .= html_writer::label($tab->name . ' ' . $icon . $deleteicon, '');
            }
        }
    } else {
        return '';
    }
    return $taburl;
}

// Get tabs courses.
/**
 * Retrieves courses associated with a given category ID.
 *
 * @param int $catid The ID of the category.
 * @return array List of courses belonging to the specified category.
 */
function tabs_courses($catid) {
    global $DB;
    $courses = [];
    $data = $DB->get_records('category_selector_tabs', ['categoryid' => $catid]);
    if ($data) {
        foreach ($data as $tabs) {
            $tabs->courseid = unserialize($tabs->courseid);
            foreach ($tabs->courseid as $k => $courseid) {
                $courses[] = $courseid;
            }
        }
    }
    return $courses;
}

// Get Course image.
/**
 * Retrieves images associated with a given course.
 *
 * @param stdClass $course The course object.
 * @return array List of image URLs or file objects related to the course.
 */
function course_images($course) {
    global $CFG;
    $context = context_course::instance($course->id, MUST_EXIST);
    $fs = get_file_storage();
    $component = 'course';
    $filearea = 'overviewfiles';
    $files = $fs->get_area_files($context->id, $component, $filearea);
    $url = '';
    if (count($files)) {
        foreach ($files as $file) {
            $isimage = $file->is_valid_image();
            if ($isimage) {
                $url = moodle_url::make_pluginfile_url(
                $file->get_contextid(),
                $file->get_component(),
                $file->get_filearea(),
                '',
                $file->get_filepath(),
                $file->get_filename()
                );

            }
        }
    }
    if (!$url) {
        $url = $CFG->wwwroot . '/local/dashboard_manager/pix/course-noimage.jpg';
    }
    return $url;
}

// Category based courses.
/**
 * Retrieves courses for a given category with additional filtering.
 *
 * @param int $catid The category ID to fetch courses from.
 * @param mixed $data Additional data or filters used in course retrieval.
 * @param int|string $tabid Identifier for the tab or context for filtering.
 * @return array List of courses matching the criteria.
 */
function get_category_courses($catid, $data, $tabid) {
    global $DB;
    $checkbox = '';
    $tabcourses = [];
    if ($tabid) {
        $tabdata = $DB->get_record('category_selector_tabs', ['id' => $tabid]);
        $tabcourses = unserialize($tabdata->courseid);
    }
    $courses = get_courses($catid);
    foreach ($courses as $course) {
        if ($course->visible) {
            if (!empty($data) && in_array($course->id, $data) && !$tabid) {
                $checkbox .= html_writer::start_tag('li');
                $checkbox .= '<label for="scale' . $course->id . '" class="checkbox-inline">' .
                '<input type="checkbox" id="scale' . $course->id .
                '" name="course[]" value="' . $course->id . '" checked disabled />' .
                $course->fullname .
                '</label>';
                $checkbox .= html_writer::end_tag('li');
            } else if (!empty($data) && in_array($course->id, $data) && $tabid) {
                $disable = '';
                if (!in_array($course->id, $tabcourses)) {
                    $disable = 'disabled';
                }
                $checkbox .= html_writer::start_tag('li');
                $checkbox .= '<label for="scale' . $course->id .
                '" class="checkbox-inline"><input type="checkbox" id="scale' .
                $course->id . '" name="course[]" value="' . $course->id .
                '" checked ' . $disable . ' />' . $course->fullname . '</label>';
                $checkbox .= html_writer::end_tag('li');
            } else {
                $checkbox .= html_writer::start_tag('li');
                $checkbox .= '<label for="scale' . $course->id .
                '" class="checkbox-inline"><input type="checkbox" id="scale' .
                $course->id . '" name="course[]" value="' .
                $course->id . '"/>' . $course->fullname . '</label>';
                $checkbox .= html_writer::end_tag('li');
            }
        }
    }
    return $checkbox;
}

// Completion status.
/**
 * Returns the completion status of a given course.
 *
 * @param stdClass $course The course object to check completion status for.
 * @return int Completion status code or relevant value indicating the status.
 */
function get_completion_status($course) {
    global $DB, $USER, $CFG;
    require_once($CFG->libdir.'/completionlib.php');
    $incompletecourses = 0;
    $courseinfo = $DB->get_record('course', ['id' => $course->id]);
    $val = 0;
    $completioninfo = new completion_info($course);
    if ($completioninfo->is_enabled()) {
        $activities = $completioninfo->get_activities();
        if ($activities) {
            $completionenabledactivitycount = count($activities);
            $count = 0;
            foreach ($activities as $activity) {
                $data = $completioninfo->get_data($activity, false, $USER->id);
                if ($data && $data->completionstate) {
                    $count++;
                }
            }
            $val = ($count / $completionenabledactivitycount) * 100;
            if ($val <= 100) {
                $incompletecourses = (integer)number_format($val, 0);
            }
            // If no activities are found.
        } else {
            $incompletecourses = 0;
        }
        // If completion tracking is not enabled in course or activity.
    } else {
        $incompletecourses = get_string('notconfigured', 'local_dashboard_manager');
    }
    return $incompletecourses;
}

// Functin for move categories.
/**
 * Moves a tile record in the specified table by adjusting its sort order.
 *
 * @param string $tablename The name of the database table.
 * @param int $sortid The current sort ID of the tile.
 * @param int $tableid The ID of the tile record to move.
 * @param string $move Direction to move ('up' or 'down').
 * @param array $param Optional additional parameters (default: []).
 * @return bool True on success, false on failure.
 */
function movetiles($tablename, $sortid, $tableid, $move, $param = []) {
    global $DB;
    $params = [$sortid];
    if ($move == 'up') {
        $select = 'sortorder < ? ';
        $sort = 'sortorder DESC';
    } else {
        $select = 'sortorder > ? ';
        $sort = 'sortorder ASC';
    }
    program_fixed_sortorder($tablename, $param);

    $swaprecord = $DB->get_records_select($tablename, $select, $params, $sort, '*', 0, 1);
    if ($swaprecord) {
        $swaprecord = reset($swaprecord);
        $DB->set_field($tablename, 'sortorder', $swaprecord->sortorder, ['id' => $tableid]);
        $DB->set_field($tablename, 'sortorder', $sortid, ['id' => $swaprecord->id]);
        program_fixed_sortorder($tablename, $param);
    }
}

/**
 * Fixes the sort order of records in the specified table.
 *
 * Ensures that the sort order values are consecutive and properly ordered
 * to avoid gaps or duplicates.
 *
 * @param string $tablename The name of the database table.
 * @param array $params Optional parameters to filter or modify the fixing process (default: []).
 * @return void
 */
function program_fixed_sortorder($tablename, $params = []) {
    global $DB;
    $i = 1;
    $records = $DB->get_records($tablename, $params, 'sortorder ASC, id DESC', 'id, sortorder');
    foreach ($records as $record) {
        if ($record->sortorder != $i) {
            $record->sortorder = $i;
            $DB->update_record_raw($tablename, $record, true);
        }
        $i++;
    }
}

/**
 * Extends the global navigation tree for the local_dashboard_manager plugin.
 *
 * Adds custom navigation nodes or links to the global navigation.
 *
 * @param global_navigation $navigation The global navigation object to extend.
 * @return void
 */
function local_dashboard_manager_extend_navigation(global_navigation $navigation) {
    // Find the 'home' node.
    if ($homenode = $navigation->find('home', global_navigation::TYPE_ROOTNODE)) {
        // Hide home node.
        $homenode->showinflatnavigation = false;

        // Create new dashboard node.
        $dashboardnode = global_navigation::create(
            get_string('myhome'),
            new moodle_url('/local/dashboard_manager/index.php'),
            global_navigation::TYPE_SETTING,
            null,
            'dashboard',
            new pix_icon('i/dashboard', '')
        );

        $dashboardnode->showinflatnavigation = true;

        // Check if a known node like 'mycourses' exists to insert before it.
        if ($navigation->find('mycourses', global_navigation::TYPE_ROOTNODE)) {
            $navigation->add_node($dashboardnode, 'mycourses');
        } else {
            // Fallback: just add the node at the root level.
            $navigation->add_node($dashboardnode);
        }
    }
}

/**
 * Get top categories in dropdown (only visible root categories).
 *
 * @param array $categories Category id => name pairs.
 * @return array Filtered categories.
 */
function get_tile_categories($categories) {
    global $DB;

    foreach ($categories as $id => $name) {
        if (!$DB->get_record('course_categories', ['id' => $id, 'parent' => 0, 'visible' => 1]) && $id != 0) {
            unset($categories[$id]);
        }
    }

    return $categories;
}

/**
 * Get courses for a category with pagination and sorting.
 *
 * @param int $categoryid Category ID.
 * @param int $page Page number (zero-based).
 * @param int $perpage Number of records per page.
 * @param string $sort Sorting SQL.
 * @param string $fields Fields to select.
 * @return array Array of course records.
 */
function get_cat_courses($categoryid, $page = 0, $perpage = 0, $sort = 'c.sortorder ASC', $fields = 'c.*') {
    global $USER, $CFG, $DB;

    $params = [];

    if (is_numeric($categoryid)) {
        $categoryselect = 'WHERE c.category = :catid AND c.visible = 1 ';
        $params['catid'] = $categoryid;
    }

    if (empty($sort)) {
        $sortstatement = '';
    } else {
        $sortstatement = "ORDER BY $sort";
    }

    $visiblecourses = [];

    $ccselect = ', ' . context_helper::get_preload_record_columns_sql('ctx');
    $ccjoin = "LEFT JOIN {context} ctx ON (ctx.instanceid = c.id AND ctx.contextlevel = :contextlevel)";
    $params['contextlevel'] = CONTEXT_COURSE;

    $sql = "SELECT $fields $ccselect
              FROM {course} c
           $ccjoin
              $categoryselect
              $sortstatement";

    // Pull out all courses matching the category.
    if ($courses = $DB->get_records_sql($sql, $params, $page * $perpage, $perpage)) {
        // Loop through them.
        foreach ($courses as $course) {
            context_helper::preload_from_record($course);
            $visiblecourses[$course->id] = $course;
        }
    }
    return $visiblecourses;
}

/**
 * Get edited course role configuration for a category.
 *
 * @param int $catid Category ID.
 * @return stdClass Object with allowroles and customrole properties.
 */
function editrules($catid) {
    global $DB;

    $editeddata = new stdClass();
    $courses = $DB->get_records('course_roleconfiguration', ['categoryid' => $catid]);
    if ($courses) {
        foreach ($courses as $course) {
            $editeddata->allowroles[$course->courseid] = $course->allowrole;
            $customvalue = 'customrole_' . $course->courseid;
            $editeddata->$customvalue = json_decode($course->roleids);
        }
    }
    return $editeddata;
}

/**
 * Check if category is configured with any courses having allowed roles.
 *
 * @param int $catid Category ID.
 * @return bool True if configured, false otherwise.
 */
function is_configured($catid) {
    global $DB;

    if ($DB->get_records('course_roleconfiguration', ['categoryid' => $catid, 'allowrole' => 1])) {
        return true;
    }
    return false;
}

/**
 * Get role dropdown options for a specific category.
 *
 * @param int $catid Category ID.
 * @return array|false Array of roleid => rolename or false if none.
 */
function get_roledropdown($catid) {
    global $DB;

    $roledropdown = [];
    $roles = $DB->get_field('category_selector', 'rolesids', ['categoryid' => $catid, 'roleenable' => 1]);
    if ($roles) {
        $roles = json_decode($roles);
        foreach ($roles as $role) {
            $rolename = $DB->get_field('dashboard_roles', 'fullname', ['id' => $role, 'status' => 1]);
            if ($rolename) {
                $roledropdown[$role] = $rolename;
            }
        }
        return $roledropdown;
    }
    return false;
}

/**
 * Get courses associated with a tab in a category.
 *
 * @param int $tabid Tab ID.
 * @param int $catid Category ID.
 * @return array Array of course objects.
 */
function get_tabscourses($tabid, $catid) {
    global $DB;

    $courses = [];
    $tab = $DB->get_record('category_selector_tabs', ['id' => $tabid, 'categoryid' => $catid]);
    if ($tab) {
        $courseids = unserialize($tab->courseid);
        foreach ($courseids as $id) {
            $courses[] = get_course($id);
        }
    }
    return $courses;
}

/**
 * Combine tiles with their tabs if any.
 *
 * @param array $tiles Array of tile objects.
 * @return array Combined array of tiles and tabs.
 */
function get_tabs_and_tile($tiles) {
    global $DB;

    $tilesforconfig = [];
    foreach ($tiles as $tile) {
        if ($tabs = $DB->get_records('category_selector_tabs', ['categoryid' => $tile->categoryid])) {
            foreach ($tabs as $tab) {
                $tab->name = $tile->name . '/ ' . $tab->name;
                $tilesforconfig[] = $tab;
            }
        } else {
            $tilesforconfig[] = $tile;
        }
    }
    return $tilesforconfig;
}

/**
 * Check if any course in a category has role configuration enabled.
 *
 * @param int $catid Category ID.
 * @return bool True if configured, false otherwise.
 */
function is_configured_rolefor_courses($catid) {
    global $DB;

    $records = $DB->get_records('course_roleconfiguration', ['categoryid' => $catid, 'allowrole' => 1]);
    if ($records) {
        return true;
    }
    return false;
}

/**
 * Check if tab courses have role restrictions for a given role ID.
 *
 * @param int $catid Category ID.
 * @param string $courses Serialized list of course IDs.
 * @param int $roleid Role ID.
 * @return bool True if restricted, false otherwise.
 */
function is_tabshave_role_restriction($catid, $courses, $roleid) {
    global $DB;

    if (is_configured_rolefor_courses($catid)) {
        $courseids = unserialize($courses);
        foreach ($courseids as $id) {
            $record = $DB->get_record('course_roleconfiguration', ['categoryid' => $catid, 'courseid' => $id, 'allowrole' => 1]);
            if ($record) {
                $roleids = json_decode($record->roleids);
                if (in_array($roleid, $roleids)) {
                    return true;
                }
            }
        }
    }
    return false;
}
