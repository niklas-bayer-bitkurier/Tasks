<?php

namespace Tasks\Core;

use Tasks\Core\Exceptions\MethodNotAllowedException;
use Tasks\Core\Exceptions\NotFoundException;
use Tasks\Core\Exceptions\TooManyMethodsOnRouteException;

/**
 * Represents a simple table-based router.
 */
class Router
{
    /** @var array<string, array<string, callable(Request): Response>> */
    private array $routes;

    /**
     * Initializes a new instance of the {@see Router} class.
     */
    public function __construct()
    {
        $this->routes = /** @var array<string, array<string, callable(Request): Response>> */
            [];
    }

    /**
     * Registers a new GET route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     *
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function get(string $path, callable $handler): void
    {
        if (isset($this->routes[$path]['GET']))
            throw new TooManyMethodsOnRouteException($path, 'GET');

        $this->routes[$path]['GET'] = $handler;
    }

    /**
     * Registers a new POST route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     *
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function post(string $path, callable $handler): void
    {
        if (isset($this->routes[$path]['POST']))
            throw new TooManyMethodsOnRouteException($path, 'POST');

        $this->routes[$path]['POST'] = $handler;
    }

    /**
     * Registers a new PATCH route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     *
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function patch(string $path, callable $handler): void
    {
        if (isset($this->routes[$path]['PATCH']))
            throw new TooManyMethodsOnRouteException($path, 'PATCH');

        $this->routes[$path]['PATCH'] = $handler;
    }

    /**
     * Registers a new DELETE route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     *
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function delete(string $path, callable $handler): void
    {
        if (isset($this->routes[$path]['DELETE']))
            throw new TooManyMethodsOnRouteException($path, 'DELETE');

        $this->routes[$path]['DELETE'] = $handler;
    }

    /**
     * Dispatches the given request to the corresponding handler.
     *
     * The handler is resolved based on the request's HTTP method and path.
     *
     * @param Request $request The request to dispatch.
     *
     * @return Response The response returned by the handler.
     *
     * @throws NotFoundException If no route matches the request path.
     * @throws MethodNotAllowedException If the request method is not supported by the matched route.
     */
    public function dispatch(Request $request): Response
    {
        /** @var callable(Request): Response $handler */
        $handler = self::match($request->path, $request->method);
        return $handler($request);
    }

    /**
     * Retrieves the registered handler for the specified path and method.
     *
     * @param string $path The path that is requested.
     * @param string $method The HTTP method that is requested.
     * @return callable(Request): Response The handler that is responsible for invoking the corresponding controller.
     * @throws NotFoundException If no route matches the request path.
     * @throws MethodNotAllowedException If the request method is not supported by the matched route.
     */
    private function match(string $path, string $method): callable {
        /** @var array<string, callable(Request): Response> $route */
        $route = $this->routes[$path] ?? throw new NotFoundException($path);
        return $route[$method] ?? throw new MethodNotAllowedException($path, $method);
    }
}