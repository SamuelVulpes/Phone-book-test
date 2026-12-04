<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

// $data - получается из index.php
try {
  $group = EntityFactory::createGroup([
      'tableName' => 'PHONE_BOOK.STUDENTS'
  ]);
  $result = $group->delete($data);
  jsonResponse([
    'status' => 'error',
    'message' => 'Student deleted error',
    'deleteStatus'=>$result
  ]);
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
