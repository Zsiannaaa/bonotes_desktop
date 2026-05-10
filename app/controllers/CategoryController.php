<?php

/**
 * CategoryController
 * 
 * Full CRUD for categories.
 * Demonstrates SET NULL: deleting a category sets 
 * notes.category_id to NULL instead of deleting notes.
 */
class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct(CategoryModel $categoryModel)
    {
        $this->categoryModel = $categoryModel;
    }

    /**
     * List all categories.
     */
    public function index(): void
    {
        $categories = $this->categoryModel->getAll();
        layout('categories/index', [
            'categories' => $categories,
        ], 'Categories');
    }

    /**
     * Show create category form.
     */
    public function create(): void
    {
        layout('categories/create', [
            'csrfToken' => csrfToken(),
        ], 'Create Category');
    }

    /**
     * Store a new category.
     */
    public function store(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url('/categories/create'));
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            setFlash('error', 'Category name is required.');
            redirect(url('/categories/create'));
            return;
        }

        $this->categoryModel->insert([
            'name'        => $name,
            'description' => trim($_POST['description'] ?? ''),
        ]);

        setFlash('success', 'Category created successfully.');
        redirect(url('/categories'));
    }

    /**
     * Show edit category form.
     */
    public function edit(int $id): void
    {
        $category = $this->categoryModel->getId($id);
        if (!$category) {
            setFlash('error', 'Category not found.');
            redirect(url('/categories'));
            return;
        }

        layout('categories/edit', [
            'category'  => $category,
            'csrfToken' => csrfToken(),
        ], 'Edit Category');
    }

    /**
     * Update a category.
     */
    public function update(int $id): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url("/categories/{$id}/edit"));
            return;
        }

        $name = trim($_POST['name'] ?? '');
        if ($name === '') {
            setFlash('error', 'Category name is required.');
            redirect(url("/categories/{$id}/edit"));
            return;
        }

        $this->categoryModel->updateId($id, [
            'name'        => $name,
            'description' => trim($_POST['description'] ?? ''),
        ]);

        setFlash('success', 'Category updated successfully.');
        redirect(url('/categories'));
    }

    /**
     * Delete a category.
     * SET NULL demo: notes with this category will have 
     * category_id set to NULL (become "Uncategorized").
     */
    public function delete(int $id): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!verifyCsrf($token)) {
            setFlash('error', 'Invalid security token.');
            redirect(url('/categories'));
            return;
        }

        $category = $this->categoryModel->getId($id);
        if (!$category) {
            setFlash('error', 'Category not found.');
            redirect(url('/categories'));
            return;
        }

        $this->categoryModel->deleteId($id);

        setFlash('success', "Category \"{$category['name']}\" deleted. Notes in this category are now \"Uncategorized\" (SET NULL demo).");
        redirect(url('/categories'));
    }
}
