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
defined('MOODLE_INTERNAL') || die();
/**
 * program class
 */
abstract class program {
    /**
     * add
     */
    abstract public function add($data);
    /**
     * delete
     */
    abstract public function delete();
    /**
     * update
     */
    abstract public function update($data);
    /**
     * get
     */
    abstract public function get();
}
/**
 * program_info class
 */
class program_info extends program {
    /**
     * @var $table
     */
    public $table = 'program';
    /**
     * @var $id
     */
    public $id;
    /**
     * constructor
     */
    public function __construct($id = '') {

        $this->id = $id;
    }
    /**
     * add
     */
    public function add($data) {

        global $DB;
        if (empty($data->id)) {
            return $DB->insert_record($this->table, $data);
        }
    }
    /**
     * update
     */
    public function update($data) {

        global $DB;
        if (empty($this->id)) {
            throw new \moodle_exception("failed to update");
        }
        $data->id = $this->id;
        $DB->update_record($this->table, $data);
    }
    /**
     * data get
     */
    public function get() {

        global $DB;

        if (!$this->id) {
            return '';
        }
        return $DB->get_record($this->table, ['id' => $this->id], '*', MUST_EXIST);
    }
    /**
     * delete
     */
    public function delete() {

        global $DB;
    }
    /**
     * getting program enrolled user
     */
    public function get_program_user($page = 0, $perpage = 20, $where = null) {
        global $DB;

        if (!$this->id) {
            return '';
        }
        $programid = $this->id;
        $params = [];
        $params['program'] = $programid;
        $params['delete'] = 0;
        $params['suspended'] = 0;
        $order = ' ORDER BY tue.timecreated';
        $fields = 'SELECT  u.id, CONCAT(u.firstname, " ", u.lastname) as fullname, u.email,'
                . ' tue.*, u.id, u.idnumber as pfnumber ';
        $countfields = 'SELECT COUNT(1)';
        $sql = ' FROM {program_user_enrolment}  tue
                INNER JOIN {user}  u ON u.id = tue.userid
                WHERE tue.program = :program AND u.deleted = :delete AND u.suspended = :suspended '.$where;
        $totalusers = $DB->count_records_sql($countfields . $sql, $params);
        $availableusers = $DB->get_records_sql($fields . $sql . $order, $params, ($page * $perpage), $perpage);

        return ['totalusers' => $totalusers, 'users' => $availableusers];
    }
    /**
     * active enrolled students
     */
    public function get_enrol_activelearner($page = 0, $perpage = 20, $where = null) {
        global $DB;

        if (!$this->id) {
            return '';
        }
        $programid = $this->id;
        $params = [];
        $params['program'] = $programid;
        $params['delete'] = 0;
        $params['suspended'] = 0;
        $order = ' ORDER BY uc.totalhours DESC, uc.timecompleted ASC';
        $fields = 'SELECT  u.id, CONCAT(u.firstname, " ", u.lastname) as fullname, u.email,'
                . ' tue.*, u.id, u.idnumber as pfnumber , uc.totalhours, uc.timecompleted as lastactivitytime';
        $countfields = 'SELECT COUNT(1)';
        $sql = ' FROM {program_user_enrolment}  tue
                LEFT JOIN {user}  u ON u.id = tue.userid
                LEFT JOIN {useractivity_completedtime}  uc ON uc.userid = u.id
                WHERE tue.program = :program AND u.deleted = :delete AND u.suspended = :suspended AND uc.programid ='.$programid;
        $totalusers = $DB->count_records_sql($countfields . $sql, $params);
        $availableusers = $DB->get_records_sql($fields . $sql . $order, $params, ($page * $perpage), $perpage);

        return ['totalusers' => $totalusers, 'users' => $availableusers];
    }

}
/**
 * program set class
 */
class program_set extends program {
    /**
     * @var $table
     */
    public $table = 'program_set';
    /**
     * @var $rulesettable
     */
    public $rulesettable = 'program_rule_set';
    /**
     * @var $id
     */
    public $id;
    /**
     * @var $program
     */
    public $program;
    /**
     * constructor
     */
    public function __construct($id = '', $programid = '') {
        $this->id = $id;
        $this->program = $programid;
    }
    /**
     * add
     */
    public function add($setdata) {
        global $DB;
        if (!empty($setdata->id)) {
            return false;
        }
        return $DB->insert_record($this->table, $setdata);
    }
    /**
     * delete
     */
    public function delete() {
        global $DB;

        if (empty($this->id)) {
            return '';
        }
        if ($this->delete_rules($this->id)) {
            return $DB->delete_records($this->table, ['id' => $this->id]);
        }
        return '';
    }
    /**
     * get
     */
    public function get() {
        global $DB;
        if (!$this->id) {
            return '';
        }
        return $DB->get_record($this->table, ['id' => $this->id], '*', MUST_EXIST);
    }
    /**
     * update
     */
    public function update($data) {
        global $DB;
        if (empty($data->id)) {
            return false;
        }

        return $DB->update_record($this->table, $data);
    }
    /**
     * rule add
     */
    public function add_rule($data) {
        global $DB;
        if (!empty($data->id)) {
            return false;
        }

        return $DB->insert_record($this->rulesettable, $data);
    }
    /**
     * updating rule
     */
    public function update_rule($data) {
        global $DB;
        if (empty($data->id)) {
            return false;
        }

        return $DB->update_record($this->rulesettable, $data);
    }
    /**
     * getting rule
     */
    public function get_rules($setid) {
        global $DB;
        if (!$setid) {
            return '';
        }

        return $DB->get_records($this->rulesettable, ['setid' => $setid], 'sortorder DESC');
    }
    /**
     * getting program sets
     */
    public function get_program_sets() {
        global $DB;

        if (empty($this->program)) {

            return '';
        }

        return $DB->get_records($this->table, ['program' => $this->program, 'parentsetidentity' => 0], 'sortorder DESC');
    }
    /**
     * deleting rule
     */
    public function delete_rules($setid) {
        global $DB;
        if (empty($setid)) {
            return '';
        }
        return $DB->delete_records($this->rulesettable, ['setid' => $setid]);
    }
    /**
     * subset of program
     */
    public function get_program_subsets($setidentity) {
        global $DB;

        if (empty($this->program)) {

            return '';
        }
        return $DB->get_records($this->table, ['program' => $this->program, 'parentsetidentity' => $setidentity], 'sortorder DESC');
    }
}
