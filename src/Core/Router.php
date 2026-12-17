<?php
// src/Core/Router.php

declare(strict_types=1);

final class Router
{
    /** @param array<string, array{0: class-string, 1: string}> $routes */
    public function __construct(private array $routes) {}

    public function dispatch(string $path): void
    {
        if (!isset($this->routes[$path])) {
            $this->notFound();
            return;
        }

        [$controllerClass, $method] = $this->routes[$path];

        if (!class_exists($controllerClass) || !method_exists($controllerClass, $method)) {
            $this->notFound();
            return;
        }

        $controller = new $controllerClass();
        $controller->$method();
    }

    private function notFound(): void
    {
        http_response_code(404);
        require_once __DIR__ . '/../Controller/ErrorController.php';
        (new ErrorController())->notFound();
    }
}