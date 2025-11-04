<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


spl_autoload_register(function($class) {
    $path = __DIR__ . '/core/' . $class . '.php';
    if (file_exists($path)) {
        require_once $path;
    }
});
require_once '../app/config/config.php';