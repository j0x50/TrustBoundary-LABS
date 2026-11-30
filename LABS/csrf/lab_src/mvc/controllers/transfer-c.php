<?php
    include_once __DIR__ . '/../models/db_connect.php';
    include_once __DIR__ . '/../models/transfer-m.php';

    $method = $_SERVER['REQUEST_METHOD'];
    $conn = db_connect();

    switch ($method) {
        case 'POST':
            include_once __DIR__ . '/../models/transfer-m.php';
            
            $conn = db_connect();
            $recipientId = $_POST['recipient_id'] ?? null;
            $amount = $_POST['amount'] ?? null;

            $success = transferMoney($conn, $recipientId, $amount);

            if ($success) {
                header("Location: /index.php");
                exit;
            } else {
                
            }

            break;
        default:
            header("Location: /index.php");
            exit;
            //break;
    }
?>