<?php
// src/Repository/ProductRepository.php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;

final class ProductRepository
{
    /** @var Product[]|null */
    private ?array $cache = null;

    public function __construct(private string $filePath) {}

    /** @return Product[] */
    public function all(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        if (!is_file($this->filePath)) {
            return $this->cache = [];
        }

        $raw = file_get_contents($this->filePath);
        $rows = json_decode($raw, true, flags: JSON_THROW_ON_ERROR);

        $this->cache = array_map(
            fn(array $r) => new Product(
                (int)$r['id'],
                (string)$r['name'],
                (float)$r['price'],
                (int)$r['category_id'],
                (int)($r['stock'] ?? 0)
            ),
            $rows
        );

        return $this->cache;
    }

    public function findById(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->id === $id) {
                return $product;
            }
        }
        return null;
    }

    /** @return Product[] */
    public function filterByCategory(?int $categoryId): array
    {
        if ($categoryId === null) {
            return $this->all();
        }
        return array_values(array_filter(
            $this->all(),
            fn(Product $p) => $p->categoryId === $categoryId
        ));
    }

    /** @return Product[] */
    public function sorted(array $products, string $sort = 'name'): array
    {
        $copy = $products;
        usort($copy, function (Product $a, Product $b) use ($sort) {
            return match ($sort) {
                'price_asc'  => $a->price <=> $b->price,
                'price_desc' => $b->price <=> $a->price,
                default      => strcmp($a->name, $b->name),
            };
        });
        return $copy;
    }
}