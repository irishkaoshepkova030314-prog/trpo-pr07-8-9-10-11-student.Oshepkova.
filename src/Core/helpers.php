<?php
// src/Core/helpers.php

declare(strict_types=1);

function render(string $view, array $data = []): void
{
    $viewFile = __DIR__ . '/../../views/' . $view . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException("View не найден: $viewFile");
    }

    // Рендерим сам view во внутренний буфер
    ob_start();
    extract($data, EXTR_SKIP);
    require $viewFile;
    $content = ob_get_clean();

    // Вставляем результат в layout
    $title = $data['title'] ?? 'Интернет-магазин';
    require __DIR__ . '/../../views/layout.php';
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}