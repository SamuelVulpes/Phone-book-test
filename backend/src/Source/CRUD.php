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
            echo json_encode(['error' => 'Database error occurred', 'details' => $e->getMessage()]);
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
        
        $new_row_id = $this->executeQuery($sql, $allowedData);

        // Добавление записей для внешних ключей
        if (!$this->foreignKeys || count($this->foreignKeys) < 1) return (int) $new_row_id;

        foreach ($this->foreignKeys as $table => $keys) {
            // $keys[0] - ключ текущей таблицы
            // $keys[1] - ключ другой таблицы
            if (isset($data[$keys[0]])) {
                $foreignData = [
                    $keys[0] => $new_row_id,
                    $keys[1] => $data[$keys[1]],
                ];
                $foreignColumns = implode(', ', array_keys($foreignData));
                $foreignPlaceholders = ':' . implode(', :', array_keys($foreignData));
                $foreignSql = "INSERT INTO {$table} ($foreignColumns) VALUES ($foreignPlaceholders)";
                $this->executeQuery($foreignSql, $foreignData);
            }
        }
        
        return (int) $new_row_id;
    }
    
    public function update(int $id, array $data): bool
    {
        $allowedData = array_intersect_key($data, array_flip($this->columns));
        unset($allowedData[$this->primaryKey]);
        
        if (empty($allowedData)) return false;
        
        $set = [];
        foreach (array_keys($allowedData) as $column) {
            $set[] = "$column = :$column";
        }
        
        $sql = "UPDATE {$this->tableName} SET " . implode(', ', $set) . " WHERE id = :id";
        echo json_encode($sql);
        $allowedData['id'] = $id;
        
        return $this->executeQuery($sql, $allowedData) !== false;
    }
    
    public function delete(array $data): bool
    {
        $id = $data['id'] ?? null;
        if ($id === null) {
            return false;
        }
        // Удаление записей для внешних ключей
        (bool) $foreignKeysExist = false;
        (bool) $deletedForeign = false;
        $foreignKeysExist = $this->foreignKeys and count($this->foreignKeys) > 0;
        if ($foreignKeysExist) {
            foreach ($this->foreignKeys as $table => $keys) {
                // $keys[0] - ключ текущей таблицы
                // $keys[1] - ключ другой таблицы

                // Проверка на наличие записей с данным ключом
                $foreignGetSql = "SELECT * FROM {$table} WHERE {$keys[0]} = :id";
                $count = count($this->executeQuery($foreignGetSql, ['id' => $id]));
                if ($count < 1) {
                    $deletedForeign = true;
                    continue;
                };

                // Удаление дочерней записи
                $foreignSql = "DELETE FROM {$table} WHERE {$keys[0]} = :id";
                $deletedForeign = $this->executeQuery($foreignSql, ['id' => $id]);
            }
        }

        if ($foreignKeysExist && !$deletedForeign) return false; 
        // Удаление записи
        $result = False;
        $sql = "DELETE FROM {$this->tableName} WHERE {$this->primaryKey} = :id";
        $result = $this->executeQuery($sql, ['id' => $id]) !== false;

        return $result;
    }
    public function deleteById(int $id): bool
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