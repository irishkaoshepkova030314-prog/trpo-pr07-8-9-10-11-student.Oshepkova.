<?php
// src/Service/CartService.php

declare(strict_types=1);

namespace App\Service;

use App\Model\Product;
use App\Repository\ProductRepository;

final class CartService
{
    public function __construct(private ProductRepository $products) {}

    /** @return array<int,int> id => qty */
    private function raw(): array
    {
        return $_SESSION['cart'] ?? [];
    }

    /** @return array{items: array<int,array{product:Product,qty:int,sum:float}>, total: float, count: int} */
    public function details(): array
    {
        $items = [];
        $total = 0.0;
        $count = 0;

        foreach ($this->raw() as $id => $qty) {
            $qty = (int)$qty;
            if ($qty <= 0) continue;

            $product = $this->products->findById((int)$id);
            if (!$product) continue;

            $sum = $product->price * $qty;
            $items[] = ['product' => $product, 'qty' => $qty, 'sum' => $sum];
            $total += $sum;
            $count += $qty;
        }

        return ['items' => $items, 'total' => $total, 'count' => $count];
    }

    public function count(): int
    {
        $count = 0;
        foreach ($this->raw() as $qty) $count += (int)$qty;
        return $count;
    }

    public function add(int $productId, int $qty = 1): bool
    {
        if ($qty <= 0) return false;
        if ($this->products->findById($productId) === null) return false;

        $_SESSION['cart'] ??= [];
        $_SESSION['cart'][$productId] = ($_SESSION['cart'][$productId] ?? 0) + $qty;
        return true;
    }

    public function update(int $productId, int $qty): bool
    {
        if ($qty <= 0) return $this->remove($productId);
        if ($this->products->findById($productId) === null) return false;

        $_SESSION['cart'] ??= [];
        $_SESSION['cart'][$productId] = $qty;
        return true;
    }

    public function remove(int $productId): bool
    {
        if (!isset($_SESSION['cart'][$productId])) return false;
        unset($_SESSION['cart'][$productId]);
        return true;
    }
}