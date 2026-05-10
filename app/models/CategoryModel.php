<?php

/**
 * CategoryModel
 * 
 * Handles all category database operations.
 * Demonstrates SET NULL: deleting a category sets 
 * notes.category_id to NULL instead of deleting notes.
 */
class CategoryModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all categories with note counts.
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query("
            SELECT c.*, COUNT(n.id) AS note_count
            FROM categories c
            LEFT JOIN notes n ON c.id = n.category_id
            GROUP BY c.id
            ORDER BY c.name
        ");
        return $stmt->fetchAll();
    }

    /**
     * Get a single category by ID.
     */
    public function getId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT c.*, COUNT(n.id) AS note_count
            FROM categories c
            LEFT JOIN notes n ON c.id = n.category_id
            WHERE c.id = :id
            GROUP BY c.id
        ");
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch();
        return $category ?: null;
    }

    /**
     * Insert a new category.
     */
    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO categories (name, description)
            VALUES (:name, :description)
        ");
        $stmt->execute([
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update a category by ID.
     */
    public function updateId(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE categories
            SET name = :name, description = :description
            WHERE id = :id
        ");
        $stmt->execute([
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'id'          => $id,
        ]);
    }

    /**
     * Delete a category by ID.
     * SET NULL demo: notes with this category become Uncategorized
     * (category_id becomes NULL instead of being deleted).
     */
    public function deleteId(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    /**
     * Get count of all categories.
     */
    public function count(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    }
}
