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

/**
 * Validation callback function - verified the column line of csv file.
 * Converts standard column names to lowercase.
 * @param csv_import_reader $cir
 * @param array $stdfields standard user fields
 * @param array $profilefields custom profile fields
 * @param moodle_url $returnurl return url in case of any error
 * @return array list of fields
 */
function uu_validate_user_upload_columns(csv_import_reader $cir, $stdfields, $profilefields, moodle_url $returnurl) {
    $columns = $cir->get_columns();

    if (empty($columns)) {
        $cir->close();
        $cir->cleanup();
        throw new \moodle_exception('cannotreadtmpfile', 'error', $returnurl);
    }
    if (count($columns) < 2) {
        $cir->close();
        $cir->cleanup();
        throw new \moodle_exception('csvfewcolumns', 'error', $returnurl);
    }

    // Test columns.
    $processed = [];
    foreach ($columns as $key => $unused) {
        $field = $columns[$key];
        $lcfield = core_text::strtolower($field);
        if (in_array($field, $stdfields) || in_array($lcfield, $stdfields)) {
            // Standard fields are only lowercase.
            $newfield = $lcfield;

        } else if (in_array($field, $profilefields)) {
            // Exact profile field name match - these are case sensitive.
            $newfield = $field;

        } else if (in_array($lcfield, $profilefields)) {
            // Hack: somebody wrote uppercase in csv file, but the system knows only lowercase profile field.
            $newfield = $lcfield;

        } else if (preg_match('/^(sysrole|cohort|course|group|type|role|enrolperiod|enrolstatus)\d+$/', $lcfield)) {
            // Special fields for enrolments.
            $newfield = $lcfield;

        } else {
            $cir->close();
            $cir->cleanup();
            throw new \moodle_exception('invalidfieldname', 'error', $returnurl, $field);
        }
        if (in_array($newfield, $processed)) {
            $cir->close();
            $cir->cleanup();
            throw new \moodle_exception('duplicatefieldname', 'error', $returnurl, $newfield);
        }
        $processed[$key] = $newfield;
    }

    return $processed;
}

/**
 * Retrieves learning hours and point data for a specific program ID.
 *
 * @param int $programid The ID of the training program.
 * @return stdClass Object containing program ID and learning hours/point records.
 */
function point_setdata($programid) {
    global $DB;
    $setdataobj = new stdClass();
    $setdataobj->programid = $programid;
    $setspoints = $DB->get_records('set_learninghourspoint', ['programid' => $programid], '', 'id, learninghours,
                                               setid,learningpoint,perhours,point , incompletionpoint, hourspointenable');
    if ($setspoints) {
        foreach ($setspoints as $id => $setspoint) {
            $setdataobj->set[$setspoint->setid] = (array) $setspoint;
            $setdataobj->hourspointenable = $setspoint->hourspointenable;
        }
    }
    return $setdataobj;
}

/**
 *
 * @param int $programid The ID of the training program.
 * @return stdClass Object containing program ID and learning hours/point records.
 */
function get_setroledata($programid) {
    global $DB;
    $setdata = new stdClass();
    $setdata->programid = $programid;
    $setroleconfig = $DB->get_records('program_setroleconfig', ['programid' => $programid]);
    if ($setroleconfig) {
        foreach ($setroleconfig as $setconfig) {
            $setdata->set[$setconfig->setid][$setconfig->courseid] = explode(',', $setconfig->roles);
            if ($setconfig->active) {
                $setdata->allowroles[$setconfig->setid][$setconfig->courseid] = $setconfig->active;
            }
        }
    }
    return $setdata;
}
/**
 *
 * @param int $programid The ID of the training program.
 */
function get_setisreportdata($programid) {
    global $DB;
     $setdata = new stdClass();
    $setdata->programid = $programid;
    $setroleconfig = $DB->get_records('program_setisreportconfig', ['programid' => $programid]);
    if ($setroleconfig) {
        foreach ($setroleconfig as $setconfig) {
            if ($setconfig->active) {
                $setdata->allowroles[$setconfig->setid][$setconfig->courseid] = $setconfig->active;
            }
        }
    }
    return $setdata;
}

/**
 * Prints the program badge image URL with a cache-busting refresh parameter.
 *
 * @param stdClass $badge Badge object containing at least the setid.
 * @param context $context Context object for file access.
 * @param string $size Size of the badge image, default is 'small'.
 * @return void
 */
function print_programbadge_image($badge, $context, $size = 'small') {
    $imageurl = get_badeges_file_url($badge->setid, $context, 'setbadgesimage');
    $imageurl->param('refresh', rand(1, 10000));
    if ($size == 'small') {
        $attributes = ['src' => $imageurl, 'alt' => s($badge->badgename),
                      'class' => 'activatebadge', "style" => "width: 36px; height: 36px;"];
    } else {
        $attributes = ['src' => $imageurl, 'alt' => s($badge->badgename), 'class' => 'activatebadge'];
    }
    return html_writer::empty_tag('img', $attributes);
}

/**
 * Deletes a program set and its associated rule sets from the database.
 *
 * @param string $delete The unique set identity used to identify the program set.
 * @return void
 */
function delete_program_set($delete) {
    global $DB;
    $set = $DB->get_record('program_set', ['set_identity' => $delete], 'id,program, set_identity ');
    $DB->delete_records('program_rule_set', ['setid' => $set->id]);
    $param = ['setid' => $set->id];
    fix_program_sortorder('program_rule_set', $param);
    if ($subset = $DB->get_records('program_set', ['parentsetidentity' => $set->set_identity])) {
        foreach ($subset as $setrule) {
            $DB->delete_records('program_rule_set', ['setid' => $setrule->id]);
        }

        $DB->delete_records('program_set', ['parentsetidentity' => $set->set_identity]);
    }
    $DB->delete_records('program_setroleconfig', ['setid' => $set->id, 'programid' => $set->program]);
    $DB->delete_records('program_badges', ['setid' => $set->id, 'programid' => $set->program]);
    $DB->delete_records('program_set', ['id' => $set->id]);
    $params = ['program' => $set->program];
    fix_program_sortorder('program_set', $params);
    return;
}
    /**
     * Gets an array of the users that can be enrolled in this program and courses.
     *
     * @param int $programid
     * @param string $search
     * @param bool $searchanywhere
     * @param int $page Defaults to 0
     * @param int $perpage Defaults to 25
     * @param int $addedenrollment Defaults to 0
     * @return array [totalusers => int, users => array]
     */
function get_program_users($programid, $search='', $searchanywhere=false, $page=0, $perpage=25, $addedenrollment=0) {
    global $DB;

    list($ufields, $params, $wherecondition) = get_basic_search_conditions($search, $searchanywhere);

    $fields      = 'SELECT '.$ufields;
    $countfields = 'SELECT COUNT(1)';
    $sql = " FROM {user} u
        LEFT JOIN {program_user_enrolment} pue ON (pue.userid = u.id AND pue.program = :programid)
            WHERE $wherecondition
                    AND pue.id IS NULL";
    $params['programid'] = $programid;

    return execute_search_queries($search, $fields, $countfields, $sql, $params, $page, $perpage, $addedenrollment);
}
    /**
     * Helper method used by {@link get_program_users()} and {@link search_other_users()}.
     *
     * @param string $search the search term, if any.
     * @param bool $searchanywhere Can the search term be anywhere, or must it be at the start.
     * @return array with three elements:
     *     string list of fields to SELECT,
     *     string contents of SQL WHERE clause,
     *     array query params. Note that the SQL snippets use named parameters.
     */
function get_basic_search_conditions($search, $searchanywhere) {
    global $DB, $CFG;

    // Add some additional sensible conditions.
    $tests = ["u.id <> :guestid", 'u.deleted = 0', 'u.confirmed = 1'];
    $params = ['guestid' => $CFG->siteguest];
    $context = context_system::instance();
    if (!empty($search)) {
        // Get all user fields including name fields.
        $userfields = \core_user\fields::for_identity($context)->get_required_fields();

        // Add conditions for user fields.
        $conditions = [];
        foreach ($userfields as $field) {
            $conditions[] = 'u.' . $field;
        }
        $conditions[] = $DB->sql_fullname('u.firstname', 'u.lastname');
        if ($searchanywhere) {
            $searchparam = '%' . $search . '%';
        } else {
            $searchparam = $search . '%';
        }
        $i = 0;
        foreach ($conditions as $key => $condition) {
            $conditions[$key] = $DB->sql_like($condition, ":con{$i}00", false);
            $params["con{$i}00"] = $searchparam;
            $i++;
        }
        $tests[] = '(' . implode(' OR ', $conditions) . ')';
    }
    $wherecondition = implode(' AND ', $tests);

    // Get extra fields including username and lastaccess.
    $extrafields = ['username', 'lastaccess', 'maildisplay'];
    $userfields = \core_user\fields::for_userpic($extrafields)->get_sql('u', false, '', '', false);

    return [$userfields->selects, $params, $wherecondition];
}
    /**
     *
     * Helper method used by {@link get_program_users()} and {@link search_other_users()}.
     * @param string $search the search string, if any.
     * @param string $fields the first bit of the SQL when returning some users.
     * @param string $countfields fhe first bit of the SQL when counting the users.
     * @param string $sql the bulk of the SQL statement.
     * @param array $params query parameters.
     * @param int $page which page number of the results to show.
     * @param int $perpage number of users per page.
     * @param int $addedenrollment number of users added to enrollment.
     * @return array with two elememts
     */
function execute_search_queries($search, $fields, $countfields, $sql, array $params, $page, $perpage, $addedenrollment=0) {
    global $DB, $CFG;

    list($sort, $sortparams) = users_order_by_sql('u', $search);
    $order = ' ORDER BY ' . $sort;

    $totalusers = $DB->count_records_sql($countfields . $sql, $params);
    $availableusers = $DB->get_records_sql($fields . $sql . $order,
        array_merge($params, $sortparams), ($page * $perpage) - $addedenrollment, $perpage);

    return ['totalusers' => $totalusers, 'users' => $availableusers];
}


/**
 * Updates the learning hours and points for a user in a given program.
 *
 * @param int $programid The ID of the program.
 * @param int $userid The ID of the user.
 * @return void
 */
function program_learninghours_update($programid, $userid) {
    global $DB;
    $setclass = new program_set(null, $programid);
    $sets = $setclass->get_program_sets();
    $learninghours = new stdClass();
    $learninghours->totalsethours = 0;
    $learninghours->completedhours = 0;
    if (!empty($sets)) {
        foreach ($sets as $set) {
            $userminutes = set_usercompleted_hours($set, $userid);
            $userhours = hours_formating($userminutes);
            $params = [];
            $params['setid'] = $set->id;
            $params['programid'] = $set->program;
            $status = 0;
            $sethours = $DB->get_record('set_learninghourspoint', $params);
            $displayhours = new stdClass();
            if (isset($sethours) && $sethours !== false && isset($sethours->learninghours)) {
                $learninghours->totalsethours += $sethours->learninghours;
                if ($userhours >= $sethours->learninghours) {
                    $learninghours->completedhours += $sethours->learninghours;
                }
                $status = ($userhours >= $sethours->learninghours) ? 1 : 0;
            }
            $data = [];
            $data['setid'] = $set->id;
            $data['program'] = $set->program;
            $data['userid'] = $userid;
            $data['status'] = $status;
            $usercompleted = new stdClass();
            $usercompleted->completedhours = $userminutes;
            $data['score'] = json_encode($usercompleted);
            $event = \local_learningpointsystem\event\program_set_completion::programset_completion_status_update($data);
            $event->trigger();
        }
        // Program completion event  based on learning hours.
        $status = ($learninghours->completedhours >= $learninghours->totalsethours) ? 1 : 0;
        $data = [];
        $data['userid'] = $userid;
        $data['programid'] = $programid;
        $data['status'] = $status;
        $data['score'] = json_encode($learninghours);
        $event = \local_learningpointsystem\event\program_completion::program_completion_status($data);
        $event->trigger();
    }

    return $learninghours;
}

/**
 * User Points update
 */
function program_points_update($programid, $userid) {
    $points = new stdClass();
    $points->maxpoint = 0;
    $points->earnedpoint = 0;
    $setclass = new program_set(null, $programid);
    $sets = $setclass->get_program_sets();
    if (!empty($sets)) {
        foreach ($sets as $set) {
            $setmaxhours = get_max_learninghours($set);
            $userminutes = set_usercompleted_hours($set, $userid);
            $userhours = hours_formating($userminutes);
            $userpointpoints = get_set_points($set, $userhours);
            $status = ($userpointpoints->earnedpoint >= $userpointpoints->maxpoint) ? 1 : 0;
            $scoreobject = new stdClass();
            $scoreobject->point = $userpointpoints;
            $scoreobject->hours = $userminutes;
            $data = [];
            $data['setid'] = $set->id;
            $data['program'] = $set->program;
            $data['userid'] = $userid;
            $data['status'] = $status;
            $data['score'] = json_encode($scoreobject);
            $event = \local_learningpointsystem\event\program_set_completion::programset_completion_status_update($data);
            $event->trigger();
            $points->maxpoint += $userpointpoints->maxpoint;
            $points->earnedpoint += $userpointpoints->earnedpoint;
        }
        $programstatus = ($points->earnedpoint >= $points->maxpoint) ? 1 : 0;
        $data = [];
        $data['userid'] = $userid;
        $data['programid'] = $programid;
        $data['status'] = $programstatus;
        $data['score'] = json_encode($points);
        $event = \local_learningpointsystem\event\program_completion::program_completion_status($data);
        $event->trigger();
    }
    return $points;
}
/**
 * get badges file
 */
function get_badges_file($setid, $context, $filearea) {
    $fs = get_file_storage();
    $files = $fs->get_area_files($context->id, 'local_learningpointsystem', $filearea, $setid, $sort = false, $includedirs = false);
    if (!count($files)) {
        return false;
    }
    $files = array_reverse($files);
    return array_shift($files);
}
/**
 * getting url of badges file
 */
function get_badeges_file_url($setid, $context, $filearea) {
    if (!$file = get_badges_file($setid, $context, $filearea)) {
        return false;
    }
    $filename = $file->get_filename();
    $url = moodle_url::make_pluginfile_url(
                    $file->get_contextid(), $file->get_component(),
                    $file->get_filearea(), $file->get_itemid(),
                    $file->get_filepath(), $file->get_filename(), $forcedownload = true);
    return $url;
}
/**
 * Store activity completion data in a custom table to track Completed time
 */
function user_activity_completion($activityobj, $programid, $completedtime) {
    global $DB;
    $userid = $activityobj->relateduserid;
    $activityid = $activityobj->contextinstanceid;
    $activitybelong = false;

    if ($programid) {
        $sql = "SELECT prs.id, prs.course,prs.complete_activities, prs.activities "
                . "FROM {program_set} ps LEFT JOIN {program_rule_set} prs "
                . "ON ps.id = prs.setid WhERE ps.program = " . $programid;
        $programactivity = $DB->get_records_sql($sql, []);

        if ($programactivity) {
            foreach ($programactivity as $activity) {
                if ($activity->complete_activities == 0) {
                    $foundactivity = check_activity_presence($activityid, $activity->activities);
                    if ($foundactivity) {
                        $activitybelong = true;
                        break;
                    }
                } else {
                    $foundactivity = check_activity_presence($activityid, $activity->complete_activities);
                    if ($foundactivity) {
                        $activitybelong = true;
                        break;
                    }
                }
            }
        }
    }
    if ($activitybelong) {
        global $DB;
        $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
        $totalcompleted = 0;
        foreach ($sets as $set) {
            $userscore = get_set_score($set, $userid);
            $totalcompleted += $userscore->hours;
        }
        if (!$activitydata = $DB->get_record('useractivity_completedtime', ['userid' => $userid])) {
            $completionobj = new stdClass();
            $completionobj->userid = $userid;
            $completionobj->programid = $programid;
            $completionobj->cmid = $activityid;
            $completionobj->status = $activityobj->other['completionstate'];
            $completionobj->totalhours = $totalcompleted;
            $completionobj->timecompleted = $completedtime;
            $DB->insert_record('useractivity_completedtime', $completionobj);
        } else {
            $activitydata->programid = $programid;
            $activitydata->cmid = $activityid;
            $activitydata->status = $activityobj->other['completionstate'];
            $activitydata->totalhours = $totalcompleted;
            $activitydata->timecompleted = $completedtime;
            $DB->update_record('useractivity_completedtime', $activitydata);
        }
        return true;
    }
}

/**
 * Check whether activity related to training or not
 */
function check_activity_presence($id, $activites) {
    if (empty($activites)) {
        return false;
    }
    $activitylist = explode(',', $activites);
    if (in_array($id, $activitylist)) {
        return true;
    }
    return false;
}
/**
 * Recalculate user learning hours
 */
function recalculate_user_learninghours($userid) {
    global $DB;
    $thisyear = 1617235200;
    $completedactivites = $DB->get_records_sql(" SELECT cm.id, cmc.timemodified FROM {modules} m, {course_modules} cm
                                                  LEFT JOIN {course_modules_completion} cmc ON cmc.coursemoduleid = cm.id
                                                  WHERE cm.module = m.id AND m.visible = 1 AND cmc.userid = $userid
                                                  AND cmc.completionstate = 1 AND cmc.timemodified >= $thisyear
                                                  ORDER BY cmc.timemodified ASC", []);
    $learninghoursconfiguration = $DB->get_records('learning_hours_activities', []);
    $totalcompleted = 0;
    $lastcompletin = 0;
    $lastactivity = 0;
    if ($learninghoursconfiguration) {
        foreach ($learninghoursconfiguration as $key => $confighours) {
            $hoursconfig = json_decode($confighours->activities_hours);
            foreach ($hoursconfig as $id => $confighours) {
                if (isset($completedactivites[$id])) {
                    $totalcompleted += $confighours->hours;
                    $lastcompletin = $completedactivites[$id]->timemodified;
                    $lastactivity = $id;
                }
            }
        }
        if ($lastactivity) {
            if (!$activitydata = $DB->get_record('alluseractivity_compltime', ['userid' => $userid])) {
                $completionobj = new stdClass();
                $completionobj->userid = $userid;
                $completionobj->cmid = $lastactivity;
                $completionobj->status = 1;
                $completionobj->totalhours = $totalcompleted;
                $completionobj->timecompleted = $lastcompletin;
                $DB->insert_record('alluseractivity_compltime', $completionobj);
            } else {
                $activitydata->cmid = $lastactivity;
                $activitydata->status = 1;
                $activitydata->totalhours = $totalcompleted;
                $activitydata->timecompleted = $lastcompletin;
                $DB->update_record('alluseractivity_compltime', $activitydata);
            }
        }
    }
}
/**
 * Download request
 */
function learner_download_request($programid, $download) {
    global $USER, $DB;
    if (!$record = $DB->record_exists('program_learner_report',
        ['programid' => $programid, 'userid' => $USER->id, 'status' => 0, 'downloadtype' => SELECTED_TEAM_DOWNLOAD])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->programid = $programid;
        $insertrecord->downloadtype = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('program_learner_report', $insertrecord);
        $redireturl = new moodle_url('/local/learningpointsystem/trainingactivelearners.php', ['program' => $programid]);
        redirect($redireturl, get_string('downloadmessage', 'local_learningpointsystem'));
    }
    if (!$record = $DB->record_exists('program_learner_report',
        ['programid' => $programid, 'userid' => $USER->id, 'status' => 0, 'downloadtype' => FULL_TEAM_DOWNLOAD])) {
        $insertrecord = new stdClass();
        $insertrecord->userid = $USER->id;
        $insertrecord->programid = $programid;
        $insertrecord->downloadtype = $download;
        $insertrecord->status = 0;
        $insertrecord->timecreated = time();
        $insertrecord->timemodified = 0;
        $DB->insert_record('program_learner_report', $insertrecord);
        $redireturl = new moodle_url('/local/learningpointsystem/trainingactivelearners.php', ['program' => $programid]);
        redirect($redireturl, get_string('downloadmessage', 'local_learningpointsystem'));
    }
}
/**
 * Export User program Learner Report
 */
function user_program_learner_report_export($programid, $uid, $download) {
    global $DB, $CFG;
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');

    $table = get_program_learner_table($programid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '_' . date('d-m-Y H::i::s', time()) . '.xlsx';
    $tempdir = make_temp_directory('program/learnerreport');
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
    $context = context_user::instance($uid);
    $fileinfo = [
        'contextid' => $context->id,
        'component' => 'local_learningpointsystem', // Mod_[your-mod-name].
        'filearea' => 'learner_report', // Arbitrary string.
        'itemid' => $programid, // Use a unique id in the context of the filearea and you should be safe.
        'filepath' => '/', // Virtual path.
        'filename' => $filename];      // Virtual filename.
    $filestorage = get_file_storage();
    $file = $filestorage->create_file_from_pathname($fileinfo, $tempfile);
    $sql = 'Update {program_learner_report} set status=1 , timemodified=' . time() . ' Where programid=:program AND userid=:userid';
    $params = ['program' => $programid, 'userid' => $uid, 'downloadtype' => $download];
    $DB->execute($sql, $params);
}

/**
 * Create Learner download report
 */
function allprogram_learner_report_export($programid, $uid) {
    global $DB, $CFG;
    ini_set('max_execution_time', '600');
    require_once($CFG->dirroot . '/local/learningpointsystem/classes/excellib.class.php');
    $table = get_program_learner_table($programid);
    $matrix = [];
    $programname = $DB->get_record('program', ['id' => $programid], 'name');
    $filename = $programname->name . '.xlsx';
    $tempdir = make_temp_directory('program/alllearnerprogramreport');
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
    return ['filepath' => $tempfile, 'filename' => $filename];
}
/**
 * Get Learner program reports.
 */
function get_program_learner_table($programid) {
    global $DB;
    $table = new stdclass;
    $header = [get_string('pfnumber', 'local_learningpointsystem'),
              get_string('fullname'), get_string('status') . ' (completed/not completed)'];
    $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
    $program = new program_info($programid);
    $programusers = $program->get_enrol_activelearner(0, 0);
    $programusers = (object) $programusers;
    if (is_learningpointenable($programid)) {
        $totalhours = 0;
        $row = ['', '', ''];
        foreach ($sets as $set) {
            $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
            $header[] = $set->name;
            $header[] = '';
            $header[] = $set->name . ' ( Status)';
            $row[] = 'Learning hours' . ' (' . $points->learninghours . ')';
            $row[] = 'Point (' . $points->learningpoint . ')';
            $row[] = '';
            $totalhours += $points->learninghours;
        }
        $row[] = '';
        $header[] = "Total Learning hours" . '(' . $totalhours . ')';
        $header[] = get_string('completionstime', 'local_learningpointsystem');
        $table->head = $header;
        foreach ($programusers->users as $user) {
            $table->data[] = get_user_program_status($user->id, $programid, $user->lastactivitytime);
        }
        if (!isset($table->data) || !is_array($table->data)) {
            $table->data = [];
        }
        array_unshift($table->data, $row);
    } else {
        $row = ['', '', ''];
        $totalhours = 0;
        foreach ($sets as $set) {
            $points = $DB->get_record('set_learninghourspoint', ['setid' => $set->id]);
            $header[] = $set->name;
            $header[] = $set->name . ' ( Status)';
            $row[] = 'Learning hours' . ' (' . $points->learninghours . ')';
            $row[] = '';
            $totalhours += $points->learninghours;
        }
        $row[] = '';
        $header[] = "Total Learning hours" . '(' . $totalhours . ')';
        $header[] = get_string('completionstime', 'local_learningpointsystem');
        $table->head = $header;
        foreach ($programusers->users as $user) {
            $table->data[] = get_user_program_status($user->id, $programid, $user->lastactivitytime);
        }
        if (!isset($table->data) || !is_array($table->data)) {
            $table->data = [];
        }
        array_unshift($table->data, $row);
    }

    return $table;
}
/**
 * Previours completed activity
 */
function previously_completed_activity($activityobj, $programid) {
    global $DB;
    $userid = $activityobj->relateduserid;
    $params = [];
    $params['userid'] = $userid;
    $params['completionstate'] = 1;
    $activitycompleted = $DB->get_records('course_modules_completion', $params, ' timemodified DESC');
    if ($activitycompleted) {
        foreach ($activitycompleted as $activity) {
            $previours = previously_activity_completion($activity, $programid);
            if ($previours) {
                return true;
            }
        }
    }
}
/**
 * verify activiy belong to training or not
 */
function previously_activity_completion($activityobj, $programid) {
    global $DB;
    $userid = $activityobj->userid;
    $activityid = $activityobj->coursemoduleid;
    $activitybelong = false;

    if ($programid) {
        $sql = "SELECT prs.course,prs.complete_activities, prs.activities "
                . "FROM {program_set} ps LEFT JOIN {program_rule_set} prs "
                . "ON ps.id = prs.setid WhERE ps.program = " . $programid;
        $programactivity = $DB->get_records_sql($sql, []);

        if ($programactivity) {
            foreach ($programactivity as $activity) {
                if ($activity->complete_activities == 0) {
                    $foundactivity = check_activity_presence($activityid, $activity->activities);
                    if ($foundactivity) {
                        $activitybelong = true;
                        break;
                    }
                } else {
                    $foundactivity = check_activity_presence($activityid, $activity->complete_activities);
                    if ($foundactivity) {
                        $activitybelong = true;
                        break;
                    }
                }
            }
        }
    }
    if ($activitybelong) {
        global $DB;
        $sets = $DB->get_records('program_set', ['program' => $programid, 'parentsetidentity' => 0]);
        $totalcompleted = 0;
        foreach ($sets as $set) {
            $userscore = get_set_score($set, $userid);
            $totalcompleted += $userscore->hours;
        }
        $activitydata = $DB->get_record('useractivity_completedtime', ['userid' => $userid]);
        if (!$activitydata && ($totalcompleted != 0)) {
            $completionobj = new stdClass();
            $completionobj->userid = $userid;
            $completionobj->programid = $programid;
            $completionobj->cmid = $activityid;
            $completionobj->status = $activityobj->completionstate;
            $completionobj->totalhours = $totalcompleted;
            $completionobj->timecompleted = $activityobj->timemodified;
            $DB->insert_record('useractivity_completedtime', $completionobj);
        } else if ($totalcompleted != 0) {
            $activitydata->programid = $programid;
            $activitydata->cmid = $activityid;
            $activitydata->status = $activityobj->completionstate;
            $activitydata->totalhours = $totalcompleted;
            $activitydata->timecompleted = $activityobj->timemodified;
            $DB->update_record('useractivity_completedtime', $activitydata);
        }
        return true;
    }
}
