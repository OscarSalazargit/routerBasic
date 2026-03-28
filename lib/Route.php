<?php

namespace lib;

class Route
{

    private static $routes = [];

    public static function get(string $uri, callable $callback)
    {
        $uri = trim($uri, '/');
        self::$routes['GET'][$uri] = $callback;
    }

    public static function post(string $uri, callable $callback)
    {
        $uri = trim($uri, '/');
        self::$routes['POST'][$uri] = $callback;
    }

    public static function dispatch()
    {
        $uri = trim($_SERVER['REQUEST_URI'], '/');
        echo $uri;
        $method = $_SERVER['REQUEST_METHOD'];
        echo "<br>";
        echo $method;
        echo "<br>";
        foreach (self::$routes[$method] as $route => $callback) {
            if ($route == $uri) {
                $callback();
                return;
            }
        }
        echo "404 Not Found";
    }
}
