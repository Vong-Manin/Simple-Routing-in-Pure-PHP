<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
$cssVersion = file_exists(__DIR__ . '/../assets/style.css')
    ? filemtime(__DIR__ . '/../assets/style.css')
    : time();
$flash = function_exists('getFlash') ? getFlash() : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wayfare &mdash; Food, Travel &amp; Everyday Living</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,600;0,6..72,700;1,6..72,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/simple-routing/assets/style.css?v=<?= $cssVersion ?>">
    <script>
        (function() {
            try {
                if (localStorage.getItem('wayfare-theme') === 'dark') {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>

<header class="topbar">
    <div class="topbar-inner">
        <a href="/simple-routing/" class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>
                </svg>
            </span>
            Wayfare
        </a>

        <div class="nav-right">
            <nav class="nav-links" aria-label="Main Navigation">
                <a href="/simple-routing/" class="<?= $currentPath === '/simple-routing/' || $currentPath === '/simple-routing' ? 'active' : '' ?>">Home</a>
                <a href="/simple-routing/posts" class="<?= strpos($currentPath, '/posts') !== false ? 'active' : '' ?>">Journal</a>
                <a href="/simple-routing/views/users" class="<?= strpos($currentPath, '/users') !== false ? 'active' : '' ?>">Community</a>
                <a href="/simple-routing/contact-form" class="<?= strpos($currentPath, '/contact-form') !== false ? 'active' : '' ?>">Contact</a>
            </nav>

            <button type="button" class="theme-toggle" id="themeToggle" aria-label="Toggle dark mode" title="Toggle light or dark theme">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                </svg>
            </button>
        </div>
    </div>
</header>

<main class="container">
    <?php if ($flash): ?>
        <div class="notice <?= $flash['type'] === 'error' ? 'notice-error' : 'notice-success' ?>" role="status">
            <span><?= htmlspecialchars($flash['text']) ?></span>
        </div>
    <?php endif; ?>
