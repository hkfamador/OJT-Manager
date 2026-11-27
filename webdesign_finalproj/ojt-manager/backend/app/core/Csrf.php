<?php
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    }

    /** Accepts the X-CSRF-Token header (fetch) or the _token form field. */
    public static function isValid(): bool
    {
        $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['_token'] ?? '';
        return is_string($sent) && hash_equals(self::token(), $sent);
    }
}
