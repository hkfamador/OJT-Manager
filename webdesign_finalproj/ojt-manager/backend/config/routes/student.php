<?php
// PERSON 1 owns this file.
/** @var Router $router */

$student = [new RoleMiddleware('student')];

$router->get('/student/dashboard', [StudentDashboardController::class, 'index'], $student);

// Example for your next feature:
// $router->post('/api/time-logs/clock-in', [TimeLogController::class, 'clockIn'], $student);
