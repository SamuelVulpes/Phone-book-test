<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';

function jsonResponse($data, $statusCode = 200) 
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}



$result = [
  'status'=>'ok',
  'grid'=> []
];
$grid = [
  'title'=>'Группы',
  'pages'=>[
    [
      'name'=>'Основная информация',
      [
        'name'=>'Наименование',
        'field'=>'name',
        'type'=>'string'
      ],
    ]
  ],
  'rows'=>[
    // ['id'=>1], // Динамические данные
  ]
];
$result['grid'] = $grid;
echo json_encode($result);
return;

try 
{
  $group = EntityFactory::createStudent([
    'tableName' => 'PHONE_BOOK.GROUPS'
  ]);
  (array) $groups = $group->getAll();
  $result = [
    'status'=>'ok',
    'grid'=> [
    ]
  ];
  $grid = [
    'title'=>'Группы',
    'columns'=>[
      [
        'name'=>'Наименование',
        'field'=>'name',
        'type'=>'string',
        'width'=>180,
        'values'=>[] // Динамические данные
      ],
    ],
    'rows'=>[
      // ['id'=>1], // Динамические данные
    ]
  ];

  foreach ($groups as $item) {

    $groupName = $item['name'];
    array_push($grid['columns'][0]['values'],$groupName);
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
