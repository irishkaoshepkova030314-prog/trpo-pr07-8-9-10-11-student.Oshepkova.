<?php
// src/Repository/CategoryRepository.php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Category;

final class CategoryRepository
{
    public function __construct(private string $filePath) {}

    /** @return Category[] */
    public function all(): array
    {
        if (!is_file($this->filePath)) {
            return [];
        }
        $rows = json_decode(file_get_contents($this->filePath), true, flags: JSON_THROW_ON_ERROR);
        return array_map(
            fn(array $r) => new Category((int)$r['id'], (string)$r['name']),
            $rows
        );
    }
}