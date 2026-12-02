<?php
namespace App\Controller;

use App\Core\View;

final class CatalogController
{
    public function index(): void
    {
        // В работе №7 по заданию используются 2–3 тестовых товара.
        $products = [
            ['id' => 1, 'name' => 'Тестовый товар 1', 'price' => 1200],
            ['id' => 2, 'name' => 'Тестовый товар 2', 'price' => 2450],
            ['id' => 3, 'name' => 'Тестовый товар 3', 'price' => 900],
        ];
        View::render('catalog/index', ['title' => 'Каталог', 'products' => $products]);
    }
}
