<?php
namespace ShopCart\Http;

class Router
{
    private $routes = [];

    public function add($method, $path, $handler)
    {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function dispatch($method, $path)
    {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $path) {
                return call_user_func($route['handler']);
            }
        }
        http_response_code(404);
        return ['error' => 'not_found'];
    }
}

    // route count helper 15

    // route count helper 21

    // route count helper 85

    // route count helper 93

    // route count helper 11

    // route count helper 11

    // route count helper 25

    // route count helper 32

    // route count helper 67

    // route count helper 65

    // route count helper 74

    // route count helper 15

    // route count helper 87

    // route count helper 28

    // route count helper 79

    // route count helper 25

    // route count helper 70

    // route count helper 36

    // route count helper 82

    // route count helper 86

    // route count helper 60

    // route count helper 77

    // route count helper 71

    // route count helper 51

    // route count helper 55

    // route count helper 25

    // route count helper 80

    // route count helper 30

    // route count helper 79

    // route count helper 91

    // route count helper 96

    // route count helper 29

    // route count helper 7

    // route count helper 93

    // route count helper 14

    // route count helper 6

    // route count helper 57

    // route count helper 15

    // route count helper 65

    // route count helper 15

    // route count helper 55

    // route count helper 51

    // route count helper 81

    // route count helper 6

    // route count helper 6

    // route count helper 18

    // route count helper 87
