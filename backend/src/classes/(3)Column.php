<?php

enum COLUMNTYPE
{
    case BOOLEAN;
    case INT;
    case VARCHAR;
    case TEXT;
    case FLOAT;
    case DATETIME;
}

class Column
{
    private string $name;
    private COLUMNTYPE $type;
    private ?int $length = null;
    private $default = null;
    private bool $nullable = false;
    private bool $primaryKey = false;
    private ?string $foreignKey = null;
    private ?string $foreignTable = null;

    public function __construct(COLUMNTYPE $type, string $name)
    {
        $this->type = $type;
        $this->name = $name;
    }
    /** Геттеры */
    public function getName(): string
    {
        return $this->name;
    }
    public function GetSQL(): string
    {
        if ($this->primaryKey && $this->type === COLUMNTYPE::INT) {
            return "`{$this->name}` INT NOT NULL AUTO_INCREMENT PRIMARY KEY";
        }

        $sql = "`{$this->name}` ";

        switch ($this->type) {
            case COLUMNTYPE::VARCHAR:
                $sql .= "VARCHAR";
                if (!isset($this->length) || $this->length <= 0) {
                    $this->length = 255;
                }
                break;
            case COLUMNTYPE::INT:
                $sql .= "INT";
                break;
            case COLUMNTYPE::FLOAT:
                $sql .= "FLOAT";
                break;
            case COLUMNTYPE::TEXT:
                $sql .= "TEXT";
                break;
            case COLUMNTYPE::DATETIME:
                $sql .= "DATETIME";
                break;
            case COLUMNTYPE::BOOLEAN:
                $sql .= "BOOLEAN";
                break;
        }

        // Добавляем длину только для VARCHAR
        if ($this->type === COLUMNTYPE::VARCHAR && isset($this->length) && $this->length > 0) {
            $sql .= "({$this->length}) ";
        } else {
            $sql .= " ";
        }

        // NULL/NOT NULL
        $sql .= $this->nullable ? "NULL " : "NOT NULL ";

        // DEFAULT
        if (isset($this->default)) {
            $defaultValue = $this->normalizeDefault();
            $sql .= "DEFAULT {$defaultValue} ";
        }

        // FOREIGN KEY
        if ($this->foreignTable !== null) {
            $sql .= ", CONSTRAINT `fk_{$this->foreignTable}_{$this->name}` ";
            $sql .= "FOREIGN KEY (`{$this->name}`) REFERENCES `{$this->foreignTable}`(`{$this->foreignKey}`) ";
            $sql .= "ON DELETE RESTRICT ON UPDATE CASCADE";
        }

        return trim($sql);
    }
    public function normalizeDefault(): string
    {
        if ($this->type === COLUMNTYPE::BOOLEAN) {
            if (is_bool($this->default)) {
                return $this->default ? 'TRUE' : 'FALSE';
            }
            if (strtolower((string) $this->default) === 'true') {
                return 'TRUE';
            }
            if (strtolower((string) $this->default) === 'false') {
                return 'FALSE';
            }
            return "'" . addslashes((string) $this->default) . "'";
        }

        if ($this->type === COLUMNTYPE::INT || $this->type === COLUMNTYPE::FLOAT) {
            return (string) $this->default;
        }

        if ($this->type === COLUMNTYPE::DATETIME && $this->default === 'CURRENT_TIMESTAMP') {
            return 'CURRENT_TIMESTAMP';
        }

        return "'" . addslashes((string) $this->default) . "'";
    }
    /** Сеттеры */
    public function setLength(int $length): self
    {
        $this->length = $length;
        return $this;
    }
    public function setDefault($default): self
    {
        $this->default = $default;
        return $this;
    }
    public function setForeignKey(Table $table, string $field = 'id'): self
    {
        $this->foreignKey = $field;
        $this->foreignTable = $table->getName();
        return $this;
    }
    public function nullable(): self
    {
        $this->nullable = true;
        return $this;
    }
    public function primaryKey(): self
    {
        $this->primaryKey = true;
        if ($this->primaryKey) {
            $this->nullable = false;
        }
        return $this;
    }
}