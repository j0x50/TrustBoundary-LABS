<?php 
    session_start();
    $action = $_GET['action'] ?? NULL;

    switch ($action) {
        case 'login':
            include __DIR__ . '/mvc/controllers/access-control-c.php';
            break;
        case 'logout':
            include __DIR__ . '/mvc/controllers/access-control-c.php';
            break;
        case 'dashboard':
            include __DIR__ . '/mvc/controllers/dashboard-c.php';
            break;
        case 'transfer':
            include __DIR__ . '/mvc/controllers/transfer-c.php';
            break;
        default:
            include __DIR__ . '/mvc/controllers/explanation-c.php';
            break;
    }
?>