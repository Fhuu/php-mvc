<?php
declare(strict_types=1);
namespace App;

require_once __DIR__.'/Routes.php';


class Router {
    // private Routes $routes;
    public static ?Router $instance = null;
    public array $routes;

    public function __construct() {
        $this->routes = [
            'get' => [],
            'post' => [],
            'put' => [],
            'delete' => []
        ];
    }

    private function addRoute(string $method, string $path, $callback) {
        echo 'Adding Route: '.$path.PHP_EOL;
        $this->routes[$method][$path] = $callback;
        
        if(is_callable($callback)) {
            echo call_user_func($this->routes[$method][$path]).PHP_EOL;
            return;
        }

        if(is_array($callback)) {
            $class = make($callback[0]);
            echo call_user_func([$class, $callback[1]]).PHP_EOL;
        }
    }

    public static function getInstance() {
        if(!isset(self::$instance)) {
            self::$instance = make(self::class);
        }
        return self::$instance;
    }

    public static function get(string $path, $callback) {
        Router::getInstance()->addRoute('get', $path, $callback);
    }

    public static function post(string $path, $callback) {
        Router::getInstance()->addRoute('post', $path, $callback);
    }
    
    public static function put(string $path, $callback) {
        Router::getInstance()->addRoute('put', $path, $callback);
    }
    
    public static function delete(string $path, $callback) {
        Router::getInstance()->addRoute('delete', $path, $callback);
    }
}