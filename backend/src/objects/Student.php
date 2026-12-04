<?php
require_once '/var/www/html/Source/Entity.php';
require_once '/var/www/html/Source/CRUD.php';
require_once '/var/www/html/Source/Relationship.php';
class Student extends Entity
{
    use CrudMethods, RelationshipMethods;
    
    protected function initialize(array $config = []): void
    {
        $this->entityName = $config['entityName'] ?? 'Student';
        $this->tableName = $config['tableName'] ?? 'STUDENTS';
        $this->columns = $config['columns'] ?? ['id', 'name', 'surname', 'patronymic', 'phone_number', 'praepostor', 'group_id'];
        $this->primaryKey = $config['primaryKey'] ?? 'id';
        // $this->foreignKeys = $config['foreignKeys'] ?? [];
        $this->methods = $config['methods'] ?? ['GetAll', 'Create', 'Update', 'Delete'];
        
        // Добавляем дополнительные методы
        $this->methods = array_merge($this->methods, [
            // 'MethodName'
        ]);
    }
}