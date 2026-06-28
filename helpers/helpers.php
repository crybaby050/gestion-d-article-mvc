<?php
function loadView(string $path, array $data = []): void {
    extract($data);
    require_once ROOT . $path;
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function isPost(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function post(string $key, string $default = ''): string {
    return trim($_POST[$key] ?? $default);
}

function get(string $key, mixed $default = null): mixed {
    return $_GET[$key] ?? $default;
}