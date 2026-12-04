<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';

function jsonResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

try {
  $entity = EntityFactory::createAdmin([
      'tableName' => 'ACCOUNTS.USERS'
  ]);
  $result = $entity->validateToken($_GET['login'],$_GET['token']);
  if (!$result) {
    jsonResponse([
        'status' => 'error',
        'message' => 'Token outdated'
    ], 403);
  }
  jsonResponse([
      'status' => 'success',
      'message' => 'You authorized',
      'tokenStatus'=>$result
  ], 200);
} 
catch (PDOException $e) {
  throw new Exception("Database connection failed: " . $e->getMessage());
}
