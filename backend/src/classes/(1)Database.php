<?php
require_once("/var/www/html/includes/config.php");
require_once("/var/www/html/classes/(2)Table.php");

class Database
{
    private string $name;
    private PDO $conn;
    private array $tables = [];

    public function __construct(string $name, string $host = DB_HOST, string $user = 'root', string $password = '123456')
    {
        $this->name = $name;

        echo $host . ' <br>';

        try {
            $this->conn = new PDO(
                "mysql:host={$host};charset=utf8mb4",
                $user,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );

            $this->createDatabase();
        } catch (PDOException $e) {
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }
    /** Геттеры */
    public function getConnection(): PDO
    {
        return $this->conn;
    }
    /** Сеттеры */
    private function createDatabase(): void
    {
        $sql = "CREATE DATABASE IF NOT EXISTS `{$this->name}` 
                CHARACTER SET utf8mb4 
                COLLATE utf8mb4_unicode_ci";
        $this->conn->exec($sql);
        $this->conn->exec("USE `{$this->name}`");

    }

    public function registrateTable(string $tableName): Table
    {
        if (isset($this->tables[$tableName])) {
            throw new Exception("Table `{$tableName}` already registered.");
        }

        $newTable = new Table($tableName, $this->name);
        $this->tables[$tableName] = $newTable;
        return $newTable;
    }
    public function createAllTables(): void
    {
        foreach ($this->tables as $table) {
            $table->createTable($this->conn);
            echo $table->getName() . ' <br>';
            $this->grantPrivilegesOnTable($table->getName());
        }
    }

    public function grantPrivilegesOnTable(
        string $tableName, 
        string $dbUser = DB_USER, 
        array $privileges = ['SELECT', 'INSERT', 'UPDATE', 'DELETE'],
        string $host = '%'
    ): void {
        $privilegesStr = implode(', ', $privileges);
        $grantSQL = "GRANT {$privilegesStr} ON `{$this->name}`.`{$tableName}` TO '{$dbUser}'@'{$host}'";
        echo $grantSQL . ' <br>';
        $this->conn->exec($grantSQL);
        $this->conn->exec("FLUSH PRIVILEGES");
        echo "Privileges granted on table `{$tableName}`.\n";
    }
}