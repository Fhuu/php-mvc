<?php

declare(strict_types=1);
namespace App;

use App\Router;
use App\Controller\Controller;
use App\Controller\IndexController;

// Router::get('/index', function() {
//     return 'index from routes';
// });

Router::get('/controller', [Controller::class, 'index']);
Router::get('/index', [IndexController::class, 'index']);

Router::get('/product/{id}', function() {
    echo 'product';
});

Router::get('/cart/{cartid}/product/{productid}', function($cartId, $productId) {
    echo "cart id: {$cartId}, product id: {$productId}";
});