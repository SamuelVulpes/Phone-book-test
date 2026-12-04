<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

try {
    $entity = EntityFactory::createStudent([
        'tableName' => 'PHONE_BOOK.STUDENTS'
    ]);
    $status = $entity->update($_GET['id'],$data);
    jsonResponse([
        'status' => 'success',
        'message' => 'Update success',
        'updateStatus' => $status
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
