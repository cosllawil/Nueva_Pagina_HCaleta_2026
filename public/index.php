<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../vendor/autoload.php';
require_once '../app/Core/Env.php';
Env::load(__DIR__ . '/../.env');

require_once '../app/Core/Router.php';
require_once '../routes/web.php';

$router = new Router();
$router->dispatch();
