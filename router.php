<?php
declare(strict_types=1);

/**
 * Front controller. All requests are routed through this file.
 *
 * - Apache: point document root here and rewrite everything that isn't a
 *   real file/directory to router.php (see .htaccess).
 * - PHP built-in server: `php -S localhost:8000 router.php`
 */

// When using PHP's built-in dev server, let it serve real static files
// (css/js/images) directly instead of routing them through here.
if (PHP_SAPI === 'cli-server') {
    $requestedPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $requestedFile = __DIR__ . $requestedPath;
    if ($requestedPath !== '/router.php' && is_file($requestedFile)) {
        return false;
    }
}

require __DIR__ . '/config.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/');
if ($path === '') {
    $path = '/';
}
$method = $_SERVER['REQUEST_METHOD'];

$routes = [
    'GET' => [
        '/' => __DIR__ . '/pages/home.php',
        '/paslaugos' => __DIR__ . '/pages/paslaugos.php',
        '/kontaktai' => __DIR__ . '/pages/kontaktai.php',
    ],
    'POST' => [
        '/kontaktai/pranesti' => __DIR__ . '/actions/contact.php',
    ],
];

$handler = $routes[$method][$path] ?? null;

if ($handler === null) {
    http_response_code(404);
    $handler = __DIR__ . '/pages/404.php';
}

require $handler;
