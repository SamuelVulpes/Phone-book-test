<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

try {
  $entity = EntityFactory::createAdmin([
      'tableName' => 'ACCOUNTS.USERS'
  ]);
  $result = $entity->validateToken($_GET['login'],$_GET['token']);
  jsonResponse([
      'status' => 'success',
      'message' => 'You authorized',
      'tokenStatus'=>$result
  ], 200);
} 
catch (PDOException $e) {
  throw new Exception("Database connection failed: " . $e->getMessage());
}
