<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

function jsonResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

try {
    $entity = EntityFactory::createStudent([
        'tableName' => 'PHONE_BOOK.STUDENTS'
    ]);
    (array) $students = $entity->getAll();
    $result = [];
    foreach ($students as $item) {
        $studentId = $item['id'];
        $groupId = $item['group_id'];
        $stmt = $entity->executeQuery("SELECT * FROM `PHONE_BOOK`.`GROUPS` 
                                        WHERE id = :group_id", [
                                            'group_id' => $groupId
                                        ]);
        if (!empty($stmt)) {
            // Добавляем имя группы в элемент
            $item['group_name'] = $stmt[0]['name'];
        }
        // Добавляем элемент с информацией в результат
        $result[] = $item;
    }
    jsonResponse($result,200);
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
