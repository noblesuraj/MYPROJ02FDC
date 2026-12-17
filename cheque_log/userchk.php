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
        header("location:https://10.250.7.180/cheque/login.php?uid=$user->id&&un=$user->username&&pf=$user->idnumber&&st=$status");
    }else{
        print_error("User is not valid");
    }
} else {
    print_error("PF Number is not found");
    die;
}