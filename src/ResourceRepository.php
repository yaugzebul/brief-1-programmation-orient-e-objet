<?php

class ResourceRepository
{
    private PDO $connection;

    public function __construct(Database $database)
    {
        $this->connection = $database->getConnection();
    }

    /**
     * @return Resource[]
     */
    public function findAll(): array // Lister les ressources
    {
        $statement = $this->connection->query('SELECT * FROM resources ORDER BY created_at DESC');
        $rows = $statement->fetchAll();
        
        $resources = [];
        foreach ($rows as $row) {
            $resources[] = Resource::fromArray($row);
        }
        
        return $resources;
    }

    public function findById(int $id): ?Resource // Trouver une ressource par son ID
    {
        $statement = $this->connection->prepare('SELECT * FROM resources WHERE id = :id');
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        if (!$row) {
            return null;
        }

        return Resource::fromArray($row);
    }

    public function create(Resource $resource): void // Ajouter une ressource
    {
        $statement = $this->connection->prepare(
            'INSERT INTO resources (title, type, status, borrower) VALUES (:title, :type, :status, :borrower)'
        );
        
        $statement->execute([
            'title' => $resource->title,
            'type' => $resource->type,
            'status' => $resource->status,
            'borrower' => $resource->borrower,
        ]);
    }

    public function update(Resource $resource): void // Modifier une ressource
    {
        $statement = $this->connection->prepare(
            'UPDATE resources SET title = :title, type = :type, status = :status, borrower = :borrower WHERE id = :id'
        );
        
        $statement->execute([
            'id' => $resource->id,
            'title' => $resource->title,
            'type' => $resource->type,
            'status' => $resource->status,
            'borrower' => $resource->borrower,
        ]);
    }

    public function delete(int $id): void // Supprimer une ressource
    {
        $statement = $this->connection->prepare('DELETE FROM resources WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
