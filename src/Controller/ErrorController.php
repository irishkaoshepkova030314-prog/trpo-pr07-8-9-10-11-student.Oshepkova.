<?php
// src/Controller/ErrorController.php

declare(strict_types=1);

final class ErrorController
{
    public function notFound(): void
    {
        http_response_code(404);
        render('404', ['title' => '404 — Страница не найдена']);
    }
}