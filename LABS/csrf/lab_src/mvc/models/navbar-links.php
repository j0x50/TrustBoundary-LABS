<?php

session_start();

header('Content-Type: application/json');

if (isset($_SESSION["user_id"])) {

    // Pages available to authenticated users
    $pages = [
        'CSRF explanation' => '/index?action=csrf',
        'Dashboard' => '/index?action=dashboard',
        'Logout' => '/index?action=logout'
    ];

} else {

    // Pages available to unauthenticated users
    $pages = [
        'CSRF explanation' => '/index?action=csrf',
        'Login' => '/index?action=login'
    ];

}

echo json_encode($pages);

?>