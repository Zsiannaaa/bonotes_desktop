<?php

/**
 * ActivityLogModel
 * 
 * Tracks actions on notes.
 * CASCADE demo: deleting a note auto-deletes its activity logs.
 */
class ActivityLogModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all activity logs, most recent first.
     */
    public function getAll(int $limit = 50): array
    {
        $stmt = $this->pdo->prepare("
            SELECT al.*, n.title AS note_title
            FROM activity_logs al
            LEFT JOIN notes n ON al.note_id = n.id
            ORDER BY al.created_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Insert a new activity log entry.
     */
    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO activity_logs (note_id, action, description)
            VALUES (:note_id, :action, :description)
        ");
        $stmt->execute([
            'note_id'     => $data['note_id'] ?? null,
            'action'      => $data['action'],
            'description' => $data['description'] ?? '',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Delete an activity log entry.
     */
    public function deleteId(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM activity_logs WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    /**
     * Get recent activity logs (last 10).
     */
    public function getRecent(int $limit = 10): array
    {
        return $this->getAll($limit);
    }

    /**
     * Get activity logs for a specific note.
     */
    public function getByNoteId(int $noteId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM activity_logs
            WHERE note_id = :note_id
            ORDER BY created_at DESC
            LIMIT 20
        ");
        $stmt->execute(['note_id' => $noteId]);
        return $stmt->fetchAll();
    }
}
