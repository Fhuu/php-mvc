<?php
declare(strict_types=1);
namespace App;

// require_once __DIR__.'/Routes.php';

use ISingleton;


class Router implements ISingleton {
    // private Routes $routes;
    public static array $routes;

    public function __construct() {
        self::$routes = [
            'get' => [],
            'post' => [],
            'put' => [],
            'delete' => []
        ];
    }

    private static function addRoute(string $method, string $path, $callback) {
        // echo 'Adding Route: '.$path.PHP_EOL;
        $pathregex = '#^'. preg_replace('/\{([^}]+)\}/', '([^\/]+)', $path).'$#';
        // echo $pathregex;
        // preg_match_all($pathregex, $path, $matches);
        // foreach($matches as $match) {
        //     echo implode(',', $match);
        // }
        // echo implode(',', $matches);
        self::$routes[$method][$pathregex] = $callback;
    }

    public static function get(string $path, $callback) {
        self::addRoute('get', $path, $callback);
    }

    public static function post(string $path, $callback) {
        self::addRoute('post', $path, $callback);
    }
    
    public static function put(string $path, $callback) {
        self::addRoute('put', $path, $callback);
    }
    
    public static function delete(string $path, $callback) {
        self::addRoute('delete', $path, $callback);
    }

    public function process() {
        $endpoints = self::$routes[strtolower($_SERVER['REQUEST_METHOD'])];
        foreach($endpoints as $endpoint => $callback) {
            preg_match($endpoint, $_SERVER['REQUEST_URI'], $match);
            $match = array_slice($match, 1);
            if($match) {
                if(is_callable($callback)) {
                    call_user_func_array($callback, $match);
                    return;
                }

                if(is_array($callback)) {
                    $class = make($callback[0]);
                    call_user_func_array([$class, $callback[1]], $match);
                    return;
                }
            }
        }

        http_response_code(404);
        return 'Error 404, Resource not found';
    }
}