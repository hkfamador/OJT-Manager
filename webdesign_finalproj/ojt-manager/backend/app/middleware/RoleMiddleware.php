<?php
declare(strict_types=1);

/**
 * Role-based access control (Person 2 leads, Person 1 tests).
 * Login must set: $_SESSION['user'] = ['id' => ..., 'role' => 'student' | 'advisor'];
 */
final class RoleMiddleware
{
    public function __construct(private string $role)
    {
    }

    public function handle(string $path): bool
    {
        $user = $_SESSION['user'] ?? null;

        if ($user === null) {
            if (str_starts_with($path, '/api/')) {
                Response::json(false, 'Please log in.', [], 401);
            } else {
                header('Location: /login');
            }
            return false;
        }
        if (($user['role'] ?? '') !== $this->role) {
            Response::error(403, 'Forbidden.', $path);
            return false;
        }
        return true;
    }
}
