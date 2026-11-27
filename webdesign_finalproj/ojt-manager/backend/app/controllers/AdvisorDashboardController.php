<?php
declare(strict_types=1);

// PERSON 2
final class AdvisorDashboardController
{
    public function index(): void
    {
        view('advisor/dashboard', ['title' => 'Advisor dashboard | OJT Manager']);
    }
}
