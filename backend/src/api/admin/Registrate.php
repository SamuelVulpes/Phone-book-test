<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

try 
{
  $entity = EntityFactory::createAdmin([
      'tableName' => 'ACCOUNTS.USERS'
  ]);
  $result = $entity->registrate($data);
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
