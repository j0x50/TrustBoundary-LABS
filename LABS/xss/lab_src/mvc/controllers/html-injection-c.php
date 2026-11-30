<?php
    $method = $_SERVER['REQUEST_METHOD'];

    switch ($method) {
        case 'POST':
            header("Location: /index.php?error=unavailable_action");
            exit;
        default: // GET request 
            require __DIR__ . "/../views/html-injection-v.php";
            require __DIR__ . "/../views/footer-v.php";
            break;
    }
?>