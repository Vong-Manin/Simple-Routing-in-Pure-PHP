
<?php

// 1. Get the requested URL
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 2. Remove the project folder from the URL
$basePath = '/simple-routing';

if (strpos($uri, $basePath) === 0) {
    $uri = substr($uri, strlen($basePath));
}

// 3. Normalize the URL
$uri = rtrim($uri, '/');

if ($uri === '') {
    $uri = '/';
}

// 4. Get the HTTP method
$method = $_SERVER['REQUEST_METHOD'];

// 5. Define our routes
$routes = [
    'GET /' => 'home.php',
    'GET /contact-form' => 'contact-form.php',
    'GET /views/users' => 'user.php',
    'POST /contact-form' => 'contact-submit.php',
];

// 6. Build the route key
$routeKey = $method . ' ' . $uri;

// 7. Check whether the route exists
if (array_key_exists($routeKey, $routes)) {

    require __DIR__ . '/views/' . $routes[$routeKey];
    exit;

}

// 8. Check dynamic post routes
if ($method === 'GET' &&
    preg_match('#^/posts/([a-z0-9-]+)$#', $uri, $matches)) {

    $slug = $matches[1];

    require __DIR__ . '/includes/posts-data.php';

    if (isset($posts[$slug])) {

        $post = $posts[$slug];

        require __DIR__ . '/views/post.php';
        exit;

    }

}

// Dynamic user profile route
if ($method === 'GET' &&
    preg_match('#^/users/([0-9]+)$#', $uri, $matches)) {

    $userId = (int) $matches[1];

    $users = [
        1 => ['name' => 'Manin', 'role' => 'Admin'],
        2 => ['name' => 'Daro', 'role' => 'User'],
        3 => ['name' => 'Neath', 'role' => 'User']
    ];

    if (isset($users[$userId])) {

        $user = $users[$userId];

        require __DIR__ . '/views/profile.php';
        exit;

    }
}


// 9. If no route matches, show 404
http_response_code(404);

require __DIR__ . '/views/404.php';
exit;


