<?php
    include_once __DIR__ . '/../models/db_connect.php';
    include_once __DIR__ . '/../models/dashboard-m.php';

    $method = $_SERVER['REQUEST_METHOD'];
    $conn = db_connect();

    switch ($method) {
        case 'POST':
            include_once __DIR__ . '/../models/access-control-m.php';

            break;
        default:
            $balance = getUserBalance($conn);

            require __DIR__ . "/../views/dashboard-v.php";
            require __DIR__ . "/../views/footer-v.php";
            break;
    }
?>