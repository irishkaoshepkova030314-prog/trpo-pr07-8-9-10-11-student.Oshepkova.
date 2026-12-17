<?php
// src/Repository/DeliveryRepository.php

declare(strict_types=1);

namespace App\Repository;

final class DeliveryRepository
{
    public function __construct(private string $filePath) {}

    /** @return array<int,array{id:string,title:string,price:float}> */
    public function all(): array
    {
        if (!is_file($this->filePath)) return [];

        $rows = json_decode(file_get_contents($this->filePath), true, flags: JSON_THROW_ON_ERROR);

        return array_map(fn(array $r) => [
            'id'    => (string)$r['id'],
            'title' => (string)$r['title'],
            'price' => (float)$r['price'],
        ], $rows);
    }

    public function findById(string $id): ?array
    {
        foreach ($this->all() as $m) {
            if ($m['id'] === $id) return $m;
        }
        return null;
    }
}