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
 * @copyright  2018 Ballistic Learning Pvt. Ltd.
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     BL Team
 */
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/tablelib.php');
/**
 * manage table class
 */
class local_learningpointsystem_manage_table extends table_sql {

    /**
     * @var int $roleid The role we are including, 0 means all enrolled users
     */
    protected $roleid;

    /**
     * @var int $status The applied filter for the user's enrolment status.
     */
    protected $status;

    /**
     * @var bool $selectall Has the user selected all users on the page?
     */
    protected $selectall;
    /**variable
     * @var bool $iscollapsible
     */
    public $iscollapsible = false;
    /**
     * constructor
     */
    public function __construct($programid = null) {
        parent::__construct('local_learningpointsystem_manage_table');

        global $DB;

        $sqlwhere = '';
        $sqlparams = [];
        // Define the headers and columns.
        $headers = [];
        $columns = [];

        $headers[] = get_string('select');
        $columns[] = 'select';

        $headers[] = get_string('fullname');
        $columns[] = 'fullname';

        $headers[] = get_string('idnumber');
        $columns[] = 'idnumber';
        $headers[] = get_string('email');
        $columns[] = 'email';

        $headers[] = get_string('roles');
        $columns[] = 'roleid';

        $columns[] = 'status';
        $headers[] = get_string('action');

        $this->define_columns($columns);
        $this->define_headers($headers);
        if ($programid) {
            $sqlparams['program'] = $programid;
        }
        $sqlparams['delete'] = 0;
        $sqlparams['suspended'] = 0;
        $sqlwhere .= "  tue.program = :program AND u.deleted = :delete AND u.suspended = :suspended";
        $this->set_sql(
                'u.*, tue.roleid, tue.status, tue.program ', " {program_user_enrolment} AS tue
            JOIN {user} u  ON tue.userid = u.id
            ", $sqlwhere, $sqlparams);

        $this->no_sorting('checkboxcolumn');
        $this->no_sorting('status');
        $this->no_sorting('roleid');
    }
    /**
     * column full name
     */
    public function col_fullname($row) {
        // The $row variable contains all user fields, see sql query.
        global $OUTPUT;
        $col = $OUTPUT->user_picture($row, ['popup' => true]);
        $col .= fullname($row);
        return $col;
    }

    /**
     * User roles column.
     *
     * @param \stdClass $data
     * @return string
     */
    public function col_roleid($data) {
        global $OUTPUT, $DB;

        $role = $DB->get_record('role', ['id' => $data->roleid], 'shortname');
        return ucwords($role->shortname);
    }

    /**
     * Generate the status column.
     *
     * @param \stdClass $data The data object.
     * @return string
     */
    public function col_status($data) {
        global $CFG, $OUTPUT, $PAGE;
        $actions = [];
        $params['ue'] = $data->id;
        $params['program'] = $data->program;
        $params['formaction'] = 'singleunenrol';
        $title = get_string('unenrol', 'enrol');
        $icon = $OUTPUT->pix_icon('t/delete', $title);
        $url = new moodle_url('/local/learningpointsystem/unenroluser.php', $params);
        $deletebutton = html_writer::link($url, $icon, ['class' => 'unenrol']);
        return $deletebutton;
    }

    /**
     * Generate the select column.
     *
     * @param \stdClass $data
     * @return string
     */
    public function col_select($data) {
        if ($this->selectall) {
            $checked = 'checked="true"';
        } else {
            $checked = '';
        }
        return '<input type="checkbox" class="usercheckbox" name="user' . $data->id . '" ' . $checked . '/>';
    }

}

// Notification users.
/**
 * userlist notification
 */
class local_notification_userlist extends table_sql {
    /**
     * Holds the state of the "select all" checkbox.
     *
     * @var bool
     */
    protected $selectall;

    /**
     * Indicates whether the element is collapsible.
     *
     * @var bool
     */
    public $iscollapsible = false;
    /**
     * Constructor
     */
    public function __construct($programid = null) {
        parent::__construct('local_notification_userlist');

        global $DB;
        $sqlwhere = '';
        $sqlparams = [];
        // Define the headers and columns.
        $headers = [];
        $columns = [];

        $headers[] = get_string('pfnumber', 'local_learningpointsystem');
        $columns[] = 'idnumber';

        $headers[] = get_string('fullname');
        $columns[] = 'fullname';

        $headers[] = get_string('email');
        $columns[] = 'email';

        $headers[] = get_string('action');
        $columns[] = 'action';

        $this->define_columns($columns);
        $this->define_headers($headers);
        if ($programid) {
            $sqlparams['program'] = $programid;
        }
        $sqlwhere .= "nul.program = :program";
        $this->set_sql(
                'u.*, nul.program', "{program_notify_userlist} as nul
                    JOIN {user} u ON u.id = nul.userid AND u.idnumber = nul.pfnumber ", $sqlwhere, $sqlparams);
        $this->no_sorting('checkboxcolumn');
        $this->no_sorting('action');
    }
    /**
     * column full name
     * $row param
     */
    public function col_fullname($row) {
        // The $row variable contains all user fields, see sql query.
        global $OUTPUT;
        $col = fullname($row);
        return $col;
    }
    /**
     * action
     */
    public function col_action($row) {
        global $CFG, $OUTPUT, $PAGE;
        $actions = [];
        $params['userid'] = $row->id;
        $params['program'] = $row->program;
        $params['formaction'] = 'userremove';
        $title = get_string('remove');
        $icon = $OUTPUT->pix_icon('t/delete', $title);
        $url = new moodle_url('/local/learningpointsystem/unenroluser.php', $params);
        $deletebutton = html_writer::link($url, $icon, ['class' => 'unenrol']);
        return $deletebutton;
    }

}
