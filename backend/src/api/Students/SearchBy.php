<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';

function jsonResponse($data, $statusCode = 200)
{
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

try {
    $student = EntityFactory::createStudent([
        'tableName' => 'PHONE_BOOK.STUDENTS'
    ]);
    echo json_encode($student->getAll(
        ['name' => $_GET['search'], 'phone_number' => $_GET['search']],
        // [],
        ['name' => FILTER_TYPE::LIKE, 'phone_number' => FILTER_TYPE::LIKE],
        SPLIT_TYPE::OR
    ));
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());

    jsonResponse([
        'error' => 'Database error occurred',
        'status' => 'error'
    ], 500);

} catch (Exception $e) {
    jsonResponse([
        'error' => $e->getMessage(),
        'status' => 'error'
    ], 400);
}
