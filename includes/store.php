<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/posts-data.php';

if (!isset($_SESSION['posts'])) {
    $_SESSION['posts'] = $defaultPosts;
}

if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [
        1 => ['id' => 1, 'name' => 'Manin', 'role' => 'Admin', 'email' => 'manin@example.com'],
        2 => ['id' => 2, 'name' => 'Daro', 'role' => 'User', 'email' => 'daro@example.com'],
        3 => ['id' => 3, 'name' => 'Neath', 'role' => 'User', 'email' => 'neath@example.com'],
    ];
}

if (!isset($_SESSION['messages'])) {
    $_SESSION['messages'] = [
        [
            'name' => 'Sokha',
            'email' => 'sokha@example.com',
            'message' => 'Clean URL routing works smoothly without .php extensions!',
            'time' => '10:30 AM'
        ]
    ];
}

function setFlash(string $type, string $text): void
{
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function createSlug(string $title): string
{
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');
    return $slug !== '' ? $slug : 'post-' . time();
}
