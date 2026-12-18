<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

final class ErrorController
{
    public function __construct(private View $view)
    {
    }

    public function notFound(): void
    {
        $this->view->render('404', ['title' => 'Страница не найдена'], 404);
    }
}
