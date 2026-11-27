<?php
declare(strict_types=1);

final class StaticFiles
{
    private const TYPES = [
        'css' => 'text/css', 'js' => 'text/javascript', 'svg' => 'image/svg+xml',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'webp' => 'image/webp', 'ico' => 'image/x-icon',
    ];

    public static function serve(string $path): void
    {
        $base = realpath(ROOT . '/static');
        $file = realpath(ROOT . $path);
        $type = self::TYPES[strtolower(pathinfo((string) $file, PATHINFO_EXTENSION))] ?? null;

        // Blocks "../" tricks and unknown file types.
        if ($file === false || !str_starts_with($file, $base . DIRECTORY_SEPARATOR) || $type === null) {
            http_response_code(404);
            return;
        }
        header("Content-Type: $type");
        header('X-Content-Type-Options: nosniff');
        readfile($file);
    }
}
