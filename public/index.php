<?php
// Единственная точка входа приложения.
require dirname(__DIR__) . '/src/Core/Router.php';
require dirname(__DIR__) . '/src/Core/View.php';
require dirname(__DIR__) . '/src/Core/Data.php';
require dirname(__DIR__) . '/src/Controller/HomeController.php';
require dirname(__DIR__) . '/src/Controller/CatalogController.php';
require dirname(__DIR__) . '/src/Controller/PageController.php';
require dirname(__DIR__) . '/src/Controller/ErrorController.php';

use App\Core\Data;
use App\Core\Router;
use App\Core\View;
use App\Controller\HomeController;
use App\Controller\CatalogController;
use App\Controller\PageController;
use App\Controller\ErrorController;

$errorController = new ErrorController();
$router = new Router([$errorController, 'notFound']);
$home = new HomeController();
$catalog = new CatalogController();
$other = new PageController();

// routes.csv задаёт маршруты работы №7, включая страницу /missing (404).
$actions = [
    'HomeController:index' => [$home, 'index'],
    'CatalogController:index' => [$catalog, 'index'],
    'HomeController:about' => [$home, 'about'],
    'ErrorController:notFound' => [$errorController, 'notFound'],
];
foreach (Data::csv(dirname(__DIR__) . '/data/routes.csv') as $route) {
    $key = Data::value($route, ['controller']) . ':' . Data::value($route, ['action']);
    $method = Data::value($route, ['method']);
    $url = Data::value($route, ['path']);
    if (isset($actions[$key]) && in_array($method, ['GET', 'POST'], true) && str_starts_with($url, '/')) {
        $router->add($method, $url, $actions[$key]);
    }
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', is_string($path) ? $path : '/');
