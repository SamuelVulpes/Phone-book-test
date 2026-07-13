<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
header("Content-Type: application/json");

$action = $_GET['action'] ?? '';
$entity = $_GET['entity'] ?? '';

if (!is_dir("/var/www/html/api/$entity/")) {
    http_response_code(404);
    echo json_encode(['error' => 'API endpoint not found']);
    return;
}

switch ($action) {
    case 'Auth':
        require_once "$entity/Auth.php";
        break;
    case 'GetWithGroup':
        if (!file_exists("/var/www/html/api/$entity/GetWithGroup.php")) {
            http_response_code(404);
            echo json_encode(['error' => 'API endpoint not found']);
            return;
        }
        require_once "$entity/GetWithGroup.php";
        break;
    case 'GetAll':
        if (!file_exists("/var/www/html/api/$entity/GetWithGroup.php")) {
            http_response_code(404);
            echo json_encode(['error' => 'API endpoint not found']);
            return;
        }
        require_once "$entity/GetAll.php";
        break;
    case 'SearchBy':
        if (!file_exists("/var/www/html/api/$entity/SearchBy.php")) {
            http_response_code(404);
            echo json_encode(['error' => 'API endpoint not found']);
            return;
        }
        require_once "$entity/SearchBy.php";
        break;
    case 'Create':
        if (!file_exists("/var/www/html/api/$entity/GetWithGroup.php")) {
            http_response_code(404);
            echo json_encode(['error' => 'API endpoint not found']);
            return;
        }
        require_once "$entity/Create.php";
        break;
    default:
        http_response_code(404);
        echo json_encode(['error' => 'API endpoint not found']);
}