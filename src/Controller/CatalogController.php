<?php
// src/Controller/CatalogController.php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;

final class CatalogController
{
    public function __construct(
        private ProductRepository $products,
        private CategoryRepository $categories
    ) {}

    public function index(): void
    {
        $categoryId = isset($_GET['category']) && $_GET['category'] !== ''
            ? (int)$_GET['category']
            : null;
        $sort = (string)($_GET['sort'] ?? 'name');

        $items = $this->products->filterByCategory($categoryId);
        $items = $this->products->sorted($items, $sort);

        render('catalog', [
            'items'           => $items,
            'categories'      => $this->categories->all(),
            'currentCategory' => $categoryId,
            'currentSort'     => $sort,
            'title'           => 'Каталог',
        ]);
    }

    public function show(int $id): void
    {
        $product = $this->products->findById($id);
        if ($product === null) {
            http_response_code(404);
            render('404', ['title' => 'Товар не найден']);
            return;
        }
        render('product', ['product' => $product, 'title' => $product->name]);
    }
}