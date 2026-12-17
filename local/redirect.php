<?php
/*
 * Calling by custom frompage functionality, 
 * Path must be defined as in config.php $CFG->customfrontpageinclude = $CFG->dirroot.'/local/customfrontpage.php';
 */
if (!is_siteadmin() && isloggedin() and !isguestuser() and isset($CFG->frontpageloggedin)) {
    echo html_writer::script('document.location.href="' . $CFG->wwwroot . '/local/learningpointsystem/dashboard.php"');
}