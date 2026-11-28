<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

/** Escape output (XSS protection). */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_ok(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

function is_admin(): bool
{
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

function flash(?string $type = null, ?string $msg = null): ?array
{
    if ($type !== null) {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function profile_all(): array
{
    $out = [];
    foreach (db()->query('SELECT k, v FROM profile') as $row) {
        $out[$row['k']] = $row['v'];
    }
    return $out;
}

function valid_url(string $u): bool
{
    return $u === '' || (filter_var($u, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $u));
}

/** Server-side validation for a project; returns [errors, cleanData]. */
function validate_project(array $in): array
{
    $d = [
        'title' => trim((string)($in['title'] ?? '')),
        'description' => trim((string)($in['description'] ?? '')),
        'category' => trim((string)($in['category'] ?? '')),
        'tech_stack' => trim((string)($in['tech_stack'] ?? '')),
        'image_url' => trim((string)($in['image_url'] ?? '')),
        'project_url' => trim((string)($in['project_url'] ?? '')),
    ];
    $err = [];
    if ($d['title'] === '' || mb_strlen($d['title']) > 100) $err[] = 'Title is required (max 100 characters).';
    if (mb_strlen($d['description']) < 10) $err[] = 'Description must be at least 10 characters.';
    if ($d['category'] === '' || mb_strlen($d['category']) > 40) $err[] = 'Category is required (max 40 characters).';
    if ($d['tech_stack'] === '' || mb_strlen($d['tech_stack']) > 150) $err[] = 'Tech stack is required (max 150 characters).';
    if (!valid_url($d['image_url']) || mb_strlen($d['image_url']) > 255) $err[] = 'Image URL must be a valid http(s) URL.';
    if (!valid_url($d['project_url']) || mb_strlen($d['project_url']) > 255) $err[] = 'Project URL must be a valid http(s) URL.';
    return [$err, $d];
}
