<?php

require_once __DIR__ . '/includes/db.php';

$pdo = getDB();

// 1. Parse and normalize the requested URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = '/simple-routing';

if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

$uri = rtrim($uri, '/');
if ($uri === '') {
    $uri = '/';
}

$method = $_SERVER['REQUEST_METHOD'];

// 2. Clean Search Redirects (POST -> Clean GET URL without ?query= strings)
if ($method === 'POST' && $uri === '/posts/search') {
    $category = strtolower(trim($_POST['category'] ?? 'all'));
    $search = trim($_POST['search'] ?? '');

    $target = '/simple-routing/posts';
    if ($category !== '' && $category !== 'all') {
        $target .= '/category/' . rawurlencode($category);
    }
    if ($search !== '') {
        $target .= '/search/' . encodeSearchSegment($search);
    }

    header('Location: ' . $target);
    exit;
}

if ($method === 'POST' && $uri === '/views/users/search') {
    $filter = strtolower(trim($_POST['filter'] ?? 'all'));
    $search = trim($_POST['search'] ?? '');

    $target = '/simple-routing/views/users';
    if ($filter !== '' && $filter !== 'all') {
        $target .= '/' . rawurlencode($filter);
    }
    if ($search !== '') {
        $target .= '/search/' . encodeSearchSegment($search);
    }

    header('Location: ' . $target);
    exit;
}

// 3. Handle POST actions with database persistence (PRG pattern)
if ($method === 'POST' && $uri === '/posts') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Lifestyle');
    $selectedImage = trim($_POST['image'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || $description === '') {
        setFlash('error', 'Please enter both a story title and content.');
        header('Location: /simple-routing/posts');
        exit;
    }

    // Optional image: uploaded file > selected preset > null (no image)
    $finalImage = null;

    if (!empty($_FILES['image_file']['name']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $tmpPath = $_FILES['image_file']['tmp_name'];
        $origName = $_FILES['image_file']['name'];
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

        if (in_array($ext, $allowedExt, true) && @getimagesize($tmpPath) !== false) {
            $uploadDir = __DIR__ . '/assets/images/uploads';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $fileName = 'story-' . time() . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($tmpPath, $uploadDir . '/' . $fileName)) {
                $finalImage = 'uploads/' . $fileName;
            }
        } else {
            setFlash('error', 'Please upload a valid image file (JPG, PNG, WEBP, or GIF).');
            header('Location: /simple-routing/posts');
            exit;
        }
    } elseif ($selectedImage !== '') {
        $allowedImages = ['good-food.jpg', 'travel-guide.jpg', 'healthy-food.jpg', 'hero.jpg'];
        if (in_array($selectedImage, $allowedImages, true)) {
            $finalImage = $selectedImage;
        }
    }

    $slug = createSlug($title);
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE slug = ?");
    $checkStmt->execute([$slug]);
    if ((int) $checkStmt->fetchColumn() > 0) {
        $slug .= '-' . time();
    }

    $stmt = $pdo->prepare(
        "INSERT INTO posts (slug, title, category, image, published_date, description) VALUES (?, ?, ?, ?, ?, ?)"
    );
    $stmt->execute([
        $slug,
        $title,
        $category !== '' ? $category : 'Lifestyle',
        $finalImage,
        date('M d, Y'),
        $description
    ]);

    setFlash('success', 'Your story "' . $title . '" has been published.');
    header('Location: /simple-routing/posts/' . $slug);
    exit;
}

if ($method === 'POST' && $uri === '/views/users') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = ($_POST['role'] ?? 'User') === 'Admin' ? 'Admin' : 'User';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Please provide a valid name and email address.');
        header('Location: /simple-routing/views/users');
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, role, email) VALUES (?, ?, ?)");
        $stmt->execute([$name, $role, $email]);
        setFlash('success', $name . ' has been added to the community.');
    } catch (PDOException $e) {
        setFlash('error', 'A member with that email address already exists.');
    }

    header('Location: /simple-routing/views/users');
    exit;
}

if ($method === 'POST' && $uri === '/views/users/delete') {
    $deleteId = (int) ($_POST['id'] ?? 0);
    $findStmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
    $findStmt->execute([$deleteId]);
    $target = $findStmt->fetch();

    if ($target) {
        $delStmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $delStmt->execute([$deleteId]);
        setFlash('success', 'Removed ' . $target['name'] . ' from the community.');
    }

    header('Location: /simple-routing/views/users');
    exit;
}

if ($method === 'POST' && $uri === '/reset-demo') {
    resetDatabase($pdo);
    setFlash('success', 'Sample content has been restored.');
    header('Location: /simple-routing/');
    exit;
}

// 4. Static routes
$routes = [
    'GET /' => 'home.php',
    'GET /posts' => 'posts.php',
    'GET /contact-form' => 'contact-form.php',
    'GET /views/users' => 'user.php',
    'POST /contact-form' => 'contact-submit.php',
];

$routeKey = $method . ' ' . $uri;

if (array_key_exists($routeKey, $routes)) {
    require __DIR__ . '/views/' . $routes[$routeKey];
    exit;
}

// 5. Clean filter & search routes for Posts (/posts/category/{cat}, /posts/search/{q}, /posts/category/{cat}/search/{q})
if ($method === 'GET') {
    if (preg_match('#^/posts/category/([^/]+)/search/(.+)$#', $uri, $m)) {
        $categoryFilter = urldecode($m[1]);
        $search = decodeSearchSegment($m[2]);
        require __DIR__ . '/views/posts.php';
        exit;
    }
    if (preg_match('#^/posts/category/([^/]+)$#', $uri, $m)) {
        $categoryFilter = urldecode($m[1]);
        $search = '';
        require __DIR__ . '/views/posts.php';
        exit;
    }
    if (preg_match('#^/posts/search/(.+)$#', $uri, $m)) {
        $categoryFilter = 'all';
        $search = decodeSearchSegment($m[1]);
        require __DIR__ . '/views/posts.php';
        exit;
    }
}

// 6. Clean filter & search routes for Users (/views/users/{role}, /views/users/search/{q}, /views/users/{role}/search/{q})
if ($method === 'GET') {
    if (preg_match('#^/views/users/search/(.+)$#', $uri, $m)) {
        $filter = 'all';
        $search = decodeSearchSegment($m[1]);
        require __DIR__ . '/views/user.php';
        exit;
    }
    if (preg_match('#^/views/users/(admin|user)/search/(.+)$#i', $uri, $m)) {
        $filter = urldecode($m[1]);
        $search = decodeSearchSegment($m[2]);
        require __DIR__ . '/views/user.php';
        exit;
    }
    if (preg_match('#^/views/users/(admin|user)$#i', $uri, $m)) {
        $filter = urldecode($m[1]);
        $search = '';
        require __DIR__ . '/views/user.php';
        exit;
    }
}

// 7. Dynamic article route (/posts/{slug})
if ($method === 'GET' && preg_match('#^/posts/([a-z0-9-]+)$#', $uri, $matches)) {
    $slug = $matches[1];
    $allPosts = $pdo->query("SELECT * FROM posts ORDER BY id ASC")->fetchAll();

    $post = null;
    $prevPost = null;
    $nextPost = null;

    foreach ($allPosts as $idx => $item) {
        if ($item['slug'] === $slug) {
            $post = $item;
            $prevPost = $idx > 0 ? $allPosts[$idx - 1] : null;
            $nextPost = $idx < count($allPosts) - 1 ? $allPosts[$idx + 1] : null;
            break;
        }
    }

    if ($post !== null) {
        require __DIR__ . '/views/post.php';
        exit;
    }
}

// 8. Dynamic member profile route (/users/{id})
if ($method === 'GET' && preg_match('#^/users/([0-9]+)$#', $uri, $matches)) {
    $userId = (int) $matches[1];
    $allUsers = $pdo->query("SELECT * FROM users ORDER BY id ASC")->fetchAll();

    $user = null;
    $prevUser = null;
    $nextUser = null;

    foreach ($allUsers as $idx => $item) {
        if ((int) $item['id'] === $userId) {
            $user = $item;
            $prevUser = $idx > 0 ? $allUsers[$idx - 1] : null;
            $nextUser = $idx < count($allUsers) - 1 ? $allUsers[$idx + 1] : null;
            break;
        }
    }

    if ($user !== null) {
        require __DIR__ . '/views/profile.php';
        exit;
    }
}

// 9. 404 fallback
http_response_code(404);
require __DIR__ . '/views/404.php';
exit;
