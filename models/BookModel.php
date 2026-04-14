<?php

class BookModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(array $filters = []): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['author_id'])) {
            $where[]             = 'b.author_id = :author_id';
            $params['author_id'] = (int) $filters['author_id'];
        }
        if (!empty($filters['publisher_id'])) {
            $where[]                = 'b.publisher_id = :publisher_id';
            $params['publisher_id'] = (int) $filters['publisher_id'];
        }
        if (!empty($filters['category_id'])) {
            $where[]               = 'b.category_id = :category_id';
            $params['category_id'] = (int) $filters['category_id'];
        }

        $sql = 'SELECT b.*, a.name AS author_name, p.name AS publisher_name, c.name AS category_name
                FROM books b
                JOIN authors a    ON b.author_id    = a.id
                JOIN publishers p ON b.publisher_id = p.id
                JOIN categories c ON b.category_id  = c.id';

        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' ORDER BY b.title';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            'SELECT b.*, a.name AS author_name, p.name AS publisher_name, c.name AS category_name
             FROM books b
             JOIN authors a    ON b.author_id    = a.id
             JOIN publishers p ON b.publisher_id = p.id
             JOIN categories c ON b.category_id  = c.id
             WHERE b.id = :id'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO books (title, author_id, publisher_id, category_id, publish_year, isbn, price, cover_url, summary)
             VALUES (:title, :author_id, :publisher_id, :category_id, :publish_year, :isbn, :price, :cover_url, :summary)'
        );
        $stmt->execute([
            'title'        => $data['title'],
            'author_id'    => (int) $data['author_id'],
            'publisher_id' => (int) $data['publisher_id'],
            'category_id'  => (int) $data['category_id'],
            'publish_year' => (int) $data['publish_year'],
            'isbn'         => $data['isbn'],
            'price'        => (float) $data['price'],
            'cover_url'    => $data['cover_url'] ?? null,
            'summary'      => $data['summary'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE books
             SET title = :title, author_id = :author_id, publisher_id = :publisher_id,
                 category_id = :category_id, publish_year = :publish_year, isbn = :isbn,
                 price = :price, cover_url = :cover_url, summary = :summary
             WHERE id = :id'
        );
        return $stmt->execute([
            'id'           => $id,
            'title'        => $data['title'],
            'author_id'    => (int) $data['author_id'],
            'publisher_id' => (int) $data['publisher_id'],
            'category_id'  => (int) $data['category_id'],
            'publish_year' => (int) $data['publish_year'],
            'isbn'         => $data['isbn'],
            'price'        => (float) $data['price'],
            'cover_url'    => $data['cover_url'] ?? null,
            'summary'      => $data['summary'] ?? null,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM books WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
