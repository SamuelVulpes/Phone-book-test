<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';
require_once __DIR__ . '/../jsonResponse.php';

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
jsonResponse($result, 200);