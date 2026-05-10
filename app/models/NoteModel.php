<?php

/**
 * NoteModel
 * 
 * Handles all note database operations.
 * Demonstrates CASCADE: deleting a note auto-deletes 
 * its label links and activity logs via foreign keys.
 */
class NoteModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Get all notes, optionally filtered by search, category, and sorted.
     */
    public function getAll(string $search = '', ?int $categoryId = null, string $sort = 'updated', ?string $status = null): array
    {
        $sql = "
            SELECT n.*, c.name AS category_name
            FROM notes n
            LEFT JOIN categories c ON n.category_id = c.id
            WHERE 1=1
        ";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (n.title LIKE :search OR n.content LIKE :search2)";
            $params['search'] = "%{$search}%";
            $params['search2'] = "%{$search}%";
        }

        if ($categoryId !== null) {
            $sql .= " AND n.category_id = :category_id";
            $params['category_id'] = $categoryId;
        }

        if (in_array($status, ['active', 'archived'], true)) {
            $sql .= " AND n.status = :status";
            $params['status'] = $status;
        }

        switch ($sort) {
            case 'oldest':      $sql .= " ORDER BY n.is_pinned DESC, n.created_at ASC"; break;
            case 'title':       $sql .= " ORDER BY n.is_pinned DESC, n.title ASC"; break;
            case 'updated':     default: $sql .= " ORDER BY n.is_pinned DESC, n.updated_at DESC"; break;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get a single note by ID.
     */
    public function getId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT n.*, c.name AS category_name
            FROM notes n
            LEFT JOIN categories c ON n.category_id = c.id
            WHERE n.id = :id
        ");
        $stmt->execute(['id' => $id]);
        $note = $stmt->fetch();
        return $note ?: null;
    }

    /**
     * Get labels attached to a note.
     */
    public function getLabels(int $noteId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT l.*
            FROM labels l
            INNER JOIN note_label_links nll ON l.id = nll.label_id
            WHERE nll.note_id = :note_id
            ORDER BY l.name
        ");
        $stmt->execute(['note_id' => $noteId]);
        return $stmt->fetchAll();
    }

    /**
     * Insert a new note.
     */
    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO notes (category_id, title, content, status)
            VALUES (:category_id, :title, :content, :status)
        ");
        $stmt->execute([
            'category_id' => $data['category_id'] ?: null,
            'title'       => $data['title'],
            'content'     => $data['content'] ?? '',
            'status'      => $data['status'] ?? 'active',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /**
     * Update an existing note by ID.
     */
    public function updateId(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare("
            UPDATE notes
            SET category_id = :category_id,
                title       = :title,
                content     = :content,
                status      = :status
            WHERE id = :id
        ");
        $stmt->execute([
            'category_id' => $data['category_id'] ?: null,
            'title'       => $data['title'],
            'content'     => $data['content'] ?? '',
            'status'      => $data['status'] ?? 'active',
            'id'          => $id,
        ]);
    }

    /**
     * Delete a note by ID.
     * CASCADE: related note_label_links and activity_logs are auto-deleted.
     */
    public function deleteId(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM notes WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    /**
     * Attach labels to a note.
     */
    public function attachLabels(int $noteId, array $labelIds): void
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO note_label_links (note_id, label_id)
            VALUES (:note_id, :label_id)
        ");
        foreach ($labelIds as $labelId) {
            $stmt->execute(['note_id' => $noteId, 'label_id' => (int) $labelId]);
        }
    }

    /**
     * Detach all labels from a note, then re-attach selected ones.
     */
    public function syncLabels(int $noteId, array $labelIds): void
    {
        $this->pdo->prepare("DELETE FROM note_label_links WHERE note_id = :note_id")
            ->execute(['note_id' => $noteId]);

        if (!empty($labelIds)) {
            $this->attachLabels($noteId, $labelIds);
        }
    }

    /**
     * Get count of all notes.
     */
    public function count(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM notes")->fetchColumn();
    }

    /**
     * Get count of pinned notes.
     */
    public function countPinned(): int
    {
        return (int) $this->pdo->query("SELECT COUNT(*) FROM notes WHERE is_pinned = 1")->fetchColumn();
    }

    /**
     * Get all favorited (pinned) notes with category name.
     */
    public function getFavorites(string $search = '', string $sort = 'updated'): array
    {
        $sql = "
            SELECT n.*, c.name AS category_name
            FROM notes n
            LEFT JOIN categories c ON n.category_id = c.id
            WHERE n.is_pinned = 1
        ";
        $params = [];

        if ($search !== '') {
            $sql .= " AND (n.title LIKE :search OR n.content LIKE :search2)";
            $params['search'] = "%{$search}%";
            $params['search2'] = "%{$search}%";
        }

        switch ($sort) {
            case 'oldest': $sql .= " ORDER BY n.created_at ASC"; break;
            case 'title':  $sql .= " ORDER BY n.title ASC"; break;
            default:       $sql .= " ORDER BY n.updated_at DESC"; break;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get recently updated notes (last 5).
     */
    public function getRecent(int $limit = 5): array
    {
        $stmt = $this->pdo->prepare("
            SELECT n.*, c.name AS category_name
            FROM notes n
            LEFT JOIN categories c ON n.category_id = c.id
            ORDER BY n.is_pinned DESC, n.updated_at DESC
            LIMIT :limit
        ");
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Toggle pin status of a note.
     */
    public function togglePin(int $id): bool
    {
        $stmt = $this->pdo->prepare("
            UPDATE notes SET is_pinned = NOT is_pinned WHERE id = :id
        ");
        $stmt->execute(['id' => $id]);

        $stmt = $this->pdo->prepare("SELECT is_pinned FROM notes WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetchColumn();
    }
}
