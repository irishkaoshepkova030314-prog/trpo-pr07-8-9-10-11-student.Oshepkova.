<?php
// public/index.php

declare(strict_types=1);

session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/Core/helpers.php';

use App\Core\Router;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\CartController;
use App\Controller\CheckoutController;
use App\Controller\ErrorController;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/') ?: '/';

$routes = [
    '/'                 => [HomeController::class, 'index'],
    '/catalog'          => [CatalogController::class, 'index'],
    '/about'            => [HomeController::class, 'about'],
    '/missing'          => [ErrorController::class, 'notFound'],
    '/cart'             => [CartController::class, 'index'],
    '/cart/add'         => [CartController::class, 'add'],
    '/cart/update'      => [CartController::class, 'update'],
    '/cart/remove'      => [CartController::class, 'remove'],
    '/checkout'         => [CheckoutController::class, 'form'],
    '/checkout/submit'  => [CheckoutController::class, 'submit'],
    '/checkout/success' => [CheckoutController::class, 'success'],
];

$router = new Router($routes);
$router->dispatch($path);