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

namespace theme_fedmitosis\output;

use moodle_url;
use html_writer;
use get_string;

defined('MOODLE_INTERNAL') || die;

/**
 * Renderers to align Moodle's HTML with that expected by Bootstrap
 *
 * @package    theme_fedmitosis
 * @copyright  2025 BLS
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
 
    public function render_theme_nav_context() {
        return [
            'isdark'    => (get_user_preferences('theme_fedmitosis_mode', 'light') === 'dark'),
            'isdefault' => (get_user_preferences('theme_fedmitosis_style', 'default') === 'default'),
            'ismitosis' => (get_user_preferences('theme_fedmitosis_style', 'default') === 'mitosis'),
        ];
    }
    
}
