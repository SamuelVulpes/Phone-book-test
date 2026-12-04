<?php
require_once 'includes/config.php';

// Список разрешенных доменов (источников)
$allowedOrigins = [
    'http://localhost:8081',
    'http://localhost:8080',
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
    header("Access-Control-Allow-Credentials: true");
    header("Vary: Origin");
}
    
// CORS policy
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Max-Age: 86400");


$method = '_' . $_SERVER['REQUEST_METHOD'];
$_METHOD = $$method;

$data = json_decode(file_get_contents("php://input"),true);

switch (true) {
    case ($_SERVER['REQUEST_URI'] === '/'):
        require_once 'start.php';
        break;
    case preg_match('~^\/api\/~', $_SERVER['REQUEST_URI']):
        require_once 'api/api.php';
        break;
    default:
        header('Location: /');
        exit;
}
