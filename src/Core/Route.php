<?php

namespace Tasks\Core;

use Tasks\Core\Exceptions\TooManyMethodsOnMethodException;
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
    public MiddlewareCollection $middlewares;
    public readonly ?Route $parent;

    /**
     * Initializes a new instance of the {@see Route} class.
     *
     * @param string $path The path of the route.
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

    public function middleware(MiddlewareDefinition $middleware): Route
    {
        if (!$this->middlewares->registerMiddleware($middleware))
            throw new TooManyMiddlewaresOnRouteException($this->path, $middleware);
        return $this;
    }

    public function middlewareOnMethod(string $method, MiddlewareDefinition $middleware): Route
    {
        if (!$this->methods->registerMiddleware($method, $middleware))
            throw new TooManyMethodsOnMethodException($this->path, $method, $middleware);
        return $this;
    }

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