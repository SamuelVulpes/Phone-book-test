<?php

$action = $_GET['action'] ?? '';
$entity = $_GET['entity'] ?? '';


if (!$entity or !is_dir("/var/www/html/api/$entity")) {
    switch ($action) {
        case 'GetSections':
            $sections = [
                'status'=>'ok',
                'sections'=>[
                    ['name'=>'section','placeholder'=>'Справочники', 'icon'=>'handbook', 'sections'=>[
                        ['name'=>'groups','placeholder'=>'Группы', 'icon'=>'groups'],
                        ['name'=>'students','placeholder'=>'Студенты', 'icon'=>'users'],
                    ]]
                ]
            ];
            http_response_code(200);
            echo json_encode($sections);
            break;
        
        default:
            http_response_code(404);
            echo json_encode(['error' => 'API endpoint not found']);
            break;
    }
    return;
}

$actions = [
    // [
    //     'name' => 'Auth',
    //     'file' => 'Auth.php'
    // ],
    [
        'name' => 'GetGrid',
        'file' => 'GetGrid.php'
    ],
    [
        'name' => 'GetWithGroup',
        'file' => 'GetWithGroup.php'
    ],
    [
        'name' => 'GetAll',
        'file' => 'GetAll.php'
    ],
    [
        'name' => 'GetById',
        'file' => 'GetById.php'
    ],
    [
        'name' => 'SearchBy',
        'file' => 'SearchBy.php'
    ],
    [
        'name' => 'Create',
        'file' => 'Create.php'
    ],
    [
        'name' => 'Update',
        'file' => 'Update.php'
    ],
    [
        'name' => 'Delete',
        'file' => 'Delete.php'
    ],
];

function apiEndpointError() {
    http_response_code(404);
    echo json_encode(['error' => 'API endpoint not found']);
}

foreach ($actions as $key => $value) {
    if ($action == $value['name']) {
        $file = $value['file'];
        // echo json_encode($entity);
        // echo json_encode($file);
        if (!file_exists("/var/www/html/api/$entity/$file")) {
            apiEndpointError();
            return;
        }
        require_once "$entity/{$value['name']}.php";
        return;
    }
}
apiEndpointError();