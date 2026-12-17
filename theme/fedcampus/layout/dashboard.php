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
 * @package    theme_fedcampus
 * @copyright  2025 Team BLS
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');


// Add block button in editing mode.
$addblockbutton = $OUTPUT->addblockbutton();

$extraclasses = [];

if (is_siteadmin()) {
    
    if (get_config('theme_fedcampus', 'admintoggleslideshow')) {
        require_once(dirname(__FILE__) . '/slideshow2.php');
        $extraclasses[] = 'has-slider';
    }
} else if($toggleslideshow1 = get_config('theme_fedcampus', 'toggleslideshow')) {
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
    'customlogo' => get_logo_url(),
    'isadmin' => (is_siteadmin()),
    'footnotesetting' => get_config('theme_fedcampus', 'footnote'),
    'managetraining'=>  $restrictmanagetraining,
    'restrictmenu' => $restrictmenuclass,
];

echo $OUTPUT->render_from_template('theme_fedcampus/dashboard', $templatecontext);