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
/**
 * local training
 */
abstract class local_training {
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
 * training info
 */
class training_info extends local_training {
    /**
     * @var $table
     */
    public $table = 'local_training';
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
            throw new \core\exception\moodle_exception("failed to update");
        }
        $data->id = $this->id;
        $DB->update_record($this->table, $data);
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
     * delete
     */
    public function delete() {

        global $DB;
    }

}
/**
 * training set class
 */
class training_set extends local_training {
    /**
     * @var $table
     */
    public $table = 'local_training_set';
    /**
     * @var $rulesettable
     */
    public $rulesettable = 'local_training_rule_set';
    /**
     * @var $id
     */
    public $id;
    /**
     * @var $training
     */
    public $training;
    /**
     * constructor
     */
    public function __construct($id = '', $trainingid = '') {
        $this->id = $id;
        $this->training = $trainingid;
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
     * add rule
     */
    public function add_rule($data) {
        global $DB;
        if (!empty($data->id)) {
            return false;
        }

        return $DB->insert_record($this->rulesettable, $data);
    }
    /**
     * update rule
     */
    public function update_rule($data) {
        global $DB;
        if (empty($data->id)) {
            return false;
        }

        return $DB->update_record($this->rulesettable, $data);
    }
    /**
     * get rules
     */
    public function get_rules($setid) {
        global $DB;
        if (!$setid) {
            return '';
        }

        return $DB->get_records($this->rulesettable, ['setid' => $setid], 'sortorder DESC');
    }
    /**
     * get training sets
     */
    public function get_training_sets() {
        global $DB;

        if (empty($this->training)) {

            return '';
        }

        return $DB->get_records($this->table, ['training' => $this->training], 'sortorder DESC');
    }
    /**
     * delete rules
     */
    public function delete_rules($setid) {
        global $DB;
        if (empty($setid)) {
            return '';
        }
        return $DB->delete_records($this->rulesettable, ['setid' => $setid]);
    }

}
