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
        // $this->foreignKeys = $config['foreignKeys'] ?? [
        //     'PHONE_BOOK.STUDENTS_GROUPS' => ['group_id', 'student_id']
        // ];
        $this->methods = $config['methods'] ?? ['GetAll', 'Create', 'Update', 'Delete'];
        
        // Добавляем дополнительные методы
        $this->methods = array_merge($this->methods, [
            'GetByGroup', 
            'GetWithGroups',
            'GetFullName'
        ]);
    }
    
    // Специфические методы для Student
    public function getFullName(): string
    {
        return "{$this->getData()['surname']} {$this->getData()['name']} {$this->getData()['patronymic']}";
    }
    
    public function getByGroup(int $groupId): array
    {
        // Логика получения студентов по группе
        return $this->executeQuery(
            "SELECT s.* FROM {$this->tableName} s 
             JOIN STUDENTS_GROUPS sg ON s.id = sg.student_id 
             WHERE sg.group_id = :group_id",
            ['group_id' => $groupId]
        );
    }
    
    public function getWithGroups(int $id): array
    {
        $student = $this->getById($id);
        if (!$student) {
            return [];
        }
        
        $groups = $this->executeQuery(
            "SELECT g.* FROM GROUPS g 
             JOIN STUDENTS_GROUPS sg ON g.id = sg.group_id 
             WHERE sg.student_id = :student_id",
            ['student_id' => $id]
        );
        
        $student['groups'] = $groups;
        return $student;
    }
    
    private function getData(): array
    {
        // В реальном приложении здесь должно быть получение текущих данных
        return [];
    }
}