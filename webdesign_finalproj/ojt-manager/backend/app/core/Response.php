<?php
declare(strict_types=1);

final class Response
{
    /** The agreed API format: { success, message, data } */
    public static function json(bool $success, string $message, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => $success, 'message' => $message, 'data' => (object) $data]);
    }

    public static function error(int $status, string $message, string $path): void
    {
        if (str_starts_with($path, '/api/')) {
            self::json(false, $message, [], $status);
            return;
        }
        http_response_code($status);
        view('errors/error', ['title' => "Error $status", 'status' => $status, 'message' => $message]);
    }
}
