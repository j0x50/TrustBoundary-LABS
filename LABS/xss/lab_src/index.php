<?php
    $action = $_GET['action'] ?? NULL;
    $lab = $_GET['lab'] ?? NULL;

    switch ($action) {
        case 'html-injection':
            include __DIR__ . '/mvc/controllers/html-injection-c.php';
            break;
        case 'attribute-escape':
            include __DIR__ . '/mvc/controllers/attribute-escape-c.php';
            break;
        case 'stored-xss':
            include __DIR__ . '/mvc/controllers/stored-xss-c.php';
            break;
        case 'add_post':
            include __DIR__ . '/mvc/controllers/stored-xss-c.php';
            break;
        case 'print_posts':
            include __DIR__ . '/mvc/controllers/stored-xss-c.php';
            break;
        case 'remove_post':
            include __DIR__ . '/mvc/controllers/stored-xss-c.php';
            break;
        default:
            include __DIR__ . '/mvc/controllers/explanation-c.php';
            break;
    }
?>