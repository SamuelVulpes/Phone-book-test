<?php
require_once __DIR__ . '/../../Source/EntityFactory.php';

try {
    $group = EntityFactory::createGroup([
        'tableName' => 'PHONE_BOOK.GROUPS'
    ]);
    echo json_encode($group->create($data));
} catch (PDOException $e) {
    throw new Exception("Database connection failed: " . $e->getMessage());
}
