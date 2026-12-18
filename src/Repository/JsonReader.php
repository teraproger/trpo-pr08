<?php

declare(strict_types=1);

namespace App\Repository;

/**
 * Общее чтение JSON-файла: при ошибке возвращает пустой массив.
 */
final class JsonReader
{
    public static function read(string $file): array
    {
        if (!is_file($file)) {
            return [];
        }

        // utf8-bom в начале файла сломал бы json_decode
        $text = (string) file_get_contents($file);
        $text = preg_replace('/^\xEF\xBB\xBF/', '', $text);
        $data = json_decode($text, true);

        return is_array($data) ? $data : [];
    }
}
