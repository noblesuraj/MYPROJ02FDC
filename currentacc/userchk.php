<?php

require_once(__DIR__ . '/../config.php');

global $USER, $CFG, $DB;
require_login();
$user = $DB->get_record('user', array('id' => $USER->id));
if (!empty($user->idnumber)) {
    $status = 0;
    $context = context_system::instance();
    $userroles = get_user_roles($context, $user->id);
    foreach ($userroles as $userrole) {
        if (in_array($userrole->shortname, array('manager', 'coursecreator'))) {
            $status = 1;
            break;
        }
    }
    if ($status || !empty($user)) {
        header("location:http://119.81.222.90/login/check/$user->idnumber/$user->username");
    }else{
        print_error("User is not valid");
    }
} else {
    print_error("PF Number is not found");
    die;
}