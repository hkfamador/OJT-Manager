<?php
// Autoloads classes from the app folders and loads .env.
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    foreach (['core', 'controllers', 'models', 'middleware', 'services'] as $dir) {
        $file = ROOT . "/backend/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require ROOT . '/backend/app/core/helpers.php';

Env::load(ROOT . '/.env');
date_default_timezone_set(Env::get('APP_TIMEZONE', 'Asia/Manila'));
ini_set('display_errors', '0');
