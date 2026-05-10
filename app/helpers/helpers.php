<?php

/**
 * Helper Functions
 */

/**
 * Start session once (for flash messages and CSRF).
 */
function initSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Set a flash message stored in session.
 */
function setFlash(string $type, string $message): void
{
    initSession();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear the flash message.
 */
function getFlash(): ?array
{
    initSession();
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Generate a CSRF token and store in session.
 */
function csrfToken(): string
{
    initSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token from POST request.
 */
function verifyCsrf(string $token): bool
{
    initSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize output for safe HTML display.
 */
function h(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a given URL.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Build app URL from BASE_URL and path/query.
 */
function url(string $path = '/'): string
{
    $base = BASE_URL === '/' ? '' : rtrim(BASE_URL, '/');
    $normalized = $path === '' ? '/' : $path;
    if (!str_starts_with($normalized, '/')) {
        $normalized = '/' . $normalized;
    }
    return $base . $normalized;
}

/**
 * Build asset URL from ASSETS_URL.
 */
function asset_url(string $path = ''): string
{
    $relative = ltrim($path, '/');
    if (str_starts_with($relative, 'assets/')) {
        $relative = substr($relative, 7);
    }
    return rtrim(ASSETS_URL, '/') . ($relative !== '' ? '/' . $relative : '');
}

/**
 * Request path relative to BASE_URL.
 */
function request_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (BASE_URL !== '/' && str_starts_with($path, BASE_URL)) {
        $path = substr($path, strlen(BASE_URL));
        $path = $path === '' ? '/' : $path;
    }
    return $path;
}

/**
 * JSON response helper for API routes.
 */
function jsonResponse(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Render a view file with optional data.
 */
function render(string $view, array $data = []): void
{
    extract($data);
    $viewPath = __DIR__ . '/../../views/' . $view . '.php';
    if (file_exists($viewPath)) {
        require $viewPath;
    } else {
        die("View not found: {$view}");
    }
}

/**
 * Get the full layout with header, sidebar, content, and footer.
 */
function layout(string $view, array $data = [], string $title = 'BoNotes'): void
{
    $contentView = $view;
    $viewData = $data;
    $pageTitle = $title;

    require __DIR__ . '/../../views/layouts/header.php';
    require __DIR__ . '/../../views/layouts/sidebar.php';
    echo '<main class="main-content">';
    $viewPath = __DIR__ . '/../../views/' . $contentView . '.php';
    if (file_exists($viewPath)) {
        extract($viewData);
        require $viewPath;
    }
    echo '</main>';
    require __DIR__ . '/../../views/layouts/footer.php';
}

/**
 * Format a timestamp for display.
 */
function formatDate(?string $date): string
{
    if (!$date) return '—';
    return date('M j, Y g:i A', strtotime($date));
}

/**
 * Return CSS class for a status badge.
 */
function statusClass(string $status): string
{
    return $status === 'active' ? 'badge-active' : 'badge-archived';
}

/**
 * Render note Markdown with a tiny underline extension: ++text++.
 */
function renderNoteMarkdown(?string $content): string
{
    $parsedown = new \Parsedown();
    $parsedown->setSafeMode(true);

    $html = $parsedown->text($content ?? '');

    $html = preg_replace_callback('/\+\+(.+?)\+\+/s', function (array $matches): string {
        return '<u>' . $matches[1] . '</u>';
    }, $html);

    $html = str_replace(
        ['<li>[ ] ', '<li>[x] ', '<li>[X] '],
        [
            '<li class="task-list-item"><input type="checkbox" disabled> ',
            '<li class="task-list-item"><input type="checkbox" checked disabled> ',
            '<li class="task-list-item"><input type="checkbox" checked disabled> ',
        ],
        $html
    );

    return $html;
}

/**
 * Build clean one-line preview text from note markdown content.
 */
function notePreviewText(?string $content, int $width = 120): string
{
    $text = $content ?? '';
    if ($text === '') {
        return '';
    }

    // Links/images: keep visible label/alt text.
    $text = preg_replace('/!\[([^\]]*)\]\([^)]+\)/', '$1', $text);
    $text = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $text);

    // Remove common markdown wrappers, including custom underline markers ++text++.
    $text = preg_replace('/(\*\*|\*|~~|\+\+|`)/', '', $text);

    // Remove list/heading/task markers and collapse whitespace.
    $text = preg_replace('/^\s{0,3}(#{1,6}\s+|>\s+|[-*+]\s+|\d+\.\s+|- \[[ xX]\]\s+)/m', '', $text);
    $text = preg_replace('/\s+/', ' ', trim($text));

    return mb_strimwidth($text, 0, $width, '...');
}
