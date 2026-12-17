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

require('../../../config.php');
require_once($CFG->libdir . '/adminlib.php');
require_once($CFG->libdir . '/csvlib.class.php');
require_once('../lib.php');
require_once('./forms/upload_user_form.php');

$id = optional_param('id', '', PARAM_INT);
$programid = required_param('programid', PARAM_INT);
$previewrows = optional_param('previewrows', 10, PARAM_INT);
global $DB;
require_login();
$context = context_system::instance();
$PAGE->set_context($context);
if (!has_capability('local/learningpointsystem:manage_program', $context)) {
    throw new \moodle_exception('access', 'local_learningpointsystem');
}
$PAGE->set_url('/local/seatcreation/classes/uploaduser.php');
$PAGE->set_pagelayout('admin');
$PAGE->set_title(get_string('uploaduser', 'local_learningpointsystem'));
$returnurl = new moodle_url('/local/learningpointsystem/classes/uploaduser.php', ['programid' => $programid]);

$standardfields = ['pfnumber', 'email', 'firstname', 'lastname', 'roleid' ];
$extrafields = [];
if (empty($id)) {
    $mform1 = new upload_user_form('', ['programid' => $programid]);
    if ($data = $mform1->is_cancelled()) {
        $cancelurl = new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid]);
        redirect($cancelurl);
    } else if ($formdata = $mform1->get_data()) {
        $id = csv_import_reader::get_new_iid('uploaduser');
        $cir = new csv_import_reader($id, 'uploaduser');

        $content = $mform1->get_file_content('userfile');

        $readcount = $cir->load_csv_content($content, $formdata->encoding, $formdata->delimiter_name);
        $csvloaderror = $cir->get_error();
        unset($content);
        $programid = $formdata->programid;
        if (!is_null($csvloaderror)) {
            throw new \moodle_exception('csvloaderror', '', $returnurl, $csvloaderror);
        }
        $filecolumns = validate_user_upload_columns($cir, $standardfields, $extrafields, $returnurl);
    } else {
        echo $OUTPUT->header();
        $programname = $DB->get_field('program', 'name', ['id' => $programid]);
        $heading = $programname.' : '.get_string('enrolusers', 'local_learningpointsystem');

        $gobackbtn = html_writer::link(new moodle_url('/local/learningpointsystem/classes/enrol.php',
                     ['programid' => $programid]), '<i class="fa fa-angle-double-left" aria-hidden="true"></i> Back',
                     ['class' => 'btn btn-link float-right pr-0']);
        echo html_writer::tag('h2', $gobackbtn.'<span>'.$heading.'</span>', ['class' => 'page-title clearfix mb-5']);

        $mform1->display();
        echo $OUTPUT->footer();
        die;
    }
} else {
    $cir = new csv_import_reader($id, 'uploaduser');
    $filecolumns = validate_user_upload_columns($cir, $standardfields, $extrafields, $returnurl);
}

$mform2 = new upload_user_form1(null, ['columns' => $filecolumns, 'data' => ['id' => $id,  'programid' => $programid]]);
// If a file has been uploaded, then process it.
if ($data = $mform2->is_cancelled()) {
    $cir->cleanup(true);
    redirect($returnurl);
} else if ($data = $mform2->get_data()) {
    $cir->init();
    $linenum = 1; // Column header is first line.
    $skippuser = 0;
    $userenrolled = 0;
    while ($line = $cir->next()) {
        $linenum++;

        $user = new stdClass();
        // Add fields to user object.
        foreach ($line as $keynum => $value) {
            if (!isset($filecolumns[$keynum])) {
                // This should not happen.
                continue;
            }
            $key = $filecolumns[$keynum];

            $user->$key = trim($value);
        }
        $userid = $DB->get_field('user', 'id', ['idnumber' => $user->pfnumber, 'email' => $user->email]);
        $params = [];
        $params['program'] = $data->programid;
        $params['userid'] = $userid;
        if (!$record = $DB->record_exists('program_user_enrolment', $params)) {
             $DB->insert_record('program_user_enrolment',
             ['program' => $programid, 'userid' => $userid, 'cohortid' => 0,
             'roleid' => $user->roleid, 'status' => ENROL_USER_ACTIVE, 'timecreated' => time(), 'timemodified' => time()]);
             $userenrolled++;
        } else {
            $skippuser++;
        }
    }
    $cir->close();
    $cir->cleanup(true);
     \core\notification::info('User enrolled: '.$userenrolled.' <br> User skips:'.$skippuser);
    $url = new moodle_url('/local/learningpointsystem/classes/enrol.php', ['programid' => $programid]);
    redirect($url);
}
// Print the header.
echo $OUTPUT->header();
$programname = $DB->get_field('program', 'name', ['id' => $programid]);
echo $OUTPUT->heading($programname.' : '.get_string('uploaduserspreview', 'tool_uploaduser'));
$back = html_writer::tag('button', html_writer::link($returnurl, get_string('back')),
        ['class' => 'btn btn-secondary', 'value' => 'BACK']);
echo html_writer::tag('div', $back, ['class' => 'text-right mb-2']);

// Preview table data.
$data = [];
$errordata = [];
$cir->init();
$linenum = 1; // Column header is first line.
$noerror = true; // Keep status of any error.
while ($linenum >= 0 && $fields = $cir->next()) {
    $linenum++;
    $rowcols = [];
    $errorrowcols = [];
    $rowcols['status'] = '';
    $rowcols['line'] = $linenum;
    foreach ($fields as $key => $field) {
        $rowcols[$filecolumns[$key]] = s(trim($field));
    }
    $errorrowcols = $rowcols;
    $rowcols['status'] = [];
    if (!isset($rowcols['pfnumber'])) {
        $idnmaeduplicate = "Duplicate idnumber found.";
        $select = $DB->sql_like('idnumber', ':idnumber', false, true, false, '|');
        $params = ['idnumber' => $DB->sql_like_escape($rowcols['pfnumber'], '|')];

        if (!$DB->record_exists_select('user', $select, $params)) {
             $rowcols['status'][] = $stremailduplicate;
             $noerror = false;
        }
        $noerror = false;
    }
    if (!isset($rowcols['firstname'])) {
        $rowcols['status'][] = get_string('missingfirstname');
        $noerror = false;
    }

    if (!isset($rowcols['lastname'])) {
        $rowcols['status'][] = get_string('missinglastname');
        $noerror = false;
    }

    if (isset($rowcols['email'])) {
        if (!validate_email($rowcols['email'])) {
            $rowcols['status'][] = get_string('invalidemail');
            $noerror = false;
        }
        if (!empty($rowcols['pfnumber'])) {
            $stremailduplicate = 'Email and pfnumber does not matched.';
            $select = $DB->sql_like('email', ':email', false, true, false, '|'). ' AND idnumber = :idnumber';
            $params = ['email' => $DB->sql_like_escape($rowcols['email'], '|'), 'idnumber' => $rowcols['pfnumber']];
            if (!$DB->record_exists_select('user', $select, $params)) {
                $rowcols['status'][] = $stremailduplicate;
                $noerror = false;
            }
        }
    }
    if (!isset($rowcols['roleid'])) {
        $rowcols['status'][] = get_string('roleid', 'local_learningpointsystem');
        $noerror = false;
    }
    if ($noerror) {
        $rowcols['status'] = implode('<br/>', $rowcols['status']);
        $data[] = $rowcols;
    } else {
        $errorrowcols['status'] = implode('<br/>', $rowcols['status']);
        $errordata[] = $errorrowcols;
    }
}
if ($fields = $cir->next()) {
    $data[] = array_fill(0, count($fields) + 2, '...');
}
$cir->close();

$table = new html_table();
$table->id = "uupreview";
$table->attributes['class'] = 'generaltable';
$table->tablealign = 'center';
$table->summary = get_string('uploaduserspreview', 'tool_uploaduser');
$table->head = [];
$data = empty($errordata) ? $data : $errordata;
$table->data = $data;
$table->head[] = get_string('status');
$table->head[] = get_string('uucsvline', 'tool_uploaduser');
foreach ($filecolumns as $column) {
    $table->head[] = $column;
}
echo html_writer::tag('div', html_writer::table($table), ['class' => 'no-overflow mb-3 flexible-wrap']);

// Print the form if valid values are available.
if ($noerror) {
    $mform2->display();
} else {
    echo html_writer::tag('div', $back, ['class' => 'text-right mb-2']);
}

echo $OUTPUT->footer();
die;
