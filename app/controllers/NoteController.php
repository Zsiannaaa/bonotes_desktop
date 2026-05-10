<?php

/**
 * NoteController
 * 
 * Full CRUD for notes.
 * Demonstrates CASCADE via foreign keys when deleting notes.
 */
class NoteController
{
    private NoteModel $noteModel;
    private CategoryModel $categoryModel;
    private LabelModel $labelModel;
    private ActivityLogModel $activityLogModel;

    public function __construct(
        NoteModel $noteModel,
        CategoryModel $categoryModel,
        LabelModel $labelModel,
        ActivityLogModel $activityLogModel
    ) {
        $this->noteModel = $noteModel;
        $this->categoryModel = $categoryModel;
        $this->labelModel = $labelModel;
        $this->activityLogModel = $activityLogModel;
    }

    /**
     * List all notes with search and category filter.
     */
    public function index(): void
    {
        $search     = $_GET['search'] ?? '';
        $categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;
        $sort       = $_GET['sort'] ?? 'updated';
        $status     = in_array($_GET['status'] ?? '', ['active', 'archived'], true) ? $_GET['status'] : null;

        $notes      = $this->noteModel->getAll($search, $categoryId, $sort, $status);
        $categories = $this->categoryModel->getAll();

        // Attach labels to each note
        foreach ($notes as &$note) {
            $note['labels'] = $this->noteModel->getLabels($note['id']);
        }
        unset($note);

        layout('notes/index', [
            'notes'          => $notes,
            'categories'     => $categories,
            'search'         => $search,
            'selectedCategory' => $categoryId,
            'sort'           => $sort,
            'status'         => $status,
        ], 'Notes');
    }

    /**
     * List all favorited (pinned) notes.
     */
    public function favorites(): void
    {
        $search = $_GET['search'] ?? '';
        $sort   = $_GET['sort'] ?? 'updated';

        $notes = $this->noteModel->getFavorites($search, $sort);

        foreach ($notes as &$note) {
            $note['labels'] = $this->noteModel->getLabels($note['id']);
        }
        unset($note);

        layout('notes/favorites', [
            'notes'  => $notes,
            'search' => $search,
            'sort'   => $sort,
        ], 'Favorites');
    }

    /**
     * Show create note form.
     */
    public function create(): void
    {
        $categories = $this->categoryModel->getAll();
        $labels     = $this->labelModel->getAll();

        layout('notes/create', [
            'categories' => $categories,
            'labels'     => $labels,
            'csrfToken'  => csrfToken(),
        ], 'Create Note');
    }

    /**
     * Store a new note.
     */
    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url('/notes/create'));
            return;
        }

        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');
        $status  = $_POST['status'] ?? 'active';

        if ($title === '') {
            setFlash('error', 'Title is required.');
            redirect(url('/notes/create'));
            return;
        }

        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'title'       => $title,
            'content'     => $content,
            'status'      => $status,
        ];

        $noteId = $this->noteModel->insert($data);

        // Attach labels
        if (!empty($_POST['label_ids']) && is_array($_POST['label_ids'])) {
            $this->noteModel->syncLabels($noteId, $_POST['label_ids']);
        }

        // Log activity
        $this->activityLogModel->insert([
            'note_id'     => $noteId,
            'action'      => 'created',
            'description' => "Created note: {$title}",
        ]);

        setFlash('success', 'Note created successfully.');
        redirect(url('/notes'));
    }

    /**
     * Show a single note.
     */
    public function show(int $id): void
    {
        $note = $this->noteModel->getId($id);
        if (!$note) {
            setFlash('error', 'Note not found.');
            redirect(url('/notes'));
            return;
        }

        $labels       = $this->noteModel->getLabels($id);
        $activityLogs = $this->activityLogModel->getByNoteId($id);

        layout('notes/show', [
            'note'         => $note,
            'labels'       => $labels,
            'activityLogs' => $activityLogs,
        ], $note['title']);
    }

    /**
     * Show edit note form.
     */
    public function edit(int $id): void
    {
        $note = $this->noteModel->getId($id);
        if (!$note) {
            setFlash('error', 'Note not found.');
            redirect(url('/notes'));
            return;
        }

        $categories    = $this->categoryModel->getAll();
        $labels        = $this->labelModel->getAll();
        $noteLabelIds  = array_column($this->noteModel->getLabels($id), 'id');

        layout('notes/edit', [
            'note'         => $note,
            'categories'   => $categories,
            'labels'       => $labels,
            'noteLabelIds' => $noteLabelIds,
            'csrfToken'    => csrfToken(),
        ], 'Edit Note');
    }

    /**
     * Update a note.
     */
    public function update(int $id): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url("/notes/{$id}/edit"));
            return;
        }

        $title   = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($title === '') {
            setFlash('error', 'Title is required.');
            redirect(url("/notes/{$id}/edit"));
            return;
        }

        $data = [
            'category_id' => $_POST['category_id'] ?? null,
            'title'       => $title,
            'content'     => $content,
            'status'      => $_POST['status'] ?? 'active',
        ];

        $this->noteModel->updateId($id, $data);

        // Sync labels
        if (isset($_POST['label_ids']) && is_array($_POST['label_ids'])) {
            $this->noteModel->syncLabels($id, $_POST['label_ids']);
        } else {
            $this->noteModel->syncLabels($id, []);
        }

        // Log activity
        $this->activityLogModel->insert([
            'note_id'     => $id,
            'action'      => 'updated',
            'description' => "Updated note: {$title}",
        ]);

        setFlash('success', 'Note updated successfully.');
        redirect(url('/notes'));
    }

    /**
     * Delete a note.
     * CASCADE demo: note_label_links and activity_logs for this note 
     * are auto-deleted by the database foreign key rules.
     */
    public function delete(int $id): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url('/notes'));
            return;
        }

        $note = $this->noteModel->getId($id);
        if (!$note) {
            setFlash('error', 'Note not found.');
            redirect(url('/notes'));
            return;
        }

        $this->noteModel->deleteId($id);

        setFlash('success', "Note \"{$note['title']}\" deleted. Related label links and activity logs were also removed via CASCADE.");
        redirect(url('/notes'));
    }

    /**
     * Handle image upload from the editor toolbar.
     * Saves file to public/uploads/notes/ and returns JSON { url }.
     */
    public function uploadImage(): void
    {
        header('Content-Type: application/json');

        if (empty($_FILES['image'])) {
            echo json_encode(['error' => 'No file received.']);
            return;
        }

        $file    = $_FILES['image'];
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $mime    = mime_content_type($file['tmp_name']);

        if (!in_array($mime, $allowed)) {
            echo json_encode(['error' => 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed.']);
            return;
        }

        if ($file['size'] > 5 * 1024 * 1024) {
            echo json_encode(['error' => 'File too large (max 5 MB).']);
            return;
        }

        $uploadDir = __DIR__ . '/../../public/uploads/notes/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext      = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            default      => 'jpg',
        };
        $filename = uniqid('img_', true) . '.' . $ext;
        $dest     = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            echo json_encode(['error' => 'Failed to save file.']);
            return;
        }

        echo json_encode(['url' => url('/uploads/notes/' . $filename)]);
    }

    /**
     * Toggle pin status of a note.
     */
    public function togglePin(int $id): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            redirect(url('/notes'));
            return;
        }

        $pinned = $this->noteModel->togglePin($id);
        redirect(url('/notes'));
    }
}
