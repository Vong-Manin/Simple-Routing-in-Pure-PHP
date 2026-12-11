<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// XAMPP default MySQL credentials
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'wayfare_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $serverPdo = new PDO(
            'mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET,
            DB_USER,
            DB_PASS,
            $options
        );
        $serverPdo->exec(
            'CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci'
        );

        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
            DB_USER,
            DB_PASS,
            $options
        );

        initDatabase($pdo);
        return $pdo;
    } catch (PDOException $e) {
        http_response_code(500);
        exit('Database connection failed. Please make sure MySQL is running in XAMPP. (' . htmlspecialchars($e->getMessage()) . ')');
    }
}

function initDatabase(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `posts` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `slug` VARCHAR(160) NOT NULL UNIQUE,
            `title` VARCHAR(200) NOT NULL,
            `category` VARCHAR(80) NOT NULL DEFAULT 'Lifestyle',
            `image` VARCHAR(255) NULL DEFAULT NULL,
            `published_date` VARCHAR(40) NOT NULL,
            `description` TEXT NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    // Ensure existing tables allow NULL image
    try {
        $pdo->exec("ALTER TABLE `posts` MODIFY COLUMN `image` VARCHAR(255) NULL DEFAULT NULL");
    } catch (PDOException $e) {
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `users` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(120) NOT NULL,
            `role` VARCHAR(40) NOT NULL DEFAULT 'User',
            `email` VARCHAR(160) NOT NULL UNIQUE,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS `messages` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `name` VARCHAR(120) NOT NULL,
            `email` VARCHAR(160) NOT NULL,
            `message` TEXT NOT NULL,
            `submitted_at` VARCHAR(40) NOT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    $postCount = (int) $pdo->query("SELECT COUNT(*) FROM `posts`")->fetchColumn();
    if ($postCount === 0) {
        seedDatabase($pdo);
    }
}

function seedDatabase(PDO $pdo): void
{
    $postsStmt = $pdo->prepare(
        "INSERT INTO `posts` (`slug`, `title`, `category`, `image`, `published_date`, `description`) VALUES (?, ?, ?, ?, ?, ?)"
    );
    $defaultPosts = [
        [
            'good-food',
            'Good Food',
            'Lifestyle',
            'good-food.jpg',
            'Dec 10, 2026',
            'Discover delicious seasonal dishes, mindful cooking rituals, and simple ways to bring warmth to every shared table.'
        ],
        [
            'travel-guide',
            'Travel Guide',
            'Travel',
            'travel-guide.jpg',
            'Dec 08, 2026',
            'Explore scenic coastal trails, hidden local cafes, and slow-travel itineraries designed for unforgettable journeys.'
        ],
        [
            'healthy-food',
            'Healthy Food',
            'Nutrition',
            'healthy-food.jpg',
            'Dec 05, 2026',
            'Learn how vibrant whole foods, colorful produce, and balanced daily meals support lasting energy and wellbeing.'
        ],
    ];
    foreach ($defaultPosts as $p) {
        $postsStmt->execute($p);
    }

    $usersStmt = $pdo->prepare(
        "INSERT INTO `users` (`name`, `role`, `email`) VALUES (?, ?, ?)"
    );
    $defaultUsers = [
        ['Manin', 'Admin', 'manin@example.com'],
        ['Daro', 'User', 'daro@example.com'],
        ['Neath', 'User', 'neath@example.com'],
    ];
    foreach ($defaultUsers as $u) {
        $usersStmt->execute($u);
    }

    $msgStmt = $pdo->prepare(
        "INSERT INTO `messages` (`name`, `email`, `message`, `submitted_at`) VALUES (?, ?, ?, ?)"
    );
    $msgStmt->execute([
        'Sokha',
        'sokha@example.com',
        'Loved reading the coastal travel guide—looking forward to more weekend stories!',
        '10:30 AM'
    ]);
}

function resetDatabase(PDO $pdo): void
{
    $pdo->exec("TRUNCATE TABLE `posts`;");
    $pdo->exec("TRUNCATE TABLE `users`;");
    $pdo->exec("TRUNCATE TABLE `messages`;");
    seedDatabase($pdo);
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
    return $slug !== '' ? $slug : 'story-' . time();
}

function getInitials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    if (empty($parts) || $parts[0] === '') {
        return '?';
    }
    $first = strtoupper(substr($parts[0], 0, 1));
    $second = isset($parts[1]) ? strtoupper(substr($parts[1], 0, 1)) : '';
    return $first . $second;
}

function getPostImageUrl(?string $image): ?string
{
    $image = trim((string) $image);
    if ($image === '') {
        return null;
    }
    if (preg_match('#^https?://#i', $image)) {
        return $image;
    }
    return '/simple-routing/assets/images/' . ltrim($image, '/');
}

function encodeSearchSegment(string $query): string
{
    $clean = trim(str_replace('/', ' ', $query));
    $clean = preg_replace('/\s+/', '-', $clean);
    return rawurlencode($clean);
}

function decodeSearchSegment(string $segment): string
{
    return trim(str_replace('-', ' ', urldecode($segment)));
}
