<?php
    include_once __DIR__ . '/../models/db_connect.php';
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'POST':
            include_once __DIR__ . '/../models/access-control-m.php';
            $action = $_POST['access_type'];
            $conn = db_connect();

            if ($action == 'login') {
                $success = loginUser($conn, $_POST["username"], $_POST["password"]);
            } else if ($action == 'register') {
                $success = registerUser($conn, $_POST["username"], $_POST["password"]);
            }

            if ($success) {
                header("Location: /index.php");
                exit;
            } else {
                header("Location: /index.php?error=1");
                exit;
            }

            break;
        default: // GET request 
            $action = $_GET['action'] ?? '';
            if ($action == 'logout') {
                include_once __DIR__ . '/../models/access-control-m.php';
                logoutUser();
                header("Location: /index.php");
                exit;
            } else {
                require __DIR__ . "/../views/access-control-v.php";
                require __DIR__ . "/../views/footer-v.php";
            }
            break;
    }
?>