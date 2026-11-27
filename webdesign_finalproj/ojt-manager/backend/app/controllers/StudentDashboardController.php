<?php
declare(strict_types=1);

// PERSON 1
final class StudentDashboardController
{
    public function index(): void
    {
        view('student/dashboard', ['title' => 'Student dashboard | OJT Manager']);
    }
}
