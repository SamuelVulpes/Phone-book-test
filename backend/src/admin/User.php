<?php

class UserClass
{

    public function __construct()
    {
        // Конструктор класса UserClass
    }

    public function executeQuery(string $sql, array $params = []): mixed
    {
        try {
            $host = DB_HOST;
            $user = DB_USER;
            $password = DB_PASSWORD;
            $conn = new PDO(
                "mysql:host={$host};charset=utf8mb4",
                $user,
                $password
            );
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            
            // Определяем тип запроса
            $queryType = strtoupper(substr(trim($sql), 0, 6));
            
            return match($queryType) {
                'SELECT' => $stmt->fetchAll(PDO::FETCH_ASSOC),
                'INSERT' => $conn->lastInsertId(),
                'UPDATE', 'DELETE' => $stmt->rowCount() > 0,
                default => $stmt->rowCount()
            };
        } catch (PDOException $e) {
            // Логируем ошибку
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }

    public function Authenticate($username, $password)
    {
        $sql = "SELECT * FROM users 
                WHERE username = :username and password = :password";
        $res = $this->executeQuery($sql, [':username' => $username, ':password' => $password]);
        return !empty($res) ? true : false;
    }

    private function token_generate($length = 32)
    {
        return bin2hex(random_bytes($length));
    }

    // public function getUserByUsername($username)
    // {
    //     $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username");
    //     $stmt->bindParam(':username', $username);
    //     $stmt->execute();
    //     return $stmt->fetch(PDO::FETCH_ASSOC);
    // }
}