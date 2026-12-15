<?php

namespace Tasks\Core;

use IteratorAggregate;
use Traversable;

/**
 * Represents a sealable collection of HTTP routes.
 *
 * @implements IteratorAggregate<int, Route>
 */
class RouteList implements IteratorAggregate
{
    private array $routes;
    private bool $isSealed;

    /**
     * Initializes a new instance of the {@see RouteList} class.
     */
    public function __construct()
    {
        $this->routes = [];
        $this->isSealed = false;
    }

    /**
     * Seals the route list, making it unmodifiable.
     *
     * @return void
     */
    public function seal(): void
    {
        $this->isSealed = true;
        foreach ($this->routes as $route)
            $route->seal();
    }

    /**
     * Registers a new route for the route list.
     *
     * @param Route $route The route to register.
     * @return bool True if the route is successfully registered; otherwise, false.
     */
    public function registerRoute(Route $route): bool
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register on sealed route list.");

        if (array_find($this->routes, fn($r) => $r->name === $route->name) !== null)
            return false;

        $this->routes[] = $route;
        return true;
    }

    /**
     * Retrieves the registered route for the specified name.
     *
     * @param string $name The name of the route.
     * @return ?callable The route to retrieve or null of no route with the specified name could be found.
     */
    public function findByName(string $name): ?Route
    {
        if (!$this->isSealed)
            throw new \RuntimeException("Cannot use unsealed route list.");

        return array_find($this->routes, fn($route) => $route->name === $name);
    }

    public function getIterator(): Traversable
    {
        if (!$this->isSealed)
            throw new \RuntimeException("Cannot use unsealed route list.");
        return new \ArrayIterator($this->routes);
    }
}