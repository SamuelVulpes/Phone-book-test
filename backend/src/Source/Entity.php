<?php

abstract class Entity
{
    protected string $entityName;
    protected string $tableName;
    protected array $columns = [];
    protected string $primaryKey = 'id';
    protected array $foreignKeys = [];
    protected array $methods = [];
    
    // Конфигурация для разных СУБД
    protected array $dbConfig = [];
    
    public function __construct(array $config = [])
    {
        $this->initialize($config);
    }
    
    abstract protected function initialize(array $config = []): void;
    
    // Геттеры
    public function getEntityName(): string
    {
        return $this->entityName;
    }
    
    public function getTableName(): string
    {
        return $this->tableName;
    }
    
    public function getColumns(): array
    {
        return $this->columns;
    }
    
    public function getPrimaryKey(): string
    {
        return $this->primaryKey;
    }
    
    public function getForeignKeys(): array
    {
        return $this->foreignKeys;
    }
    
    public function getMethods(): array
    {
        return $this->methods;
    }
    
    // Методы для работы с данными
    public function toArray(): array
    {
        return [
            'entityName' => $this->entityName,
            'tableName' => $this->tableName,
            'columns' => $this->columns,
            'primaryKey' => $this->primaryKey,
            'foreignKeys' => $this->foreignKeys,
            'methods' => $this->methods,
        ];
    }
    
    // Проверка наличия метода
    public function hasMethod(string $methodName): bool
    {
        return in_array($methodName, $this->methods);
    }
    
    // Проверка наличия колонки
    public function hasColumn(string $columnName): bool
    {
        return in_array($columnName, $this->columns);
    }
    
    // Получение внешних ключей для таблицы
    public function getForeignKeysForTable(string $tableName): array
    {
        return $this->foreignKeys[$tableName] ?? [];
    }
}