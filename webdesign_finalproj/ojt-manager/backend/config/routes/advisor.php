<?php
// PERSON 2 owns this file.
/** @var Router $router */

$advisor = [new RoleMiddleware('advisor')];

$router->get('/advisor/dashboard', [AdvisorDashboardController::class, 'index'], $advisor);

// Example for your next feature ({id} is passed to the method):
// $router->patch('/api/advisor/time-logs/{id}/review', [HourApprovalController::class, 'review'], $advisor);
