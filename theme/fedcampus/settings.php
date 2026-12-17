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
 * @package   theme_fedcampus
 * @copyright 2025 Team BLS
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {
    $settings = new theme_boost_admin_settingspage_tabs('themesettingfedcampus', get_string('configtitle', 'theme_fedcampus'));
    $page = new admin_settingpage('theme_fedcampus_general', get_string('generalsettings', 'theme_fedcampus'));

    $name = 'theme_fedcampus/logo';
    $title = get_string('logo', 'theme_fedcampus');
    $description = get_string('logodesc', 'theme_fedcampus');
    $setting = new admin_setting_configstoredfile($name, $title, $description, 'logo');
    $setting->set_updatedcallback('theme_fedcampus_update_settings_images');
    $page->add($setting);

    // Footnote setting.
    $name = 'theme_fedcampus/footnote';
    $title = get_string('footnotesetting', 'theme_fedcampus');
    $description = get_string('footnotesetting_desc', 'theme_fedcampus');
    $setting = new admin_setting_confightmleditor($name, $title, $description, '');
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Must add the page after definiting all the settings!
    $settings->add($page);

    // Advanced settings.
    $page = new admin_settingpage('theme_fedcampus_advanced', get_string('advancedsettings', 'theme_fedcampus'));

    // Raw SCSS to include before the content.
    $setting = new admin_setting_scsscode('theme_fedcampus/scsspre',
        get_string('rawscsspre', 'theme_fedcampus'), get_string('rawscsspre_desc', 'theme_fedcampus'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);

    // Raw SCSS to include after the content.
    $setting = new admin_setting_scsscode('theme_fedcampus/scss', get_string('rawscss', 'theme_fedcampus'),
        get_string('rawscss_desc', 'theme_fedcampus'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);
    
    $settings->add($page);

        // Slideshow1
    $page = new admin_settingpage('theme_fedcampus_studentslider', get_string('studentslidersettings', 'theme_fedcampus'));
    $page->add(new admin_setting_heading('theme_fedcampus_slideshow', get_string('slideshowheadingsub', 'theme_fedcampus'),
    format_text(get_string('slideshowdesc', 'theme_fedcampus'), FORMAT_MARKDOWN)));
    
    // Display Slideshow.
    $name = 'theme_fedcampus/toggleslideshow';
    $title = get_string('toggleslideshow', 'theme_fedcampus');
    $description = get_string('toggleslideshowdesc', 'theme_fedcampus');
    $yes = get_string('yes');
    $no = get_string('no');
    $default = 1;
    $choices = array(1 => $yes , 0 => $no);
    $setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
    $page->add($setting);

    // Number of slides.
    $name = 'theme_fedcampus/numberofslides';
    $title = get_string('numberofslides', 'theme_fedcampus');
    $description = get_string('numberofslides_desc', 'theme_fedcampus');
    $default = 3;
    $choices = array(
        1 => '1',
        2 => '2',
        3 => '3',
        4 => '4',
        5 => '5',
        6 => '6',
        7 => '7',
        8 => '8',
        9 => '9',
        10 => '10',
        11 => '11',
        12 => '12',
    );
    $page->add(new admin_setting_configselect($name, $title, $description, $default, $choices));

    // Slideshow settings.
    $numberofslides = get_config('theme_fedcampus', 'numberofslides');
    for ($i = 1; $i <= $numberofslides; $i++) {

        // This is the descriptor for Slide One.
        $name = 'theme_fedcampus/slide' . $i . 'info';
        $heading = get_string('slideno', 'theme_fedcampus', array('slide' => $i));
        $information = get_string('slidenodesc', 'theme_fedcampus', array('slide' => $i));
        $setting = new admin_setting_heading($name, $heading, $information);
        $page->add($setting);

        // Slide Image.
        $name = 'theme_fedcampus/slide' . $i . 'image';
        $title = get_string('slideimage', 'theme_fedcampus');
        $description = get_string('slideimagedesc', 'theme_fedcampus');
        $setting = new admin_setting_configstoredfile($name, $title, $description, 'slide' . $i . 'image');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $page->add($setting);

        // Slide Caption.
        $name = 'theme_fedcampus/slide' . $i . 'caption';
        $title = get_string('slidecaption', 'theme_fedcampus');
        $description = get_string('slidecaptiondesc', 'theme_fedcampus');
        $default = get_string('slidecaptiondefault', 'theme_fedcampus', array('slideno' => sprintf('%02d', $i) ));
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
        $page->add($setting);

        // Slide Description Text.
        $name = 'theme_fedcampus/slide' . $i . 'desc';
        $title = get_string('slidedesc', 'theme_fedcampus');
        $description = get_string('slidedesctext', 'theme_fedcampus');
        $default = get_string('slidedescdefault', 'theme_fedcampus');
        $setting = new admin_setting_confightmleditor($name, $title, $description, $default);
        $page->add($setting);
    }
    $settings->add($page);    
    
    // Slideshow2
    $page = new admin_settingpage('theme_fedcampus_adminslider', get_string('adminslidersettings', 'theme_fedcampus'));
    $page->add(new admin_setting_heading('theme_fedcampus_slideshow', get_string('slideshowheadingsub1', 'theme_fedcampus'),
    format_text(get_string('slideshowdesc', 'theme_fedcampus'), FORMAT_MARKDOWN)));
    
    // Display Slideshow.
    $name = 'theme_fedcampus/admintoggleslideshow';
    $title = get_string('toggleslideshow', 'theme_fedcampus');
    $description = get_string('toggleslideshowdesc', 'theme_fedcampus');
    $yes = get_string('yes');
    $no = get_string('no');
    $default = 1;
    $choices = array(1 => $yes , 0 => $no);
    $setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
    $page->add($setting);

    // Number of slides.
    $name = 'theme_fedcampus/numberofadminslides';
    $title = get_string('numberofslides', 'theme_fedcampus');
    $description = get_string('numberofslides_desc', 'theme_fedcampus');
    $default = 3;
    $choices = array(
        1 => '1',
        2 => '2',
        3 => '3',
        4 => '4',
        5 => '5',
        6 => '6',
        7 => '7',
        8 => '8',
        9 => '9',
        10 => '10',
        11 => '11',
        12 => '12',
    );
    $page->add(new admin_setting_configselect($name, $title, $description, $default, $choices));

    // Slideshow settings.
    $numberofadminslides = get_config('theme_fedcampus', 'numberofadminslides');
    
    for ($i = 1; $i <= $numberofadminslides; $i++) {

        // This is the descriptor for Slide One.
        $name = 'theme_fedcampus/adminslide' . $i . 'info';
        $heading = get_string('slideno', 'theme_fedcampus', array('slide' => $i));
        $information = get_string('slidenodesc', 'theme_fedcampus', array('slide' => $i));
        $setting = new admin_setting_heading($name, $heading, $information);
        $page->add($setting);

        // Slide Image.
        $name = 'theme_fedcampus/adminslide' . $i . 'image';
        $title = get_string('slideimage', 'theme_fedcampus');
        $description = get_string('slideimagedesc', 'theme_fedcampus');
        $setting = new admin_setting_configstoredfile($name, $title, $description, 'adminslide' . $i . 'image');
        $setting->set_updatedcallback('theme_reset_all_caches');
        $page->add($setting);

        // Slide Caption.
        $name = 'theme_fedcampus/adminslide' . $i . 'caption';
        $title = get_string('slidecaption', 'theme_fedcampus');
        $description = get_string('slidecaptiondesc', 'theme_fedcampus');
        $default = get_string('slidecaptiondefault', 'theme_fedcampus', array('slideno' => sprintf('%02d', $i) ));
        $setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
        $page->add($setting);

        // Slide Description Text.
        $name = 'theme_fedcampus/adminslide' . $i . 'desc';
        $title = get_string('slidedesc', 'theme_fedcampus');
        $description = get_string('slidedesctext', 'theme_fedcampus');
        $default = get_string('slidedescdefault', 'theme_fedcampus');
        $setting = new admin_setting_confightmleditor($name, $title, $description, $default);
        $page->add($setting);
    }

    $settings->add($page);
}
