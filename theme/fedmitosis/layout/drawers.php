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
 * A drawer based layout for the fedmitosis theme.
 *
 * @package   theme_fedmitosis
 * @copyright 2025 BLS
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

// Add block button in editing mode.
$addblockbutton = $OUTPUT->addblockbutton();

if (isloggedin()) {
    $courseindexopen = (get_user_preferences('drawer-open-index', true) == true);
    $blockdraweropen = (get_user_preferences('drawer-open-block') == true);
} else {
    $courseindexopen = false;
    $blockdraweropen = false;
}

if (defined('BEHAT_SITE_RUNNING') && get_user_preferences('behat_keep_drawer_closed') != 1) {
    $blockdraweropen = true;
}

$extraclasses = ['uses-drawers'];
if ($courseindexopen) {
    $extraclasses[] = 'drawer-open-index';
}

$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
if (!$hasblocks) {
    $blockdraweropen = false;
}
$courseindex = core_course_drawer();
if (!$courseindex) {
    $courseindexopen = false;
}

$bodyattributes = $OUTPUT->body_attributes($extraclasses);
$forceblockdraweropen = $OUTPUT->firstview_fakeblocks();

$secondarynavigation = false;
$overflow = '';
if ($PAGE->has_secondary_navigation()) {
    $tablistnav = $PAGE->has_tablist_secondary_navigation();
    $moremenu = new \core\navigation\output\more_menu($PAGE->secondarynav, 'nav-tabs', true, $tablistnav);
    $secondarynavigation = $moremenu->export_for_template($OUTPUT);
    $overflowdata = $PAGE->secondarynav->get_overflow_menu_data();
    if (!is_null($overflowdata)) {
        $overflow = $overflowdata->export_for_template($OUTPUT);
    }
}

$primary = new core\navigation\output\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$primarymenu = $primary->export_for_template($renderer);
$buildregionmainsettings = !$PAGE->include_region_main_settings_in_header_actions() && !$PAGE->has_secondary_navigation();
// If the settings menu will be included in the header then don't add it here.
$regionmainsettingsmenu = $buildregionmainsettings ? $OUTPUT->region_main_settings_menu() : false;

$header = $PAGE->activityheader;
$headercontent = $header->export_for_template($renderer);

$restrictmenuclass = '';
if(isset($USER->profile['restrictcontentuser']) && ($USER->profile['restrictcontentuser'] == 'TRUE')){
    $restrictmenuclass = 'd-none';
}

if(is_siteadmin()){
    $restrictmanagetraining = '';
}else{
    $restrictmanagetraining = 'd-none';
}
    
    $htmlclass='';
    $isdark = (get_user_preferences('theme_fedmitosis_mode', 'light') === 'dark');
    $isdefault = (get_user_preferences('theme_fedmitosis_style', 'default') === 'default');
    $ismitosis = (get_user_preferences('theme_fedmitosis_style', 'default') === 'mitosis');
    // 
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
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'bodyattributes' => $bodyattributes,
    'courseindexopen' => $courseindexopen,
    'blockdraweropen' => $blockdraweropen,
    'courseindex' => $courseindex,
    'primarymoremenu' => $primarymenu['moremenu'],
    'secondarymoremenu' => $secondarynavigation ?: false,
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'forceblockdraweropen' => $forceblockdraweropen,
    'regionmainsettingsmenu' => $regionmainsettingsmenu,
    'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
    'overflow' => $overflow,
    'headercontent' => $headercontent,
    'addblockbutton' => $addblockbutton,
    'customlogo' => $customlogo,
    'managetraining'=>  $restrictmanagetraining,
    'restrictmenu' => $restrictmenuclass,
    'footnotesetting' => get_config('theme_fedmitosis', 'footnote'),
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

echo $OUTPUT->render_from_template('theme_fedmitosis/drawers', $templatecontext);