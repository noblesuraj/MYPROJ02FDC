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
 * Classes to enforce the various access rules that can apply to a quiz.
 *
 * @package    block_quiz_results
 * @copyright  2009 Tim Hunt
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

/**
 * Block block_training class definition.
 *
 * This block can be added to a course page or a quiz page to display of list of
 * the best/worst students/groups in a particular quiz.
 *
 * @package    block_training

 */
class block_training extends block_base {

    function init() {
        $this->title = get_string('pluginname', 'block_training');
    }
    
    /**
     * Default return is false - header will be shown
     * @return boolean
     */
    function hide_header() {
        return false;
    }

    function instance_config_save($data, $nolongerused = false) {
        parent::instance_config_save($data);
    }

    function get_content() {
        global $CFG;
         if (isset($this->config)) {
            if (empty($this->config->title)) {
                $this->title = '<a href="'.$CFG->wwwroot. '/local/pointsystem/leaderboard.php">'.get_string('pluginname', 'block_training').'</a>';
            } else {
                $this->title = '<a href="'.$CFG->wwwroot. '/local/pointsystem/leaderboard.php">'.$this->config->title.'</a>';
            }
        }
        $this->content = new stdClass;
        require_once $CFG->dirroot . '/blocks/training/lib.php';
        $trainings = enrolled_trainings();
        if (!empty($trainings)) {
            $this->content->text = '';
            $this->content->text .= html_writer::start_tag('div', array('class'=>'mytrainig-block'));  
//            $leaderboardlink = '<a href="'.$CFG->wwwroot. '/local/pointsystem/leaderboard.php"><i class="fa fa-tree" aria-hidden="true"></i> Go to Leaderboard</a>';
//            $this->content->text .= html_writer::tag('h5', ''.$leaderboardlink);
            foreach ($trainings as $training) {
                global $DB;                
                $trainingname = $DB->get_record('local_training', array('id' => $training, 'visible'=> 1), 'name, id');
                if(!empty($trainingname)){                                      
                    $this->content->text .= html_writer::start_tag('div', array('class'=>'mytrainig-list', 'id'=>'mytrainig'.$training));
                        $this->content->text .= html_writer::tag('h4', $trainingname->name);
                        $this->content->text .= get_set_details($training);                   
                    $this->content->text .= html_writer::end_tag('div');
                }           
            }
            $this->content->text .= html_writer::end_tag('div');
        } else {
            $this->content->text = '<div class="alert alert-info">You are not enrolled in any training program</div>';
        }
        return $this->content;
    }

    function instance_allow_multiple() {
        return true;
    }

    function applicable_formats() {
        return array('all' => true);
    }

}
