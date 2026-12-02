# Практическая работа №7 — PHP MVC интернет-магазин

Каркас MVC: `public/index.php` → `Router` → контроллер → `View`. Есть главная, каталог с тремя тестовыми товарами и страница 404. Использованы PHP, HTML, CSS.

Запуск на Mac из корня проекта:

```bash
php -S localhost:8000 -t public public/router.php
```

Открыть http://localhost:8000/, http://localhost:8000/catalog и http://localhost:8000/unknown.

**Dataset:** перенести оригинальные `dataset/routes.csv` → `data/routes.csv`, `dataset/pages.json` → `data/pages.json`, `dataset/assets/shop-logo.svg` → `public/assets/shop-logo.svg`. Эти файлы не были приложены к заданию в чате. Адреса из routes.csv подключаются через `public/index.php`; для остальных страниц содержимое берётся из pages.json.

**Маршрут — контроллер — вид:** `/` — `HomeController` — `home.php`; `/catalog` — `CatalogController` — `catalog/index.php`; остальные адреса из `routes.csv` — `PageController` — `page.php` (при отсутствии данных — `404.php`); неизвестные — `404.php`.
