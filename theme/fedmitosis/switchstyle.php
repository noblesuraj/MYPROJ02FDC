<?php
require('../../config.php');
require_login();

$style = optional_param('style', 'default', PARAM_ALPHA);
if (!in_array($style, ['default', 'mitosis'])) {
    $style = 'default';
}

set_user_preference('theme_fedmitosis_style', $style);

redirect($_SERVER['HTTP_REFERER']);
