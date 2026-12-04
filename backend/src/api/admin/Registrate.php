<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';

function jsonResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

try 
{
  $entity = EntityFactory::createAdmin([
      'tableName' => 'ACCOUNTS.USERS'
  ]);
  $result = $entity->registrate($data);
  if (!$result) {
    jsonResponse([
        'status' => 'error',
        'message' => 'Account creation error'
    ], 400);
  }
  jsonResponse([
      'status' => 'success',
      'message' => 'Account created successfully',
      'token' => $result 
  ], 200);
} 
catch (PDOException $e) 
{
    error_log("Database error: " . $e->getMessage());

    jsonResponse([
        'error' => 'Database error occurred',
        'status' => 'error'
    ], 500);

} 
catch (Exception $e) 
{
  jsonResponse([
        'error' => $e->getMessage(),
        'status' => 'error'
    ], 400);
}
