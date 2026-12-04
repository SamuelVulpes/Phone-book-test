<?php
require_once '/var/www/html/Source/Entity.php';
require_once '/var/www/html/Source/CRUD.php';
require_once '/var/www/html/Source/Relationship.php';
class Group extends Entity
{
    use CrudMethods, RelationshipMethods;
    
    protected function initialize(array $config = []): void
    {
        $this->entityName = $config['entityName'] ?? 'Group';
        $this->tableName = $config['tableName'] ?? 'GROUPS';
        $this->columns = $config['columns'] ?? ['id', 'name'];
        $this->primaryKey = $config['primaryKey'] ?? 'id';
        $this->foreignKeys = $config['foreignKeys'] ?? [
            'PHONE_BOOK.STUDENTS' => ['group_id']
        ];
        $this->methods = $config['methods'] ?? ['GetAll', 'Create', 'Update', 'Delete'];
        
        // Добавляем дополнительные методы
        $this->methods = array_merge($this->methods, [
            // 'MethodName'
        ]);
    }
}