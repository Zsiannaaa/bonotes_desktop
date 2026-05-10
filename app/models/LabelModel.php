<?php

/**
 * LabelModel
 * 
 * Handles all label operations.
 * Demonstrates RESTRICT: cannot delete a label if any 
 * note_label_links still reference it.
 */
class LabelModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all labels with usage counts.
     */
    public function getAll(): array
    {
        $stmt = $this->pdo->query("
            SELECT l.*, COUNT(nll.note_id) AS note_count
            FROM labels l
            LEFT JOIN note_label_links nll ON l.id = nll.label_id
            GROUP BY l.id
            ORDER BY l.name
        ");
        return $stmt->fetchAll();
    }

    /**
     * Get a single label by ID.
     */
    public function getId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM labels WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $label = $stmt->fetch();
        return $label ?: null;
    }

    /**
     * Insert a new label.
     */
    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO labels (name, color)
            VALUES (:name, :color)
        ");
        $stmt->execute([
            'name'  => $data['name'],
            'color' => $data['color'] ?? '#6c63ff',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update a label by ID.
     */
    public function updateId(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE labels
            SET name = :name, color = :color
            WHERE id = :id
        ");
        $stmt->execute([
            'name'  => $data['name'],
            'color' => $data['color'] ?? '#6c63ff',
            'id'    => $id,
        ]);
    }

    /**
     * Delete a label by ID.
     * RESTRICT demo: if any note uses this label, the database 
     * will throw a foreign key constraint error and block deletion.
     */
    public function deleteId(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM labels WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    /**
     * Check if a label is linked to any notes.
     */
    public function isLinked(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM note_label_links WHERE label_id = :id
        ");
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Get count of all labels.
     */
    public function count(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM labels")->fetchColumn();
    }
}
