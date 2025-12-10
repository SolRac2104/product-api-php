<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ProductController;
use App\Controllers\AuthController;

header('Content-Type: application/json');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/login' && $method === 'POST') {
    (new AuthController())->login();
    exit;
}

if ($uri === '/products' && $method === 'GET') {
    (new ProductController())->getAll();
    exit;
}

if ($uri === '/products' && $method === 'POST') {
    (new ProductController())->create();
    exit;
}

http_response_code(404);
echo json_encode(["error" => "Not found"]);
