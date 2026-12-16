<?php

namespace Tasks\Core;

use Exception;
use Tasks\Core\Exceptions\MethodNotAllowedException;
use Tasks\Core\Exceptions\TooManyMiddlewaresOnMethodException;
use Tasks\Core\Exceptions\TooManyMiddlewaresOnRouteException;
use Tasks\Core\Middlewares\MiddlewareCollection;
use Tasks\Core\Middlewares\MiddlewareDefinition;

/**
 * Represents a HTTP route.
 */
class Route
{
    /**
     * @var string The name of the route.
     */
    public readonly string $name;
    /**
     * @var string The path of the route.
     */
    public readonly string $path;
    /**
     * @var MethodList The methods registered for the route.
     */
    public MethodList $methods;
    /**
     * @var RouteList The subroutes of the route.
     */
    public RouteList $children;
    public bool $isSealed;
    /**
     * @var MiddlewareCollection Represents the collection of middleware definition registered for this route.
     */
    public MiddlewareCollection $middlewares;
    /**
     * @var ?Route Represents the parent route of this route.
     */
    public readonly ?Route $parent;

    /**
     * Initializes a new instance of the {@see Route} class.
     *
     * @param string $path The path of the route.
     * @param ?Route $parent The parent of this root or null of no parent exists (for the root route).
     */
    public function __construct(string $path, ?Route $parent)
    {
        $this->name = self::extractName($path);
        $this->path = $path;
        $this->methods = new MethodList();
        $this->children = new RouteList();
        $this->isSealed = false;
        $this->middlewares = new MiddlewareCollection();
        $this->parent = $parent;
    }

    /**
     * Seals the route, making it unmodifiable.
     *
     * @return void
     */
    public function seal(): void
    {
        $this->isSealed = true;
        $this->methods->seal();
        $this->children->seal();
    }

    /**
     * Registers a new middleware for this route.
     *
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return $this The current route.
     * @throws TooManyMiddlewaresOnRouteException If this middleware is already registered for this route.
     */
    public function middleware(MiddlewareDefinition $middleware): Route
    {
        if (!$this->middlewares->registerMiddleware($middleware))
            throw new TooManyMiddlewaresOnRouteException($this->path, $middleware);
        return $this;
    }

    /**
     * Registers a new middleware for the specified method.
     *
     * @param string $method The name of the method to register for.
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return $this The current route.
     * @throws Exception If method does not exist.
     * @throws TooManyMiddlewaresOnMethodException If this middleware is already registered for this method.
     */
    public function middlewareOnMethod(string $method, MiddlewareDefinition $middleware): Route
    {
        if ($this->methods->getMethod($method) === null)
            throw new \Exception("Cannot register middleware on a non-existing method");
        if (!$this->methods->registerMiddleware($method, $middleware))
            throw new TooManyMiddlewaresOnMethodException($this->path, $method, $middleware);
        return $this;
    }

    /**
     * Retrieves the middlewares registered for this route.
     *
     * This contains this route's parent's middlewares, this route's middlewares, and middlewares registered for the specified method.
     *
     * @param string $method The method to retrieve the method middleware from.
     * @return MiddlewareDefinition[] An array containing all middleware definitions.
     */
    public function retrieveMiddlewares(string $method): array
    {
        $parentMiddlewares = [];
        $route = $this->parent;

        while ($route !== null) {
            $parentMiddlewares = [
                ...$route->middlewares->get(),
                ...$parentMiddlewares
            ];
            $route = $route->parent;
        }

        return [
            ...$parentMiddlewares,
            ...$this->middlewares->get(),
            ...$this->methods->getMiddlewares($method)
        ];
    }

    /**
     * Retrieves the name of the specified path which is the last segment of the path or '/' for root paths.
     *
     * @param string $path The path to retrieve its name from.
     * @return string A string representing the name of the path.
     */
    private static function extractName(string $path): string
    {
        $array = explode('/', $path);
        $end = end($array);
        return $end === '' ? '/' : $end;
    }
}