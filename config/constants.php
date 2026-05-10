<?php

/**
 * Application Constants
 */

if (!function_exists('env')) {
    require_once __DIR__ . '/env.php';
}

/**
 * Detect base URL from current script path (fallback when .env is missing).
 * Example:
 * - /bonotes-desktop/public/index.php -> /bonotes-desktop/public
 * - /index.php -> /
 */
function detectBaseUrl(): string
{
    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    if ($scriptName === '') {
        return '/';
    }

    $dir = str_replace('\\', '/', dirname($scriptName));
    if ($dir === '/' || $dir === '.') {
        return '/';
    }

    return '/' . trim($dir, '/');
}

$envBaseUrl = env('APP_BASE_URL', null);
$baseUrl = $envBaseUrl !== null ? trim((string) $envBaseUrl) : detectBaseUrl();
$baseUrl = '/' . trim($baseUrl, '/');
if ($baseUrl === '//') {
    $baseUrl = '/';
}

define('APP_ENV', (string) env('APP_ENV', 'development'));
define('APP_NAME', 'BoNotes');
define('APP_TITLE', 'BoNotes: A Web-Based Notes Management System');
define('BASE_URL', $baseUrl);
define('ASSETS_URL', BASE_URL === '/' ? '/assets' : BASE_URL . '/assets');
