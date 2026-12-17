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
 * Extends the Moodle admin_settingpage to support multiple tabbed settings pages.
 *
 * This class allows grouping of settings into tabs within a single admin settings page.
 *
 * @package    local_learningpointsystem
 * @copyright  Ballistic Learning Systems
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class local_learningpointsystem_admin_settingspage_tabs extends admin_settingpage {
    /** @var The tabs */
    protected $tabs = [];

    /**
     * Add a tab.
     *
     * @param admin_settingpage $tab A tab.
     */
    public function add_tab(admin_settingpage $tab) {
        foreach ($tab->settings as $setting) {
            $this->settings->{$setting->name} = $setting;
        }
        $this->tabs[] = $tab;
        return true;
    }
    /**
     * Adds a new tab to the current context.
     *
     * @param mixed $tab The tab to be added. This could be an array or object depending on implementation.
     * @return mixed The result of the add_tab operation.
     */
    public function add($tab) {
        return $this->add_tab($tab);
    }

    /**
     * Get tabs.
     *
     * @return array
     */
    public function get_tabs() {
        return $this->tabs;
    }

    /**
     * Generate the HTML output.
     *
     * @return string
     */
    public function output_html() {
        global $OUTPUT;

        $activetab = optional_param('activetab', '', PARAM_TEXT);
        $context = ['tabs' => []];
        $havesetactive = false;

        foreach ($this->get_tabs() as $tab) {
            $active = false;

            // Default to first tab it not told otherwise.
            if (empty($activetab) && !$havesetactive) {
                $active = true;
                $havesetactive = true;
            } else if ($activetab === $tab->name) {
                $active = true;
            }

            $context['tabs'][] = [
                'name' => $tab->name,
                'displayname' => $tab->visiblename,
                'html' => $tab->output_html(),
                'active' => $active,
            ];
        }

        if (empty($context['tabs'])) {
            return '';
        }

        return $OUTPUT->render_from_template('local_learningpointsystem/admin_setting_tabs', $context);
    }

}

