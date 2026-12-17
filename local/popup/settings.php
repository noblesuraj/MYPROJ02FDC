<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

defined('MOODLE_INTERNAL') || die;

if ($hassiteconfig) {
    $ADMIN->add('localplugins', new admin_category('popup', get_string('pluginname', 'local_popup')));
    $popupsettings = new admin_externalpage('pop_setting', get_string('popupconfig', 'local_popup'), $CFG->wwwroot . '/local/popup/popup_configuration.php');
    $ADMIN->add('popup', $popupsettings);
}