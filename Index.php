<?php
declare(strict_types=1);
require_once __DIR__.'/autoload.php';
require_once __DIR__.'/injector.php';

use App\Controller\Controller;
use App\Router;
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// $database = Database::getInstance();
// $service = make(Service::class);
$router = make(Router::class);
require_once __DIR__.'/app/Routes.php';
$router->process();
// echo $_SERVER['REQUEST_METHOD'];


// echo $_SERVER['REQUEST_URI'];

// echo join(','.PHP_EOL, $_SERVER);