<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

try {
    $entity = EntityFactory::createStudent([
        'tableName' => 'PHONE_BOOK.STUDENTS'
    ]);
    
    $result = $entity->getAll(
        ['surname' => $_GET['search'], 'phone_number' => $_GET['search']],
        ['surname' => FILTER_TYPE::LIKE, 'phone_number' => FILTER_TYPE::LIKE],
        SPLIT_TYPE::OR
    );
    jsonResponse($result, 200);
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
