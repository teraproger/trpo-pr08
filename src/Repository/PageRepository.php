<?php

declare(strict_types=1);

namespace App\Repository;

/**
 * Читает данные страниц из data/pages.json.
 * Если файл повреждён или отсутствует, возвращает безопасные значения по умолчанию.
 */
final class PageRepository
{
    public function __construct(private string $file)
    {
    }

    public function get(): array
    {
        $default = [
            'store_name' => 'Магазин',
            'tagline' => '',
            'benefits' => [],
        ];

        if (!is_file($this->file)) {
            return $default;
        }

        $data = json_decode((string) file_get_contents($this->file), true);

        return is_array($data) ? array_merge($default, $data) : $default;
    }
}
