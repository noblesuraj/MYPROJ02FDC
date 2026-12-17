<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'block_training';  // Recommended since 2.0.2 (MDL-26035). Required since 3.0 (MDL-48494)
$plugin->version = 2018120300;  // YYYYMMDDHH (year, month, day, 24-hr time)
$plugin->requires = 2018042400; // YYYYMMDDHH (This is the release version for Moodle 2.0)
//$plugin->dependencies = array('local_pointsystem' => 2018110201);