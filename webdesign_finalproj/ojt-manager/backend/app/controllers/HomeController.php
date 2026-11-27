<?php
declare(strict_types=1);

final class HomeController
{
    public function index(): void
    {
        view('landing', ['title' => 'OJT Manager | Internship tracking made clear']);
    }

    public function comingSoon(): void
    {
        view('auth/coming-soon', ['title' => 'Coming soon | OJT Manager']);
    }
}
