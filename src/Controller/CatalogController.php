<?php
// src/Controller/CatalogController.php

declare(strict_types=1);

final class CatalogController
{
    public function index(): void
    {
        $items = [
            ['id' => 1, 'title' => 'Учебный товар 1', 'price' => 575],
            ['id' => 2, 'title' => 'Учебный товар 2', 'price' => 660],
            ['id' => 3, 'title' => 'Учебный товар 3', 'price' => 745],
        ];

        render('catalog', ['items' => $items, 'title' => 'Каталог']);
    }
}