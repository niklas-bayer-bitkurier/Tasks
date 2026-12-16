<?php

namespace Tasks\Core;

use Tasks\Core\Exceptions\TooManyMethodsOnRouteException;

/**
 * Represents a builder for route hierarchies.
 */
class RouteHierarchyBuilder
{
    private Route $root;
    private bool $isSealed;

    /**
     * Initializes a new instance of the {@see RouteHierarchyBuilder} class.
     */
    public function __construct()
    {
        $this->root = new Route('/', null);
        $this->isSealed = false;
    }

    /**
     * Builds the route hierarchy.
     *
     * @return Route A route object that represents the root route, containing all registered subroutes.
     */
    public function build(): Route
    {
        if ($this->isSealed)
            throw new \LogicException("Route list builder may only be built once.");
        $this->root->seal();
        $this->isSealed = true;
        return $this->root;
    }

    /**
     * Registers a new GET route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     * @return RouteWrapper An object that allows method call concatenation for convenient middleware registration for this route.
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function get(string $path, callable $handler): RouteWrapper
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register GET on sealed route list builder.");
        if ($path === '')
            throw new \RuntimeException('Path cannot be empty');

        $route = $this->matryoshkify($path);
        if (!$route->methods->registerMethod('GET', $handler))
            throw new TooManyMethodsOnRouteException($path, 'GET');
        return new RouteWrapper($route, "GET");
    }

    /**
     * Registers a new POST route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     * @return RouteWrapper An object that allows method call concatenation for convenient middleware registration for this route.
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function post(string $path, callable $handler): RouteWrapper
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register POST on sealed route list builder.");

        if ($path === '')
            throw new \RuntimeException('Path cannot be empty');

        $route = $this->matryoshkify($path);
        if (!$route->methods->registerMethod('POST', $handler))
            throw new TooManyMethodsOnRouteException($path, 'POST');
        return new RouteWrapper($route, "POST");
    }

    /**
     * Registers a new PATCH route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     * @return RouteWrapper An object that allows method call concatenation for convenient middleware registration for this route.
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function patch(string $path, callable $handler): RouteWrapper
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register PATCH on sealed route list builder.");

        if ($path === '')
            throw new \RuntimeException('Path cannot be empty');

        $route = $this->matryoshkify($path);
        if (!$route->methods->registerMethod('PATCH', $handler))
            throw new TooManyMethodsOnRouteException($path, 'PATCH');
        return new RouteWrapper($route, "PATCH");
    }

    /**
     * Registers a new DELETE route for the specified path.
     *
     * @param string $path The path of the route.
     * @param callable(Request): Response $handler The handler to execute when the route is accessed.
     * @return RouteWrapper An object that allows method call concatenation for convenient middleware registration for this route.
     * @throws TooManyMethodsOnRouteException If the request method is already registered for the specified route.
     */
    public function delete(string $path, callable $handler): RouteWrapper
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register DELETE on sealed route list builder.");

        if ($path === '')
            throw new \RuntimeException('Path cannot be empty');

        $route = $this->matryoshkify($path);
        if (!$route->methods->registerMethod('DELETE', $handler))
            throw new TooManyMethodsOnRouteException($path, 'DELETE');
        return new RouteWrapper($route, "DELETE");
    }

    /**
     * Nests the subpaths of the specified path as route object.
     *
     * Registers new routes if a route is not found, but uses existing routes if matches occur, preventing duplicate routes.
     *
     * @param string $path The path of the route to create.
     * @return Route The created route representing the path's corresponding head inside the route hierarchy.
     */
    private function matryoshkify(string $path): Route
    {
        $parentNames = explode("/", $path);
        if (count($parentNames) > 0 && $parentNames[0] === '') {
            array_splice($parentNames, 0, 1);
        }
        return $this->matryoshkify_intern($parentNames, 0, $this->root);
    }

    /**
     * Nests the subpaths of the specified path as route object.
     *
     * Helper method for {@see matryoshkify()}.
     *
     * @param array $parentNames An array containing the names of the underlying routes.
     * @param int $index The current recursion depth.
     * @param Route $root The current root route.
     * @return Route The created route representing the path's corresponding head inside the route hierarchy.
     */
    private function matryoshkify_intern(array $parentNames, int $index, Route &$root): Route
    {
        $parentName = $parentNames[$index];

        if (!isset($parentName))
            throw new \RuntimeException("Current parameter name was unexpectedly unset.");

        if ($parentName === '')
            return $root;

        $route = $root->children->findByName($parentName);
        $nextIndex = $index + 1;

        if ($route === null) {
            $route = new Route('/' . implode('/', array_slice($parentNames, 0, $nextIndex)), $root);
            $root->children->registerRoute($route);
        }

        if ($nextIndex >= count($parentNames))
            return $route;

        return $this->matryoshkify_intern($parentNames, $nextIndex, $route);
    }
}