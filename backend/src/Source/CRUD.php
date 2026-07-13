<?php
require_once '/var/www/html/includes/config.php';

enum FILTER_TYPE: string {
    case EQUALS = '=';
    case NOT_EQUALS = '!=';
    case LIKE = 'LIKE';
}

enum SPLIT_TYPE: string {
    case AND = 'AND';
    case OR = 'OR';
}

trait CrudMethods
{
    public function executeQuery(string $sql, array $params = []): mixed
    {
        try {
            $host = DB_HOST;
            $user = DB_USER;
            $password = DB_PASSWORD;
            $conn = new PDO(
                "mysql:host={$host};charset=utf8mb4",
                $user,
                $password
            );
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            
            // Определяем тип запроса
            $queryType = strtoupper(substr(trim($sql), 0, 6));
            
            return match($queryType) {
                'SELECT' => $stmt->fetchAll(PDO::FETCH_ASSOC),
                'INSERT' => $conn->lastInsertId(),
                'UPDATE', 'DELETE' => $stmt->rowCount() > 0,
                default => $stmt->rowCount()
            };
        } catch (PDOException $e) {
            // Логируем ошибку
            error_log("Database error: " . $e->getMessage());
            return false;
        }
    }
    function change_key($key,$new_key,&$arr,$rewrite=true){
        if(!array_key_exists($new_key,$arr) || $rewrite){
            $arr[$new_key]=$arr[$key];
            unset($arr[$key]);
            return true;
        }
            return false;
    }
    
    public function getAll(array $filters = [], $filterType = [], SPLIT_TYPE $splitType = SPLIT_TYPE::AND, array $orderBy = [])
    {
        $sql = "SELECT * FROM {$this->tableName}";
        
        if (!empty($filters)) {
            $where = [];
            if (!empty($filterType)) {
                foreach ($filterType as $key => $value) {
                    if ($this->hasColumn($key)) {
                        if ($value === FILTER_TYPE::NOT_EQUALS) {
                            $where[] = "$key != :$key";
                        }
                        else if ($value === FILTER_TYPE::LIKE) {
                            $filters[$key] = '%' . $filters[$key] . '%';
                            $where[] = "$key LIKE :$key";
                        } 
                        else {
                            $where[] = "$key = :$key";
                        }
                    }
                }
            }
            else {
                if (!empty($filters)) {
                    foreach ($filters as $key => $value) {
                        if ($this->hasColumn($key)) {
                            $where[] = "$key = :$key";
                        }
                    }
                }
            }
            if (!empty($where)) {
                $sql .= " WHERE " . implode(" {$splitType->value} ", $where);
            }
        }
        
        if (!empty($orderBy)) {
            $order = [];
            foreach ($orderBy as $column => $direction) {
                if ($this->hasColumn($column)) {
                    $order[] = "$column " . strtoupper($direction);
                }
            }
            if (!empty($order)) {
                $sql .= " ORDER BY " . implode(', ', $order);
            }
        }
        return $this->executeQuery($sql, $filters);
    }
    
    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->tableName} WHERE {$this->primaryKey} = :id";
        $result = $this->executeQuery($sql, ['id' => $id]);
        return $result[0] ?? null;
    }
    
    public function create(array $data)
    : int
    {
        $allowedData = array_intersect_key($data, array_flip($this->columns));
        unset($allowedData[$this->primaryKey]);
        
        $columns = implode(', ', array_keys($allowedData));
        $placeholders = ':' . implode(', :', array_keys($allowedData));
        
        $sql = "INSERT INTO {$this->tableName} ($columns) VALUES ($placeholders)";

        $this->executeQuery($sql, $allowedData);
        
        return (int) $this->lastInsertId();
    }
    
    public function update(int $id, array $data): bool
    {
        $allowedData = array_intersect_key($data, array_flip($this->columns));
        unset($allowedData[$this->primaryKey]);
        
        if (empty($allowedData)) {
            return false;
        }
        
        $set = [];
        foreach (array_keys($allowedData) as $column) {
            $set[] = "$column = :$column";
        }
        
        $sql = "UPDATE {$this->tableName} SET " . implode(', ', $set) . " WHERE {$this->primaryKey} = :id";
        $allowedData['id'] = $id;
        
        return $this->executeQuery($sql, $allowedData) !== false;
    }
    
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->tableName} WHERE {$this->primaryKey} = :id";
        return $this->executeQuery($sql, ['id' => $id]) !== false;
    }
    
    protected function lastInsertId(): int
    {
        $result = $this->executeQuery("SELECT id FROM {$this->tableName} ORDER BY id DESC LIMIT 1");
        return (int) $result[0]['id'];
    }
}