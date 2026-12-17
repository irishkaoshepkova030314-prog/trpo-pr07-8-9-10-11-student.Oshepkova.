<?php
// public/index.php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/autoload.php';
require_once __DIR__ . '/../src/Core/helpers.php';

use App\Core\Router;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\CartController;
use App\Controller\ErrorController;

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/') ?: '/';

$routes = [
    '/'            => [HomeController::class, 'index'],
    '/catalog' => [CatalogController::class, 'index'],
    '/about'       => [HomeController::class, 'about'],
    '/missing'     => [ErrorController::class, 'notFound'],
    '/cart'        => [CartController::class, 'index'],
    '/cart/add'    => [CartController::class, 'add'],
    '/cart/update' => [CartController::class, 'update'],
    '/cart/remove' => [CartController::class, 'remove'],
];

$router = new Router($routes);
$router->dispatch($path);