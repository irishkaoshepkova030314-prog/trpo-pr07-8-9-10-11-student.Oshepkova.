<?php
// public/index.php — единая точка входа

declare(strict_types=1);

require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Core/helpers.php';
require_once __DIR__ . '/../src/Controller/HomeController.php';
require_once __DIR__ . '/../src/Controller/CatalogController.php';
require_once __DIR__ . '/../src/Controller/ErrorController.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/') ?: '/';

// Таблица маршрутов — точно по routes.csv
$routes = [
    '/'         => [HomeController::class, 'index'],
    '/catalog'  => [CatalogController::class, 'index'],
    '/about'    => [HomeController::class, 'about'],
    '/missing'  => [ErrorController::class, 'notFound'],
];

$router = new Router($routes);
$router->dispatch($path);