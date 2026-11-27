<?php
declare(strict_types=1);

/** Escape output. Use for EVERY value printed in a template (XSS protection). */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Render templates/<name>.php inside templates/layouts/main.php. */
function view(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    ob_start();
    require ROOT . "/templates/$name.php";
    $content = ob_get_clean();
    require ROOT . '/templates/layouts/main.php';
}

/** Hidden CSRF field for HTML forms. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}
