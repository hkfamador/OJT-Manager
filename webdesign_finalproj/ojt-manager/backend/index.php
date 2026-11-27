<?php
// Front controller: every request enters here.
declare(strict_types=1);

define('ROOT', dirname(__DIR__));

require ROOT . '/backend/config/bootstrap.php';

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

// Serve files from /static only. Nothing else on disk is reachable.
if (str_starts_with($path, '/static/')) {
    StaticFiles::serve($path);
    exit;
}

Session::start();

$router = new Router();
foreach (['web', 'student', 'advisor'] as $file) {
    require ROOT . "/backend/config/routes/$file.php";
}

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
} catch (Throwable $e) {
    error_log((string) $e);
    Response::error(500, Env::get('APP_DEBUG') === 'true' ? $e->getMessage() : 'Something went wrong.', $path);
}
