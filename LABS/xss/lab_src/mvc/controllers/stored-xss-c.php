<?php
    include_once __DIR__ . "/../models/db_connect.php";
    $conn = db_connect();

    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'POST':
            include_once __DIR__ . "/../models/stored-xss-m.php";
            $action = $_GET['action'];
            
            if ($action === 'add_post') {
                add_post($conn);
            } else if ($action === 'print_posts') {
                print_posts($conn);
            } else if ($action === 'remove_post') {
                remove_post($conn);
            } else {
                header("Location: /index.php?error=unavailable_action");
                exit;
            }

            break;
        default: // GET request 
            require __DIR__ . "/../views/stored-xss-v.php";
            require __DIR__ . "/../views/footer-v.php";
            break;
    }
?>