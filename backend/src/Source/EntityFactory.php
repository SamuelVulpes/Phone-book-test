<?php

require_once '/var/www/html/objects/Student.php';
require_once '/var/www/html/objects/Group.php';
require_once '/var/www/html/objects/Admin.php';

require_once '/var/www/html/Source/Entity.php';
class EntityFactory
{
    private static array $instances = [];
    
    public static function create(string $entityClass, array $config = []): Entity
    {
        if (!class_exists($entityClass)) {
            throw new Exception("Class $entityClass not found");
        }
        
        $key = $entityClass . md5(serialize($config));
        
        if (!isset(self::$instances[$key])) {
            self::$instances[$key] = new $entityClass($config);
        }
        
        return self::$instances[$key];
    }
    
    public static function createStudent(array $config = []): Student
    {
        return self::create(Student::class, $config);
    }
    
    public static function createGroup(array $config = []): Group
    {
        return self::create(Group::class, $config);
    }
    public static function createAdmin(array $config = []): Admin
    {
        return self::create(Admin::class, $config);
    }
}