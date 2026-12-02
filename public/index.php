<?php
// Единственная точка входа приложения.
require dirname(__DIR__) . '/src/Core/Router.php';
require dirname(__DIR__) . '/src/Core/View.php';
require dirname(__DIR__) . '/src/Core/Data.php';
require dirname(__DIR__) . '/src/Controller/HomeController.php';
require dirname(__DIR__) . '/src/Controller/CatalogController.php';
require dirname(__DIR__) . '/src/Controller/PageController.php';

use App\Core\Data;
use App\Core\Router;
use App\Core\View;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\PageController;

$router = new Router(fn () => View::render('404', ['title' => 'Страница не найдена'], 404));
$home = new HomeController();
$catalog = new CatalogController();
$other = new PageController();

$router->add('GET', '/', [$home, 'index']);
$router->add('GET', '/catalog', [$catalog, 'index']);

// Адреса из routes.csv используются как перечень поддерживаемых страниц.
foreach (Data::csv(dirname(__DIR__) . '/data/routes.csv') as $route) {
    $path = Data::value($route, ['path', 'route', 'url', 'uri']);
    if ($path === '' || $path === '/' || $path === '/catalog' || $path[0] !== '/') {
        continue;
    }
    $router->add('GET', $path, fn () => $other->show($path));
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', is_string($path) ? $path : '/');
