<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Tasks\Controllers\SessionController;
use Tasks\Core\Router;
use Tasks\Core\Response;
use Tasks\Database\Database;
use Tasks\Controllers\UserController;
use Tasks\Repositories\SessionRepository;
use Tasks\Repositories\UserRepository;
use Tasks\Services\SessionService;
use Tasks\Services\UserService;

$database = new Database(require_once __DIR__ . '/../config/database.php');
$userRepository = new UserRepository($database->getConnection());
$sessionRepository = new SessionRepository($database->getConnection());
$userController = new UserController(new UserService($userRepository));
$sessionController = new SessionController(new SessionService($sessionRepository, $userRepository));
$request = Tasks\Core\Request::fromGlobals($sessionRepository);
$router = new Router();

register_routes($router, $userController, $sessionController);

try {
    $tok = $request->session;
    $response = $router->dispatch($request);
    $response->headers[] = "Content-Type: application/json; charset=UTF-8";
    $response->body[] = $tok;
    $response->send();
    exit;
} catch (\Tasks\Core\Exceptions\MethodNotAllowedException|\Tasks\Core\Exceptions\NotFoundException $e) {
    $response = new Response(get_class($e), $e instanceof \Tasks\Core\Exceptions\NotFoundException ? 404 : 405);
    $response->body = [$e->getMessage()];
    $response->headers = ["Content-Type: application/json; charset=UTF-8"];
    $response->send();
    exit;
}

function register_routes(Router $router, UserController $userController, SessionController $sessionController): void
{
    try {
        $router->get('/', function ($request) {
            return new Response("GET on endpoint /", 200);
        });

        $router->get('/users', function ($request) use ($userController) {
            if (empty($request->params)) {
                return $userController->getAll($request);
            }
            return $userController->getById($request);
        });

        $router->get('/login', function ($request) use ($sessionController) {
            return $sessionController->getLoginStatus($request);
        });
        $router->post('/login', function ($request) use ($sessionController) {
            return $sessionController->login($request);
        });
        $router->post('/signup', function ($request) use ($sessionController) {
            return $sessionController->signup($request);
        });
        $router->get('/logout', function ($request) use ($sessionController) {
            return $sessionController->getLoginStatus($request);
        });
        $router->post('/logout', function ($request) use ($sessionController) {
            return $sessionController->logout($request);
        });
    } catch (\Tasks\Core\Exceptions\TooManyMethodsOnRouteException $e) {
        $response = new Response(get_class($e), 500);
        $response->body = [$e->getMessage()];
        $response->headers = ["Content-Type: application/json; charset=UTF-8"];
        $response->send();
        exit;
    }
}