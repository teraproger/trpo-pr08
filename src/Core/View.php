<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Отвечает только за подключение шаблона и передачу в него массива данных.
 */
final class View
{
    /** @var array<string, mixed> данные, доступные во всех шаблонах (название магазина и т.п.) */
    private array $shared = [];

    public function __construct(private string $viewsPath)
    {
    }

    /** Значение может быть Closure — тогда оно вычисляется в момент отрисовки. */
    public function share(string $key, mixed $value): void
    {
        $this->shared[$key] = $value;
    }

    public function render(string $template, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');

        $vars = [];
        foreach ($this->shared as $key => $value) {
            $vars[$key] = $value instanceof \Closure ? $value() : $value;
        }
        extract(array_merge($vars, $data));

        // Сначала готовим содержимое страницы, затем вставляем его в общий layout.
        ob_start();
        require $this->viewsPath . '/' . $template . '.php';
        $content = ob_get_clean();

        require $this->viewsPath . '/layout.php';
    }
}
