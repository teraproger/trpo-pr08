<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Category;

final class CategoryRepository
{
    public function __construct(private string $file)
    {
    }

    /** @return Category[] */
    public function all(): array
    {
        $result = [];
        foreach (JsonReader::read($this->file) as $row) {
            $result[] = new Category((int) $row['id'], (string) $row['name']);
        }

        return $result;
    }

    public function find(int $id): ?Category
    {
        foreach ($this->all() as $category) {
            if ($category->getId() === $id) {
                return $category;
            }
        }

        return null;
    }
}
