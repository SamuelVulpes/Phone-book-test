<?php

require_once 'includes/config.php';

$method = '_' . $_SERVER['REQUEST_METHOD'];
$_METHOD = $$method;

$data = json_decode(file_get_contents("php://input"),true);

print_r($data);

switch (true) {
    case ($_SERVER['REQUEST_URI'] === '/'):
        require_once 'admin/index.php';
        break;
    case preg_match('~\/admin-panel~', $_SERVER['REQUEST_URI']):
        require_once 'admin/Page 1.php';
        break;
    case preg_match('~^\/api\/~', $_SERVER['REQUEST_URI']):
        require_once 'api/api.php';
        break;
    default:
        header('Location: /');
        exit;
}
