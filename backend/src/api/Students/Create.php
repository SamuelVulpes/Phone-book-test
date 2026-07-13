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
    $studentId = $student->create($_GET);
    
    $host = DB_HOST;
    $user = DB_USER;
    $password = DB_PASSWORD;
    $conn = new PDO(
        "mysql:host={$host};charset=utf8mb4",
        $user,
        $password
    );
    $stmt = $conn->prepare("INSERT INTO `PHONE_BOOK`.`STUDENTS_GROUPS` (group_id, student_id) 
                            VALUES (:group_id, :student_id)");
    $stmt->execute([
        'group_id' => $_GET['group_id'],
        'student_id' => $studentId
    ]);
    echo json_encode([
        'status' => 'success',
        'message' => 'Student created successfully'
    ]);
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
