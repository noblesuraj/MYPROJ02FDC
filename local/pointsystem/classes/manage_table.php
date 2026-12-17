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
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/tablelib.php');
/**
 *
 * @package    local_pointsystem
 * @copyright  Ballistic learning systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_pointsystem_manage_table extends table_sql {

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
    /**
     * @var bool $iscollapsible
     */
    public $iscollapsible = false;
    /**
     * constructor
     */
    public function __construct($trainingid = null) {
        parent::__construct('local_pointsystem_manage_table');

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
        if ($trainingid) {
            $sqlparams['training'] = $trainingid;
        }
        $sqlwhere .= "  tue.training = :training";
        $this->set_sql(
                'u.* , tue.roleid, tue.status, tue.training ', " {training_user_enrolment} AS tue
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
        $params['training'] = $data->training;
        $params['formaction'] = 'singleunenrol';
        $title = get_string('unenrol', 'enrol');
        $icon = $OUTPUT->pix_icon('t/delete', $title);
        $url = new moodle_url('/local/pointsystem/unenroluser.php', $params);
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
/**
 * Training User with points
 */
class local_training_manage_table extends table_sql {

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
    /**
     * @var bool $iscollapsible
     */
    public $iscollapsible = false;
    /**
     * @var $setsfields
     */
    protected $setsfields;
     /**
      * constructor
      */
    public function __construct($trainingid = null) {
        parent::__construct('local_training_manage_table');

        global $DB;
        $sqlwhere = '';
        $sqlparams = [];
        // Define the headers and columns.
        $headers = [];
        $columns = [];

        $headers[] = get_string('fullname');
        $columns[] = 'fullname';

        $headers[] = 'PF Number';
        $columns[] = 'pfnumber';

        $columns[] = 'status';
        $headers[] = get_string('status');

        $sets = $DB->get_records('local_training_set', ['training' => $trainingid]);
        $extrafields = [];
        foreach ($sets as $set) {
             $headers[] = $set->name;
             $columns[] = $set->name;
             $extrafields[] = $set->name;
             $this->no_sorting("$set->name");
        }
        $columns[] = 'point';
        $headers[] = get_string('totalpoints', 'local_pointsystem');

        $columns[] = 'teampoints';
        $headers[] = get_string('teampoints', 'local_pointsystem');
        $this->define_columns($columns);
        $this->define_headers($headers);
        if ($trainingid) {
            $sqlparams['training'] = $trainingid;
        }
        $sqlwhere .= "tue.training = :training";
        $this->set_sql(
                'u.*, tue.*, u.idnumber as pfnumber', "{training_user_enrolment} as tue
                    JOIN {user} u ON u.id = tue.userid", $sqlwhere, $sqlparams);
        $this->no_sorting('checkboxcolumn');
        $this->no_sorting('status');
        $this->no_sorting('roleid');
        $this->setsfields = array_values($extrafields);
        $this->no_sorting('point');
        $this->no_sorting('set');
        $this->no_sorting('teampoints');
    }
    /**
     * column full name
     */
    public function col_fullname($row) {
        // The $row variable contains all user fields, see sql query.
        global $OUTPUT;
        $col = fullname($row);
        return $col;
    }

    /**
     * Generate the status column.
     *
     * @param \stdClass $data The data object.
     * @return string
     */
    public function col_status($row) {
        $status = '';
        global $DB;
        $point = $DB->get_record('training_completion', ['userid' => $row->userid,
        'trainingid' => $row->training]);
        if (!$point) {
            $status = get_string('notcompleted', 'local_pointsystem');
        } else if ($point && $point->status == 1) {
            $status = get_string('completed', 'local_pointsystem');
        } else {
             $status = get_string('notcompleted', 'local_pointsystem');
        }
        return $status;
    }

    /**
     * column team points
     */
    public function col_teampoints($row) {
        global $DB;
        // The $row variable contains all user fields, see sql query.
        $row->id = $row->userid;
        $teampoint = $DB->get_record('training_teambasedpoint', ['userid' => $row->userid,
        'trainingid' => $row->training], 'teampoint');
        if ($teampoint) {
            return $teampoint->teampoint;
        }
        return '-';
    }
    /**
     * Add column value for pfnumber
     */
    public function col_pfnumber($row) {
        return $row->pfnumber;
    }
    /**
     * Total point column -currently hide because client requested to hide it.
     */
    public function col_point($row) {
        // The $row variable contains all user fields, see sql query.
        $point = user_training_completion_status($row->training, $row->userid);
        return $point[1];
    }

    /**
     * Dynamic column for sets
     */
    public function other_cols($colname, $row) {
        global $DB;
        // Do not process if it is not a part of the extra fields.
        if (!in_array($colname, $this->setsfields)) {
            return '';
        }
        $sets = $DB->get_records('local_training_set', ['training' => $row->training]);
        foreach ($sets as $set) {
            $setpoint = get_set_point_user($set->id, $row->userid);
            if ($set->name == $colname) {
                $row->{$set->name} = ' (' . $setpoint . ')';
            }
        }

        return s($row->{$colname});
    }

}

/**
 * Notification users
 */
class local_notification_userlist extends table_sql {
    /**
     * @var $selectall
     */
    protected $selectall;
    /**
     * @var $iscollapsible
     */
    public $iscollapsible = false;
    /**
     * constructor
     */
    public function __construct($trainingid = null) {
        parent::__construct('local_notification_userlist');

        global $DB;
        $sqlwhere = '';
        $sqlparams = [];
        // Define the headers and columns.
        $headers = [];
        $columns = [];

        $headers[] = get_string('pfnumber', 'local_pointsystem');
        $columns[] = 'idnumber';

        $headers[] = get_string('fullname');
        $columns[] = 'fullname';

        $headers[] = get_string('email');
        $columns[] = 'email';

        $headers[] = get_string('action');
        $columns[] = 'action';
        $this->define_columns($columns);
        $this->define_headers($headers);
        if ($trainingid) {
            $sqlparams['training'] = $trainingid;
        }
        $sqlwhere .= "nul.training = :training";
        $this->set_sql(
                'u.*, nul.training', "{notify_user_list} as nul
                    JOIN {user} u ON u.id = nul.userid AND u.idnumber = nul.pfnumber ", $sqlwhere, $sqlparams);
        $this->no_sorting('checkboxcolumn');
        $this->no_sorting('action');
    }
    /**
     * column full name
     */
    public function col_fullname($row) {
        // The $row variable contains all user fields, see sql query.
        global $OUTPUT;
        $col = fullname($row);
        return $col;
    }
    /**
     * column action
     */
    public function col_action($row) {
        global $CFG, $OUTPUT, $PAGE;
        $actions = [];
        $params['userid'] = $row->id;
        $params['training'] = $row->training;
        $params['formaction'] = 'userremove';
        $title = get_string('remove');
        $icon = $OUTPUT->pix_icon('t/delete', $title);
        $url = new moodle_url('/local/pointsystem/unenroluser.php', $params);
        $deletebutton = html_writer::link($url, $icon, ['class' => 'unenrol']);
        return $deletebutton;
    }

}
