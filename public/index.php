<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Tasks\Core\Router;
use Tasks\Core\Response;
use Tasks\Database\Database;

$database = new Database(require_once __DIR__ . '/../config/database.php');
$request = Tasks\Core\Request::fromGlobals();
$router = new Router();

register_routes($router);

try {
    $response = $router->dispatch($request);
    $response->send();
} catch (\Tasks\Core\Exceptions\MethodNotAllowedException|\Tasks\Core\Exceptions\NotFoundException $e) {
    $response = new Response(get_class($e), 404);
    $response->body = [$e->getMessage()];
    $response->headers = ["Content-Type: application/json; charset=UTF-8"];
    $response->send();
    exit;
}

function register_routes(Router $router): void
{
    try {
        $router->get('/', function ($request) {
            $response = new Response("GET on endpoint /", 200);
            $response->headers = ["Content-Type: application/json; charset=UTF-8"];
            return $response;
        });
    } catch (\Tasks\Core\Exceptions\TooManyMethodsOnRouteException $e) {
        $response = new Response(get_class($e), 500);
        $response->body = [$e->getMessage()];
        $response->headers = ["Content-Type: application/json; charset=UTF-8"];
        $response->send();
        exit;
    }
}