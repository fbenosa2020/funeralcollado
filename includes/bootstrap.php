<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/db.php';

$secureCookie = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params(array(
    'lifetime' => 0,
    'path' => '/',
    'secure' => $secureCookie,
    'httponly' => true,
    'samesite' => 'Lax',
));
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function db(): PDO
{
    return Database::connection();
}

function appUrl(string $path): string
{
    $applicationRoot = realpath(dirname(__DIR__));
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    $basePath = '';

    if ($applicationRoot !== false && $documentRoot !== false) {
        $applicationRoot = str_replace('\\', '/', $applicationRoot);
        $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');
        $documentRootPrefix = $documentRoot === '' ? '/' : $documentRoot . '/';

        if (stripos($applicationRoot, $documentRootPrefix) === 0) {
            $basePath = substr($applicationRoot, strlen($documentRoot));
        }
    }

    return rtrim($basePath, '/') . '/' . ltrim($path, '/');
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $submitted = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
    if ($submitted === '' || !hash_equals(csrfToken(), $submitted)) {
        http_response_code(419);
        exit('Your session expired. Go back, refresh the page, and try again.');
    }
}

function redirect(string $location): void
{
    if (isset($location[0]) && $location[0] === '/' && substr($location, 0, 2) !== '//') {
        $location = appUrl($location);
    }
    header('Location: ' . $location, true, 303);
    exit;
}

function isAdmin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        redirect('/admin/login.php');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    if (!isset($_SESSION['_flash'][$key])) {
        return null;
    }
    $value = $_SESSION['_flash'][$key];
    unset($_SESSION['_flash'][$key]);
    return $value;
}

function formatDate(?string $date): string
{
    if (!$date) {
        return '';
    }
    $timestamp = strtotime($date);
    return $timestamp ? date('F j, Y', $timestamp) : '';
}

function ageAtPassing(string $birth, string $death): int
{
    return (int) date_diff(new DateTimeImmutable($birth), new DateTimeImmutable($death))->y;
}

function obituaryPhoto(?string $url, ?int $obituaryId = null): string
{
    if (!$url) {
        $photos = array(
            '/images/orbituaries/2ba8d3e6-639a-4102-9b0d-12338695617d.jfif',
            '/images/orbituaries/8b1280eb-4ca3-4e6f-99d4-1e13b34f8e2c.jfif',
            '/images/orbituaries/54a93229-aaa1-4000-a00d-7d875b21496f.jfif',
            '/images/orbituaries/84733f1c-a48c-4451-a9e5-685145f4f622.jfif',
        );
        $index = $obituaryId ? (($obituaryId - 1) % count($photos)) : 0;
        return e(appUrl($photos[$index]));
    }
    if (isset($url[0]) && $url[0] === '/' && substr($url, 0, 2) !== '//') {
        $url = appUrl($url);
    }
    return e($url);
}
