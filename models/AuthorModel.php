<?php

class AuthorModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM authors ORDER BY name');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare('SELECT * FROM authors WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO authors (name, bio, photo_url) VALUES (:name, :bio, :photo_url)'
        );
        $stmt->execute([
            'name'      => $data['name'],
            'bio'       => $data['bio']       ?? null,
            'photo_url' => $data['photo_url'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE authors SET name = :name, bio = :bio, photo_url = :photo_url WHERE id = :id'
        );
        return $stmt->execute([
            'id'        => $id,
            'name'      => $data['name'],
            'bio'       => $data['bio']       ?? null,
            'photo_url' => $data['photo_url'] ?? null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM authors WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
