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
    $group = EntityFactory::createGroup([
        'tableName' => 'PHONE_BOOK.GROUPS'
    ]);
    echo json_encode($group->getAll());
} catch (PDOException $e) {
    throw new Exception("Database connection failed: " . $e->getMessage());
}