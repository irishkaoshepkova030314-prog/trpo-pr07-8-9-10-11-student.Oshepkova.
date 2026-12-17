<?php
// src/Model/Product.php

declare(strict_types=1);

namespace App\Model;

final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly float $price,
        public readonly int $categoryId,
        public readonly int $stock
    ) {}

    public function formattedPrice(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ₽';
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }
}