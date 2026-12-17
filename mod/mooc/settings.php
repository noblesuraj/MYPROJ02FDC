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
 * mooc module admin settings and defaults
 *
 * @package mod_mooc
 * @copyright  2009 Petr Skoda (http://skodak.org)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

if ($ADMIN->fulltree) {
    require_once("$CFG->libdir/resourcelib.php");

    $displayoptions = resourcelib_get_displayoptions(array(RESOURCELIB_DISPLAY_OPEN, RESOURCELIB_DISPLAY_POPUP));
    $defaultdisplayoptions = array(RESOURCELIB_DISPLAY_OPEN);

    //--- general settings -----------------------------------------------------------------------------------
    $settings->add(new admin_setting_configmultiselect('mooc/displayoptions',
        get_string('displayoptions', 'mooc'), get_string('configdisplayoptions', 'mooc'),
        $defaultdisplayoptions, $displayoptions));

    //--- modedit defaults -----------------------------------------------------------------------------------
    $settings->add(new admin_setting_heading('pagemodeditdefaults', get_string('modeditdefaults', 'admin'), get_string('condifmodeditdefaults', 'admin')));

    $settings->add(new admin_setting_configcheckbox('mooc/printheading',
        get_string('printheading', 'mooc'), get_string('printheadingexplain', 'mooc'), 1));
    $settings->add(new admin_setting_configcheckbox('mooc/printintro',
        get_string('printintro', 'mooc'), get_string('printintroexplain', 'mooc'), 0));
    $settings->add(new admin_setting_configselect('mooc/display',
        get_string('displayselect', 'mooc'), get_string('displayselectexplain', 'mooc'), RESOURCELIB_DISPLAY_OPEN, $displayoptions));
    $settings->add(new admin_setting_configtext('mooc/popupwidth',
        get_string('popupwidth', 'mooc'), get_string('popupwidthexplain', 'mooc'), 620, PARAM_INT, 7));
    $settings->add(new admin_setting_configtext('mooc/popupheight',
        get_string('popupheight', 'mooc'), get_string('popupheightexplain', 'mooc'), 450, PARAM_INT, 7));
}
