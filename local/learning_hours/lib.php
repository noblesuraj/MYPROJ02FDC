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
 * @package    local_learning_hours
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
define('USER_DOWNLOAD_REQUEST', 1); // Download Request value.
define('REQUEST_COMPLETED', 2); // Request completed  value.
/**
 * User learning hours
 */
function user_learning_hours($userid, $learninghoursid) {
    global $DB, $CFG;
    require_once("{$CFG->libdir}/completionlib.php");
    $learninghours = 0;
    $courses = $DB->get_records('learning_hours_activities', ['learninghoursid' => $learninghoursid]);
    foreach ($courses as $course) {
        $context = CONTEXT_COURSE::instance($course->courseid);
        if (is_enrolled($context, $userid)) {
            $courseinfo = get_course($course->courseid);
            $completion = new \completion_info($courseinfo);
            // First, let's make sure completion is enabled.
            if (!$completion->is_enabled()) {
                continue;
            }
            // Get the number of modules that support completion.
            $modules = $completion->get_activities();
            // Get the number of modules that have been completed.
            $activityhours = json_decode($course->activities_hours);
            foreach ($modules as $module) {
                $id = $module->id;
                if (isset($activityhours->$id->enable) && $activityhours->$id->enable) {
                    $data = $completion->get_data($module, false, $userid);
                    if ($data->completionstate == 1) {
                        $learninghours += $activityhours->$id->hours;
                    }
                }
            }
        }
    }
    // Convert minute into hours.
    $time = minute_into_hours($learninghours);
    return $time;
}

/**
 * Course total hours
 * User Enrolled courses hours
 */
function course_learning_hours($courseid, $userid, $learninghoursid) {
    global $DB;
    $learninghours = 0;
    $context = CONTEXT_COURSE::instance($courseid);
    if (is_enrolled($context, $userid)) {
        $courseinfo = get_course($courseid);
        $completion = new \completion_info($courseinfo);
        // First, let's make sure completion is enabled.
        if (!$completion->is_enabled()) {
            return null;
        }
        // Get the number of modules that support completion.
        $modules = $completion->get_activities();
        // Get the number of modules that have been completed.
        $completed = 0;
        $course = $DB->get_record('learning_hours_activities', ['learninghoursid' => $learninghoursid,
        'courseid' => $courseinfo->id]);
        $activityhours = json_decode($course->activities_hours);
        foreach ($modules as $module) {
            $id = $module->id;
            if (isset($activityhours->$id->enable) && $activityhours->$id->enable) {
                $data = $completion->get_data($module, false, $userid);
                if ($data->completionstate == 1) {
                    $learninghours += $activityhours->$id->hours;
                }
            }
        }
    }
    // Convert minute into hours.
    $time = minute_into_hours($learninghours);
    return $time;
}

/**
 * Remove hidden categorylist
 */
function visible_category_list($categories, $selectedid = null) {
    global $DB;

    foreach ($categories as $id => $name) {
        if (!$DB->get_record('course_categories', ['id' => $id, 'visible' => 1])) {
            unset($categories[$id]);
        }
    }

    return $categories;
}

/**
 * Team users
 */
function user_team_memebers($user, $page = 0, $perpage = 0) {
    global $DB, $USER;
    $params = ['field' => 'yourhead', 'fieldvalue' => $user->idnumber];
    $sql = 'SELECT uid.*, uid.data as pfnumber FROM {user_info_data} uid '
            . " INNER JOIN {user_info_field} uif "
            . " WHERE shortname = :field AND uid.data = :fieldvalue AND uid.userid !=" . $user->id;
    $checkmanager = $DB->get_records_sql($sql, $params, $page * $perpage, $perpage);
    if (!empty($checkmanager)) {
        return $checkmanager;
    }
    return false;
}

/**
 * Get all user learning hours report
 */
function sub_level_team($learninghoursid, $userid) {
    global $DB, $OUTPUT;
    $userobj = $DB->get_record('user', ['id' => $userid], 'id, idnumber');
    $teamusers = user_team_memebers($userobj);
    $table = new html_table();
    $table->attributes = ['class' => 'table'];
    foreach ($teamusers as $teamuser) {
        $user = $DB->get_record('user', ['id' => $teamuser->userid, 'deleted' => 0, 'suspended' => 0]);
        $row = new html_table_row();
        $data = [];
        $data1 = [];
        $cell = new html_table_cell();
        $row1 = new html_table_row();
        $cell->text = '<span class="teamlevel tlevel-0">' . fullname($user) . '</span>';
        $cell->style = 'width: 28%';
        if (have_team($user)) {
            $cell->text = '<span class="teamlevel tlevel-0"><i class="fa fa-sitemap" aria-hidden="true">
            </i>' . fullname($user) . '</span>';
            $cell->attributes = ['userid' => $teamuser->userid, 'learninghurs' => $learninghoursid,
            'idnumber' => $user->idnumber, 'class' => 'haschild team'];
            $cell1 = new html_table_cell();
            $cell1->id = 'user_' . $teamuser->userid . '_' . $learninghoursid;
            $cell1->attributes = ['class' => 'child-ajax'];
            $cell1->colspan = 4;
            $data1[] = $cell1;
        }
        $data[] = $cell;
        $data[] = $user->idnumber;
        $hours = user_learning_hours($user->id, $learninghoursid);
        $data[] = $hours;
        $url = new moodle_url('/local/learning_hours/mylearninghours.php', ['learninghoursid' => $learninghoursid,
        'userid' => $user->id]);
        if ($hours > 0) {
            $data[] = html_writer::link($url, get_string('details', 'local_learning_hours'), ['target' => '_blank']);
        } else {
            $data[] = '-';
        }
        $row->cells = $data;
        $table->data[] = $row;
        if (have_team($user)) {
            $row1->cells = $data1;
            $table->data[] = $row1;
        }
    }
    echo html_writer::start_tag('div', ['class' => 'no-overflow myteam-progress']);
    echo html_writer::table($table);
    echo html_writer::end_tag('div');
}

/**
 * Learning hours dropdown
 */
function learning_hours_list($learninghours) {
    $learninghoursdropdown = [];
    if ($learninghours) {
        foreach ($learninghours as $lhours) {
            $learninghoursdropdown[$lhours->id] = $lhours->name;
        }
    }
    return $learninghoursdropdown;
}
/**
 * Download user learning hours
 */
function download_user_learninghours_report($learninghoursid, $userid) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/local/learning_hours/classes/excellib.class.php');

    $table = get_userlearninghours_table($learninghoursid);
    $matrix = [];
    $learninghourname = $DB->get_record('learning_hours', ['id' => $learninghoursid], 'name');
    $filename = $learninghourname->name . '_' .$userid.'_'. date('d-m-Y H::i::s', time()) . '.xlsx';
    $tempdir = make_temp_directory('learninghours/report');
    $tempfile = $tempdir . '/' . $filename;
    if (!empty($table->head)) {
        $countcols = count($table->head);
        $keys = array_keys($table->head);
        $lastkey = end($keys);
        foreach ($table->head as $key => $heading) {
            $matrix[0][$key] = str_replace("\n", ' ', htmlspecialchars_decode(strip_tags(nl2br($heading))));
        }
    }
    if (!empty($table->data)) {
        foreach ($table->data as $rkey => $row) {
            $row = (array) $row;
            $row = array_values($row);
            foreach ($row as $key => $item) {
                $matrix[$rkey + 1][$key] = str_replace("\n", ' ', htmlspecialchars_decode(strip_tags(nl2br($item))));
            }
        }
    }

    $downloadfilename = clean_filename($filename);
    // Creating a workbook.
    $workbook = new MoodleExcelWorkbook("-");
    // Sending HTTP headers.
    $workbook->send($filename);
    // Adding the worksheet.
    $myxls = $workbook->add_worksheet($filename);
    foreach ($matrix as $ri => $col) {
        foreach ($col as $ci => $cv) {
            $myxls->write_string($ri, $ci, $cv);
        }
    }
    $workbook->close($tempfile);
    $context = context_user::instance($userid);
    $fileinfo = [
        'contextid' => $context->id,
        'component' => 'local_learning_hours', // Mod_[your-mod-name].
        'filearea' => 'learning_hours_report', // Arbitrary string.
        'itemid' => $learninghoursid, // Use a unique id in the context of the filearea and you should be safe.
        'filepath' => '/', // Virtual path.
        'filename' => $filename];      // Virtual filename.
    $filestorage = get_file_storage();
    $file = $filestorage->create_file_from_pathname($fileinfo, $tempfile);
    unlink($tempfile);
    $reportstatus = $reportstatus = $DB->get_field('config', 'value', ['name' => 'user_report_' .$userid]);
    if ($reportstatus == USER_DOWNLOAD_REQUEST) {
        set_config('user_report_'.$userid, REQUEST_COMPLETED);
    }
}
/**
 * Create table for file
 * Get users training reports
 */
function get_userlearninghours_table($learninghoursid) {
    global $DB, $OUTPUT;
    $users = $DB->get_records('user', ['deleted' => 0, 'suspended' => 0]);
    $table = new stdClass();
    $table->head = [get_string('fullname'), get_string('pfnumber', 'local_learning_hours'),
    get_string('totalhours', 'local_learning_hours')];
    foreach ($users as $user) {
        $data = [];
        $data[] = fullname($user);
        $data[] = $user->idnumber;
        $hours = user_learning_hours($user->id, $learninghoursid);
        $data[] = $hours;
        $table->data[] = $data;
    }
    return $table;
}
/**
 * Get file name for downlaod
 */
function get_report_file($learninghoursid, $uid, $filearea) {
    $context = context_user::instance($uid);
    $fs = get_file_storage();
    $files = $fs->get_area_files($context->id, 'local_learning_hours', $filearea,
    $learninghoursid, $sort = false, $includedirs = false);
    if (!count($files)) {
        return false;
    }
    $files = array_reverse($files);
    return array_shift($files);
}

/**
 * function get_rainmaker_file
 */
function get_report_doc_url($learninghoursid, $uid, $filearea) {
    if (!$file = get_report_file($learninghoursid, $uid, $filearea)) {
        return false;
    }
    $filename = $file->get_filename();
    $url = moodle_url::make_pluginfile_url(
                    $file->get_contextid(), $file->get_component(), $file->get_filearea(), $file->get_itemid(),
                    $file->get_filepath(), $file->get_filename(), $forcedownload = true);
    return [$filename, $url];
}
/**
 * Required function call for file
 */
function local_learning_hours_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {

    if ($filearea) {
        $fs = get_file_storage();
        $filename = $args[1];
        $itemid = $args[0];
        if ($file = $fs->get_file($context->id, 'local_learning_hours', $filearea, $itemid, '/',
        $filename) || $file->is_directory()) {

            send_stored_file($file, 0, 0, $forcedownload);
        } else {
            send_file_not_found();
        }
    }
}
/**
 * Convert into minute into hours format
 */
function minute_into_hours($number) {
    $time = '';
    if ($number > 0) {
        $hours = floor($number / 60);
        $minutes = $number % 60;
        if ($hours > 0) {
            $time .= $hours .' hrs ';
        }
        if ($minutes > 0) {
            $time .= $minutes.' min';
        }
        return $time;
    }
    return 0;
}
/**
 * get program names
 */
function get_programname($programids) {
    global $DB;
    $name = '';
    $dbman = $DB->get_manager();
    $table = 'program';
    if (!$dbman->table_exists($table)) {
        return $name;
    }
    $programs = json_decode($programids, true);
    foreach ($programs as $id) {
        $name .= $DB->get_field('program', 'name', ['id' => $id]).' ,';
    }
    return rtrim($name, ',');
}
