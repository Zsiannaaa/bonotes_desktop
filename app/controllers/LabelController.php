<?php

/**
 * LabelController
 * 
 * Create and delete labels.
 * Demonstrates RESTRICT: cannot delete a label if any 
 * notes are still using it. The database blocks the deletion.
 */
class LabelController
{
    private LabelModel $labelModel;

    public function __construct(LabelModel $labelModel)
    {
        $this->labelModel = $labelModel;
    }

    /**
     * List all labels.
     */
    public function index(): void
    {
        $labels = $this->labelModel->getAll();
        layout('labels/index', [
            'labels'    => $labels,
            'csrfToken' => csrfToken(),
        ], 'Labels');
    }

    /**
     * Show create label form.
     */
    public function create(): void
    {
        layout('labels/create', [
            'csrfToken' => csrfToken(),
        ], 'Create Label');
    }

    /**
     * Store a new label.
     */
    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url('/labels/create'));
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            setFlash('error', 'Label name is required.');
            redirect(url('/labels/create'));
            return;
        }

        $this->labelModel->insert([
            'name'  => $name,
            'color' => $_POST['color'] ?? '#6c63ff',
        ]);

        setFlash('success', 'Label created successfully.');
        redirect(url('/labels'));
    }

    /**
     * Delete a label.
     * RESTRICT demo: if the label is linked to any notes,
     * the database will throw a foreign key error and block deletion.
     */
    public function delete(int $id): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url('/labels'));
            return;
        }

        $label = $this->labelModel->getId($id);
        if (!$label) {
            setFlash('error', 'Label not found.');
            redirect(url('/labels'));
            return;
        }

        try {
            $this->labelModel->deleteId($id);
            setFlash('success', "Label \"{$label['name']}\" deleted successfully.");
        } catch (PDOException $e) {
            // Foreign key constraint error — RESTRICT prevented deletion
            if ($e->getCode() == 23000) {
                setFlash('error', "Cannot delete \"{$label['name']}\": it is still attached to notes. This is the RESTRICT rule in action — the database blocked the deletion to protect data integrity.");
            } else {
                setFlash('error', 'An error occurred while deleting the label.');
            }
        }

        redirect(url('/labels'));
    }
}
