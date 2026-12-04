<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';

// $data - получается из index.php
try {
  $group = EntityFactory::createGroup([
      'tableName' => 'PHONE_BOOK.STUDENTS'
  ]);
  $result = $group->delete($data);
  if ($result) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Student deleted successfully',
    ]);
  }
  else {
    echo json_encode([
      'status' => 'error',
      'message' => 'Student deleted error',
    ]);
  }
} catch (PDOException $e) {
  throw new Exception("Database connection failed: " . $e->getMessage());
}
