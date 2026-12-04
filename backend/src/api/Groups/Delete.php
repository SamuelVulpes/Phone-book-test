<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

try 
{
  $group = EntityFactory::createGroup([
      'tableName' => 'PHONE_BOOK.GROUPS'
  ]);
  $result = $group->delete($data);
  jsonResponse([
      'status' => 'success',
      'message' => 'Delete success',
      'deleteStatus' => $result 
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