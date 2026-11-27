<?php
// Shared routes (landing page, login). Coordinate before editing.
/** @var Router $router */

$router->get('/', [HomeController::class, 'index']);

// Person 1: replace these two with AuthController (GET and POST /login, POST /logout, register).
$router->get('/login', [HomeController::class, 'comingSoon']);
$router->get('/register', [HomeController::class, 'comingSoon']);
