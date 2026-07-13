<?php

require_once("/var/www/html/classes/(3)Column.php");

class Table
{
    private string $name;
    private string $dbName;
    protected PDO $conn;
    /** @var Column[] */
    protected array $columns;
    /** @var Column[] */
    protected array $primaryKeys;

    public function __construct(string $name, string $dbName)
    {
        $this->name = $name;
        $this->dbName = $dbName;
    }
    /** Геттеры */
    public function getName() : string {
        return $this->name;
    }

    private function getcolumnsSQL(): string
    {
        $columnSQLs = [];
        
        foreach ($this->columns as $column) {
            $columnSQLs[] = $column->getSQL();
        }

        // Если нет явного PRIMARY KEY, добавляем стандартный id
        $hasPrimaryKey = false;
        foreach ($this->columns as $column) {
            if (strpos($column->getSQL(), 'PRIMARY KEY') !== false) {
                $hasPrimaryKey = true;
                break;
            }
        }

        if (!$hasPrimaryKey) {
            array_unshift($columnSQLs, "`id` INT NOT NULL AUTO_INCREMENT PRIMARY KEY");
        }

        return implode(" ,\n    ", $columnSQLs);
    }
    /** Сеттеры */
    public function addColumn(COLUMNTYPE $type, string $name): Column
    {
        $newColumn = new Column($type, $name);
        $this->columns[$name] = $newColumn;
        return $newColumn;
    }

    public function createTable(PDO $conn): void
    {
        $this->conn = $conn;
        
        $sql = "CREATE TABLE IF NOT EXISTS `{$this->dbName}`.`{$this->name}` (\n    " . 
               $this->getcolumnsSQL() . 
               "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        
        try {
            $this->conn->exec($sql);
            // echo "Table `{$this->name}` created successfully.\n";
        } catch (PDOException $e) {
            throw new Exception("Failed to create table `{$this->name}`: " . $e->getMessage());
        }
    }
    public function dropTable(PDO $conn): void
    {
        $this->conn = $conn;
        $sql = "DROP TABLE IF EXISTS `{$this->dbName}`.`{$this->name}`";
        $this->conn->exec($sql);
        echo "Table `{$this->name}` dropped.\n";
    }
}