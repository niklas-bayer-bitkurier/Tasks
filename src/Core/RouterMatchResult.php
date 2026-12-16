<?php

namespace Tasks\Core;

use Tasks\Core\Middlewares\MiddlewareDefinition;

/**
 * Represents the result of the router match function.
 */
readonly class RouterMatchResult
{
    /**
     * @var Route Represents the route that is matched.
     */
    public Route $route;
    /**
     * @var MiddlewareDefinition[] Represents the middlewares that are affecting this route.
     */
    public array $middlewares;
    /**
     * @var RequestHandler Represents the HTTP request handler that is executed after the middlewares.
     */
    public RequestHandler $handler;

    /**
     * Initializes a new instance of the {@see RouterMatchResult} class.
     *
     * @param Route $route The route that is matched.
     * @param array $middlewares The middlewares that are affecting this route.
     * @param RequestHandler $handler The HTTP request handler that is executed after the middlewares.
     */
    public function __construct(Route $route, array $middlewares, RequestHandler $handler)
    {
        $this->route = $route;
        $this->middlewares = $middlewares;
        $this->handler = $handler;
    }
}