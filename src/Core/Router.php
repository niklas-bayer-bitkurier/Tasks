<?php

namespace Tasks\Core;

use Tasks\Core\Exceptions\MethodNotAllowedException;
use Tasks\Core\Exceptions\NotFoundException;

/**
 * Represents a simple table-based router.
 */
class Router
{
    private Route $rootRoute;

    /**
     * Initializes a new instance of the {@see Router} class.
     */
    public function __construct(Route $root)
    {
        $this->rootRoute = $root;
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
        $match = self::match($request->path, $request->method);
        $handler = $match->handler;
        $pipeline = RequestHandlerPipeline::build($match->middlewares);
        return $pipeline->handle($request, $handler);
    }

    /**
     * Retrieves the registered handler for the specified path and method.
     *
     * @param string $path The path that is requested.
     * @param string $method The HTTP method that is requested.
     * @return RouterMatchResult The handler that is responsible for invoking the corresponding controller.
     * @throws NotFoundException If no route matches the request path.
     * @throws MethodNotAllowedException If the request method is not supported by the matched route.
     */
    private function match(string $path, string $method): RouterMatchResult {
        $route = $this->matchRoute($path, $this->rootRoute) ?? throw new NotFoundException($path);
        $handler = $route->methods->getMethod($method) ?? throw new MethodNotAllowedException($path, $method);
        $middlewares = $this->retrieveMiddlewares($route, $method);
        return new RouterMatchResult($route, $middlewares, $handler);
    }

    /**
     * Retrieves the (sub-)route for the specified path.
     *
     * @param string $path The path of the route.
     * @param Route $root The root route for all routes.
     * @return Route|null An object representing the matches (sub-)route or null if no route with the specified path was found.
     */
    private function matchRoute(string $path, Route $root): ?Route
    {
        if ($root->path === $path)
                return $root;

        foreach ($root->children as $child) {
            $matchedRoute = $this->matchRoute(
                $path,
                $child
            );

            if ($matchedRoute !== null)
                return $matchedRoute;
        }

        return null;
    }

    private function retrieveMiddlewares(Route $route, string $method): array
    {
        $parentMiddlewares = [];

        while (($route = $route->parent) !== null) {
            $parentMiddlewares = [
                ...$route->middlewares->get(),
                ...$parentMiddlewares
            ];
        }

        return [
            ...$parentMiddlewares,
            ...$route->middlewares->get(),
            ...$route->methods->getMiddlewares($method)
        ];
    }
}