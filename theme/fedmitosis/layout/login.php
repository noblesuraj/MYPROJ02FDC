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

defined('MOODLE_INTERNAL') || die();

/**
 * A login page layout for the fedmitosis theme.
 *
 * @package   theme_fedmitosis
 * @copyright 2025 BLS
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$bodyattributes = $OUTPUT->body_attributes();
// BL Core hack by Pardeep
// This is to redirect forgot_password.php to login/index.php
$currentpage = basename($_SERVER['PHP_SELF']);
if ($currentpage === 'forgot_password.php') {
    redirect(new moodle_url('/login/index.php'));
    exit;
}
// End of BL core hack by Pardeep
$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), "escape" => false]),
    'output' => $OUTPUT,
    'bodyattributes' => $bodyattributes,
    'fedbanklogo' => $OUTPUT->image_url('fb_logo', 'theme'),
    'fedmitosissquarelogo' => get_squarelogo_url(),
    'siteurl' => $CFG->wwwroot
];
$footnotesetting = get_config('theme_fedmitosis', 'footnote');
$templatecontext['footnotesetting'] = $footnotesetting;
$templatecontext['logouturl'] = (new moodle_url('/login/logout.php', [
    'sesskey' => sesskey()
]))->out();

echo $OUTPUT->render_from_template('theme_fedmitosis/login', $templatecontext);

