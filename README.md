# Практическая работа №8. PHP MVC интернет-магазин: модели каталога

Каркас учебного интернет-магазина на PHP без фреймворков: единая точка входа, Router, контроллеры и представления.

## Технологии

PHP 8+, HTML, CSS.

## Запуск

```
php -S localhost:8000 -t public
```

Затем открыть http://localhost:8000/ в браузере.

## Структура

- `public/index.php` — единая точка входа (автозагрузка, создание Router, `dispatch`)
- `src/Core/Router.php` — читает `data/routes.csv` и вызывает нужный контроллер
- `src/Core/View.php` — метод `render`: передаёт массив данных в шаблон и вставляет его в `layout.php`
- `src/Controller/` — `HomeController`, `CatalogController`, `ErrorController`
- `src/Model/PageRepository.php` — читает `data/pages.json`
- `views/` — `layout.php`, `home.php`, `about.php`, `catalog.php`, `404.php`
- `data/` — dataset: `routes.csv`, `pages.json`; логотип `shop-logo.svg` лежит в `public/assets/`

## Использование dataset

- `routes.csv` — Router строит из него таблицу маршрутов.
- `pages.json` — название магазина, описание и преимущества для главной, шапки и футера.
- `shop-logo.svg` — логотип в шапке.

## Таблица маршрутов

| Маршрут    | Контроллер                      | Представление     | Статус |
|------------|---------------------------------|-------------------|--------|
| `/`        | `HomeController::index`         | `views/home.php`  | 200    |
| `/catalog` | `CatalogController::index`      | `views/catalog.php` | 200  |
| `/about`   | `HomeController::about`         | `views/about.php` | 200    |
| `/missing` | `ErrorController::notFound`     | `views/404.php`   | 404    |
| любой другой | `ErrorController::notFound`   | `views/404.php`   | 404    |

Все маршруты из `routes.csv` проверены вручную.

## Что изменилось по шагам

- Шаг 3: появился `public/index.php` — в нём только подключение классов и вызов Router, без разметки.
- Каталог пока использует тестовый массив из трёх товаров, модель будет в следующей работе.

## Подход к работе 8

Репозиторий работы 7 продолжен: папка `trpo-pr07-student` скопирована в `trpo-pr08-student` вместе с историей коммитов, новые коммиты добавлены сверху.
В `data/` добавлены `products.json` и `categories.json`, в `tests/` — `catalog_cases.csv`.
