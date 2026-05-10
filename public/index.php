<?php

/**
 * BoNotes — Public Entry Point
 * 
 * All requests are routed through here via .htaccess.
 * Uses Flight PHP for routing.
 */

// Autoload Composer dependencies (Flight PHP)
require __DIR__ . '/../vendor/autoload.php';

// Load configuration
require __DIR__ . '/../config/env.php';
loadEnv(__DIR__ . '/../.env');
require __DIR__ . '/../config/constants.php';
require __DIR__ . '/../config/database.php';

// Load helpers
require __DIR__ . '/../app/helpers/helpers.php';

// Start session for flash messages and CSRF
initSession();

// Load models
require __DIR__ . '/../app/models/NoteModel.php';
require __DIR__ . '/../app/models/CategoryModel.php';
require __DIR__ . '/../app/models/LabelModel.php';
require __DIR__ . '/../app/models/ActivityLogModel.php';

// Load controllers
require __DIR__ . '/../app/controllers/WelcomeController.php';
require __DIR__ . '/../app/controllers/DashboardController.php';
require __DIR__ . '/../app/controllers/NoteController.php';
require __DIR__ . '/../app/controllers/CategoryController.php';
require __DIR__ . '/../app/controllers/LabelController.php';
require __DIR__ . '/../app/controllers/DemoController.php';

// Initialize models
$noteModel        = new NoteModel($pdo);
$categoryModel    = new CategoryModel($pdo);
$labelModel       = new LabelModel($pdo);
$activityLogModel = new ActivityLogModel($pdo);

// Initialize controllers
$welcomeController    = new WelcomeController();
$dashboardController  = new DashboardController($noteModel, $categoryModel, $labelModel, $activityLogModel);
$noteController       = new NoteController($noteModel, $categoryModel, $labelModel, $activityLogModel);
$categoryController   = new CategoryController($categoryModel);
$labelController      = new LabelController($labelModel);
$demoController       = new DemoController();

// ============================================================
// Flight PHP Routes
// ============================================================

// Welcome / Landing page
Flight::route('GET /', [$welcomeController, 'index']);

// Dashboard
Flight::route('GET /dashboard', [$dashboardController, 'index']);

// --- Notes ---
Flight::route('GET /notes', [$noteController, 'index']);
Flight::route('GET /notes/favorites', [$noteController, 'favorites']);
Flight::route('GET /notes/create', [$noteController, 'create']);
Flight::route('POST /notes/store', [$noteController, 'store']);
Flight::route('GET /notes/@id', [$noteController, 'show']);
Flight::route('GET /notes/@id/edit', [$noteController, 'edit']);
Flight::route('POST /notes/@id/update', [$noteController, 'update']);
Flight::route('POST /notes/@id/delete', [$noteController, 'delete']);
Flight::route('POST /notes/@id/toggle-pin', [$noteController, 'togglePin']);
Flight::route('POST /notes/upload-image', [$noteController, 'uploadImage']);

// --- Categories ---
Flight::route('GET /categories', [$categoryController, 'index']);
Flight::route('GET /categories/create', [$categoryController, 'create']);
Flight::route('POST /categories/store', [$categoryController, 'store']);
Flight::route('GET /categories/@id/edit', [$categoryController, 'edit']);
Flight::route('POST /categories/@id/update', [$categoryController, 'update']);
Flight::route('POST /categories/@id/delete', [$categoryController, 'delete']);

// --- Labels ---
Flight::route('GET /labels', [$labelController, 'index']);
Flight::route('GET /labels/create', [$labelController, 'create']);
Flight::route('POST /labels/store', [$labelController, 'store']);
Flight::route('POST /labels/@id/delete', [$labelController, 'delete']);

// --- Relationship Demo ---
Flight::route('GET /relationship-demo', [$demoController, 'index']);

// --- API (starter surface for desktop integration) ---
Flight::route('GET /api/health', function (): void {
    jsonResponse([
        'status' => 'ok',
        'app' => APP_NAME,
        'env' => APP_ENV,
    ]);
});

Flight::route('GET /api/notes', function () use ($noteModel): void {
    $search = $_GET['search'] ?? '';
    $categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : null;
    $sort = $_GET['sort'] ?? 'updated';
    $status = in_array($_GET['status'] ?? '', ['active', 'archived'], true) ? $_GET['status'] : null;

    $notes = $noteModel->getAll($search, $categoryId, $sort, $status);
    jsonResponse(['data' => $notes]);
});

Flight::route('GET /api/notes/@id', function (int $id) use ($noteModel): void {
    $note = $noteModel->getId($id);
    if (!$note) {
        jsonResponse(['error' => 'Note not found'], 404);
    }
    $note['labels'] = $noteModel->getLabels($id);
    jsonResponse(['data' => $note]);
});

// Start Flight
Flight::start();
