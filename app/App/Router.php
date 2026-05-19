<?php

namespace Kuncoro\FuzzyLogicNilai\App;

class Router
{
    private static array $routes = [];

    public static function add(string $method, string $path, object $controller, string $function)
    {
        self::$routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'function' => $function,
        ];
    }

    public static function run()
    {
        $path = '/';

        if (isset($_SERVER['PATH_INFO'])) {
            $path = $_SERVER['PATH_INFO'];
        }

        $method = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes as $route) {
            $pattern = '#^' . $route['path'] . '$#';

            if (preg_match($pattern, $path, $variables) && $method === $route['method']) {
                $controller = $route['controller'];

                $function = $route['function'];

                array_shift($variables);

                call_user_func_array([$controller, $function], $variables);

                return;
            }
        }

        http_response_code(404);

        echo 'PAGE NOT FOUND';
    }
}
