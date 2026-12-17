<?php
require('../../config.php');
require_login();

$mode = optional_param('mode', 'light', PARAM_ALPHA);
if (!in_array($mode, ['light', 'dark'])) {
    $mode = 'light';
}

set_user_preference('theme_fedmitosis_mode', $mode);

redirect($_SERVER['HTTP_REFERER']);
