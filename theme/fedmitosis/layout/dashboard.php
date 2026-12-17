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
 * TODO describe file dashboard
 *
 * @package    theme_fedmitosis
 * @copyright  2025 BLS
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');


// Add block button in editing mode.
$addblockbutton = $OUTPUT->addblockbutton();

$extraclasses = [];

if (is_siteadmin()) {
    
    if (get_config('theme_fedmitosis', 'admintoggleslideshow')) {
        require_once(dirname(__FILE__) . '/slideshow2.php');
        $extraclasses[] = 'has-slider';
    }
} else if($toggleslideshow1 = get_config('theme_fedmitosis', 'toggleslideshow')) {
    require_once(dirname(__FILE__) . '/slideshow1.php');
    $extraclasses[] = 'has-slider';
}

$blockshtml = $OUTPUT->blocks('side-pre');
$blockshtmbottom = $OUTPUT->blocks('side-bottom');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));

$restrictmenuclass = '';
if(isset($USER->profile['restrictcontentuser']) && ($USER->profile['restrictcontentuser'] == 'TRUE')){
    $restrictmenuclass = 'd-none';
}

if(is_siteadmin()){
    $restrictmanagetraining = '';
}else{
    $restrictmanagetraining = 'd-none';
}

$buildregionmainsettings = !$PAGE->include_region_main_settings_in_header_actions() && !$PAGE->has_secondary_navigation();
$regionmainsettingsmenu = $buildregionmainsettings ? $OUTPUT->region_main_settings_menu() : false;
$primary = new core\navigation\output\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$primarymenu = $primary->export_for_template($renderer);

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
$templatecontext= [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), "escape" => false]),
    'output' => $OUTPUT,
    'addblockbutton' => $addblockbutton,
    'sidepreblocks'=> $blockshtml,
    'sidebottomblocks' => $blockshtmbottom,
    'hasblocks' => $hasblocks,
    'primarymoremenu' => $primarymenu['moremenu'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'bodyattributes' => $OUTPUT->body_attributes($extraclasses),
    'regionmainsettingmenu' => $regionmainsettingsmenu,
    'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
    'customlogo' => $customlogo,
    'isadmin' => (is_siteadmin()),
    'footnotesetting' => get_config('theme_fedmitosis', 'footnote'),
    'managetraining'=>  $restrictmanagetraining,
    'restrictmenu' => $restrictmenuclass,
    'logout' => $OUTPUT->image_url('logout', 'theme'),
    'lightmode' => $lightmode,
    'calendar' => $OUTPUT->image_url('calendar', 'theme'),
    'courses' => $OUTPUT->image_url('courses', 'theme'),
    'dtheme' => $OUTPUT->image_url('dtheme', 'theme'),
    'isdark'    => $isdark,
    'isdefault' => $isdefault,
    'ismitosis' => $ismitosis,
    'htmlclass' => $htmlclass,
];
$templatecontext['logouturl'] = (new moodle_url('/login/logout.php', [
    'sesskey' => sesskey()
]))->out();

echo $OUTPUT->render_from_template('theme_fedmitosis/dashboard', $templatecontext);
