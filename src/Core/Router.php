<?php
// src/Core/Router.php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @param array<string, array{0: class-string, 1: string}> $routes */
    public function __construct(private array $routes) {}

    public function dispatch(string $path): void
    {
        if (isset($this->routes[$path])) {
            $this->call($this->routes[$path], []);
            return;
        }

        if (preg_match('#^/catalog/(\d+)$#', $path, $m)) {
            $this->call([\App\Controller\CatalogController::class, 'show'], [(int)$m[1]]);
            return;
        }

        http_response_code(404);
        $this->notFound();
    }

    private function call(array $route, array $args): void
    {
        [$class, $method] = $route;

        if (!class_exists($class) || !method_exists($class, $method)) {
            $this->notFound();
            return;
        }

        $controller = $this->make($class);
        $controller->$method(...$args);
    }

    private function make(string $class): object
    {
        $productRepo = new \App\Repository\ProductRepository(
            __DIR__ . '/../../dataset/products.json'
        );

        if ($class === \App\Controller\CatalogController::class) {
            return new $class(
                $productRepo,
                new \App\Repository\CategoryRepository(__DIR__ . '/../../dataset/categories.json')
            );
        }

        if ($class === \App\Controller\CartController::class) {
            return new $class(new \App\Service\CartService($productRepo));
        }

        if ($class === \App\Controller\CheckoutController::class) {
            return new $class(
                new \App\Service\CartService($productRepo),
                new \App\Repository\DeliveryRepository(__DIR__ . '/../../dataset/delivery_methods.json'),
                new \App\Service\OrderValidator(),
                new \App\Service\OrderService(__DIR__ . '/../../dataset/orders_seed.json')
            );
        }

        return new $class();
    }

    private function notFound(): void
    {
        http_response_code(404);
        $class = \App\Controller\ErrorController::class;
        if (class_exists($class)) {
            (new $class())->notFound();
        } else {
            echo '404 Not Found';
        }
    }
}