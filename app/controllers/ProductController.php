<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Middleware\AuthMiddleware;

class ProductController
{
    private $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    public function getAll()
    {
        $products = $this->model->getAll();
        echo json_encode($products);
    }

    public function create()
    {
        AuthMiddleware::check();

        $input = json_decode(file_get_contents('php://input'), true);
        $name = $input['name'] ?? null;
        $price = $input['price'] ?? null;

        if (!$name || !$price) {
            http_response_code(400);
            echo json_encode(['error' => 'Name and price are required']);
            return;
        }

        $this->model->create($name, $price);
        http_response_code(201);
        echo json_encode(['message' => 'Product created']);
    }
}
