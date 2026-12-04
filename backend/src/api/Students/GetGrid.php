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
  $student = EntityFactory::createStudent([
    'tableName' => 'PHONE_BOOK.STUDENTS'
  ]);
  (array) $students = $student->getAll();
  $result = [
    'status'=>'ok',
    'grid'=> [
    ]
  ];
  $grid = [
    'title'=>'Студенты',
    'columns'=>[
      [
        'name'=>'ФИО',
        'field'=>'name',
        'type'=>'string',
        'width'=>180,
        'values'=>[] // Динамические данные
      ],
      [
        'name'=>'Группа',
        'field'=>'group',
        'type'=>'string',
        'width'=>180,
        'values'=>[] // Динамические данные
      ],
    ],
    'rows'=>[
      // ['id'=>1], // Динамические данные
    ]
  ];

  foreach ($students as $item) {
    // Добавляем элемент с информацией в результат
    // Добавление Фамилии И.О.
    $surname = $item['surname'];
    $name = $item['name'];
    $patronymic = "";
    if ($item['patronymic']) {
      $patronymic = $item['patronymic'];
    }
    $nsp_str = "$surname $name $patronymic";

    array_push($grid['columns'][0]['values'],$nsp_str);
    array_push($grid['rows'],['id'=>$item['id']]);
    
    $groupId = $item['group_id'];

    // Добавляем имя группы в элемент
    $stmt = $student->executeQuery("SELECT * FROM `PHONE_BOOK`.`GROUPS` 
                                    WHERE id = :group_id", [
                                        'group_id' => $groupId
                                    ]);
    if (!empty($stmt)) {
      $groupName = $stmt[0]['name'];
      array_push($grid['columns'][1]['values'],$groupName);
    }
  }

  $result['grid'] = $grid;

  echo json_encode($result);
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
