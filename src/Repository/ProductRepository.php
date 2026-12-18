<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;

/**
 * Читает products.json и возвращает модели Product. HTML не формирует.
 */
final class ProductRepository
{
    public function __construct(private string $file)
    {
    }

    /** @return Product[] */
    public function all(): array
    {
        $result = [];
        foreach (JsonReader::read($this->file) as $row) {
            $result[] = new Product(
                (int) $row['id'],
                (string) $row['name'],
                (int) $row['price'],
                (int) ($row['category_id'] ?? 0),
                (int) ($row['stock'] ?? 0)
            );
        }

        return $result;
    }

    public function find(int $id): ?Product
    {
        foreach ($this->all() as $product) {
            if ($product->getId() === $id) {
                return $product;
            }
        }

        return null;
    }

    /**
     * @param int|null $categoryId null — без фильтра
     * @param string   $sort       name | price | price_desc
     * @return Product[]
     */
    public function search(?int $categoryId, string $sort): array
    {
        $items = $this->all();

        if ($categoryId !== null) {
            $items = array_values(array_filter(
                $items,
                fn (Product $p) => $p->getCategoryId() === $categoryId
            ));
        }

        usort($items, function (Product $a, Product $b) use ($sort): int {
            return match ($sort) {
                'price' => $a->getPrice() <=> $b->getPrice(),
                'price_desc' => $b->getPrice() <=> $a->getPrice(),
                default => strnatcasecmp($a->getName(), $b->getName()),
            };
        });

        return $items;
    }
}
