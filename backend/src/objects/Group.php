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
            'STUDENTS_GROUPS' => ['group_id', 'student_id']
        ];
        $this->methods = $config['methods'] ?? ['GetAll', 'Create', 'Update', 'Delete'];
        
        // Добавляем дополнительные методы
        $this->methods = array_merge($this->methods, [
            'GetStudents',
            'GetWithStudents'
        ]);
    }
    
    // Специфические методы для Group
    public function getStudents(int $groupId): array
    {
        return $this->executeQuery(
            "SELECT s.* FROM STUDENTS s 
             JOIN STUDENTS_GROUPS sg ON s.id = sg.student_id 
             WHERE sg.group_id = :group_id",
            ['group_id' => $groupId]
        );
    }
    
    public function getWithStudents(int $id): array
    {
        $group = $this->getById($id);
        if (!$group) {
            return [];
        }
        
        $group['students'] = $this->getStudents($id);
        return $group;
    }
}