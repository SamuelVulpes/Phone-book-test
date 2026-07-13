<?php

trait RelationshipMethods
{
    protected array $relatedEntities = [];
    
    public function addRelatedEntity(string $relationName, Entity $entity): void
    {
        $this->relatedEntities[$relationName] = $entity;
    }
    
    public function getRelatedEntity(string $relationName): ?Entity
    {
        return $this->relatedEntities[$relationName] ?? null;
    }
    
    public function getRelatedData(string $relationName, int $id): array
    {
        if (!isset($this->relatedEntities[$relationName])) {
            return [];
        }
        
        $foreignKeys = $this->getForeignKeysForTable($relationName);
        if (empty($foreignKeys)) {
            return [];
        }
        
        // Здесь логика получения связанных данных
        return [];
    }
    
    // Получение данных с загрузкой связей
    public function getWithRelations(int $id, array $relations = []): array
    {
        $data = $this->getById($id);
        if (!$data) {
            return [];
        }
        
        foreach ($relations as $relationName) {
            if (isset($this->relatedEntities[$relationName])) {
                $data[$relationName] = $this->getRelatedData($relationName, $id);
            }
        }
        
        return $data;
    }
}