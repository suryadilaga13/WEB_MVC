<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


spl_autoload_register(function($class) {
    $path = __DIR__ . '/Core/' . $class . '.php'; // Consistent casing
    if (file_exists($path)) {
        require_once $path;
    }
});

Env::load(__DIR__ . '/../.env');

require_once __DIR__ . '/config/config.php';