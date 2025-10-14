<?php
declare(strict_types=1);
require_once __DIR__.'/autoload.php';
require_once __DIR__.'/injector.php';

use App\Service\Service;
use App\Controller\Controller;
use App\Router;

$router = Router::getInstance();
// $service = make(Service::class);


// echo $_SERVER['REQUEST_URI'];

// echo join(','.PHP_EOL, $_SERVER);