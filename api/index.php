<?php
/**
 * Vercel entry point.
 *
 * Vercel runs PHP through the vercel-php runtime from the api/ folder.
 * This router sends each public URL to the matching page in the project root
 * and keeps the browser URL unchanged.
 */

declare(strict_types=1);

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = '/' . ltrim($requestPath, '/');

$routes = [
    '/'                           => 'index.php',
    '/index.php'                  => 'index.php',
    '/about.php'                  => 'about.php',
    '/contact.php'                => 'contact.php',
    '/backend/contact-handler.php' => 'backend/contact-handler.php',
];

if (!isset($routes[$requestPath])) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo '404 Not Found';
    exit;
}

$target = $routes[$requestPath];

/* Make page helpers see the public page URL, as on a normal PHP host. */
$_SERVER['SCRIPT_NAME']     = '/' . $target;
$_SERVER['PHP_SELF']        = '/' . $target;
$_SERVER['SCRIPT_FILENAME'] = dirname(__DIR__) . '/' . $target;

require dirname(__DIR__) . '/' . $target;
