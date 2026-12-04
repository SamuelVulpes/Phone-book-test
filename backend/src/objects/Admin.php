<?php
require_once '/var/www/html/Source/Entity.php';
require_once '/var/www/html/Source/CRUD.php';
require_once '/var/www/html/Source/Relationship.php';
class Admin extends Entity
{
    use CrudMethods, RelationshipMethods;
    
    protected function initialize(array $config = []): void
    {
        $this->entityName = $config['entityName'] ?? 'Admin';
        $this->tableName = $config['tableName'] ?? 'ACCOUNTS.USERS';
        $this->columns = $config['columns'] ?? ['id', 'login','email','password','token'];
        $this->primaryKey = $config['primaryKey'] ?? 'id';
        $this->methods = $config['methods'] ?? ['Create', 'Update'];
        
        // Добавляем дополнительные методы доступные извне
        $this->methods = array_merge($this->methods, [
            'validateToken',
            'registrate'
        ]);
    }
    
    // Специфические методы для Admin
    
    public function validateToken($login, $token) 
    : bool
    {
        $users = $this->getAll(
            ['login'=>$login, 'token'=>$token],
            ['email' => FILTER_TYPE::EQUALS,'password' => FILTER_TYPE::EQUALS],
            SPLIT_TYPE::AND
        );
        if ($users && count($users) != 1) {
            return false;
        }

        return true;
    }

    public function createToken($length = 32) 
    : string
    {    
        $bytes = random_bytes((int) ceil($length / 2));
        return substr(bin2hex($bytes), 0, $length);
    }

    private function hashPassword($password, $salt = 'Рыбин Семён')
    : string
    {
        $fullHash = hash('sha256', $password . $salt);
        return substr($fullHash, 0, 30);
    }

    public function authorize($data)
    : mixed
    // bool, string
    {
        $login = $data['login'];
        $password = $data['password'];
        $hashedPassword = $this->hashPassword($password);

        $users = $this->getAll(
            ['login'=>$login, 'password'=>$hashedPassword],
            ['login' => FILTER_TYPE::EQUALS,'password' => FILTER_TYPE::EQUALS],
            SPLIT_TYPE::OR
        );
        if (count($users) != 1) return false;
        
        $token = $this->createToken();
        $user = $users[0];
        $updateResult = $this->update($user['id'], ['token'=>$token]);
        
        if (!$updateResult) return false;
        
        return $token;
    }

    public function registrate($data)
    : mixed
    // bool, string
    {
        $login = $data['login'];
        $email = $data['email'];
        $password = $data['password'];
        $hashedPassword = $this->hashPassword($password);
        $token = $this->createToken();

        $users = $this->getAll(
            ['login'=>$login, 'email'=>$email],
            ['login' => FILTER_TYPE::EQUALS, 'email' => FILTER_TYPE::EQUALS],
            SPLIT_TYPE::OR
        );
        if (count($users) > 0) return false;

        $data['password'] = $hashedPassword;
        $data['token'] = $token;
        $this->create($data);

        return $token;
    }

    public function exit($login, $token)
    : bool
    {
        $users = $this->getAll(
            ['login'=>$login, 'token'=>$token],
            ['login' => FILTER_TYPE::EQUALS, 'token' => FILTER_TYPE::EQUALS],
            SPLIT_TYPE::AND
        );
        if (count($users) != 1) return false;

        $data['token'] = $token;
        $user = $users[0];
        $updateResult = $this->update($user['id'], ['token'=>'']);

        if (!$updateResult) return false;

        return true;
    }
}