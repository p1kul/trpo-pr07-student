# Практическая работа №7 — PHP MVC-магазин

Каркас интернет-магазина на PHP, HTML, CSS: единая точка входа, Router, контроллеры, общий layout и 404. Использованы оригинальные `data/routes.csv`, `data/pages.json`, `public/assets/shop-logo.svg`.

Запуск в терминале из папки проекта: `php -S localhost:8030 -t public public/router.php`.

Маршруты из dataset:

| URL | Контроллер | View |
|---|---|---|
| `/` | HomeController::index | home.php |
| `/catalog` | CatalogController::index | catalog/index.php |
| `/about` | HomeController::about | page.php |
| `/missing` | ErrorController::notFound | 404.php (404) |

Неизвестный URL тоже возвращает 404. В работе №7 каталог содержит три учебных тестовых товара.
