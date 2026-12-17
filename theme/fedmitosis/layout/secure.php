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
 * A secure layout for the fedmitosis theme.
 *
 * @package   theme_fedmitosis
 * @copyright 2025 BLS
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = strpos($blockshtml, 'data-block=') !== false;
$bodyattributes = $OUTPUT->body_attributes();

    $htmlclass='';
    $isdark = (get_user_preferences('theme_fedmitosis_mode', 'light') === 'dark');
    $isdefault = (get_user_preferences('theme_fedmitosis_style', 'default') === 'default');
    $ismitosis = (get_user_preferences('theme_fedmitosis_style', 'default') === 'mitosis');
    // if($isdark==1 && $isdefault==1){
    //     $htmlclass="theme= default-dark";
    //     $lightmode=$OUTPUT->image_url('darkmode', 'theme');
    //     $customlogo= get_logo_url();
    // }elseif($isdark==0 && $ismitosis==1){
    //     $htmlclass="theme= mitosis-light";
    //     $lightmode=$OUTPUT->image_url('lightmode', 'theme');
    //     $customlogo= $OUTPUT->image_url('darklogo', 'theme');
    // }elseif($isdark==1 && $ismitosis==1){
    //     $htmlclass="theme= mitosis-dark";
    //     $lightmode=$OUTPUT->image_url('darkmode', 'theme');
    //     $customlogo= get_logo_url();
    // }elseif($isdark==0 && $ismitosis==0){
    //     $lightmode=$OUTPUT->image_url('lightmode', 'theme');
    //     $customlogo= get_logo_url();
    // }
    // if($isdark==1){
    //     $htmlclass="theme= mitosis-dark";
    //     $lightmode=$OUTPUT->image_url('darkmode', 'theme');
    //     $customlogo= get_logo_url();
    // }else{
    //     $htmlclass="theme= mitosis-light";
    //     $lightmode=$OUTPUT->image_url('lightmode', 'theme');
    //     $customlogo= $OUTPUT->image_url('darklogo', 'theme');
    // }
    $htmlclass="theme= mitosis-light";
    $lightmode=$OUTPUT->image_url('lightmode', 'theme');
    $customlogo= get_logo_url();
$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), "escape" => false]),
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes,
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'customlogo' => $customlogo,
    'isdark'    => $isdark,
    'isdefault' => $isdefault,
    'ismitosis' => $ismitosis,
    'htmlclass' => $htmlclass,
];
$templatecontext['logouturl'] = (new moodle_url('/login/logout.php', [
    'sesskey' => sesskey()
]))->out();

if (empty($PAGE->layout_options['noactivityheader'])) {
    $header = $PAGE->activityheader;
    $renderer = $PAGE->get_renderer('core');
    $templatecontext['headercontent'] = $header->export_for_template($renderer);
}

echo $OUTPUT->render_from_template('theme_fedmitosis/secure', $templatecontext);

