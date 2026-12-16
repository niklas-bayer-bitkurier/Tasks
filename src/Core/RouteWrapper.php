<?php

namespace Tasks\Core;

use Exception;
use Tasks\Core\Exceptions\TooManyMiddlewaresOnMethodException;
use Tasks\Core\Exceptions\TooManyMiddlewaresOnRouteException;
use Tasks\Core\Middlewares\MiddlewareDefinition;

/**
 * Represents a wrapper for a route that enables method call concatenation for convenient middleware registration.
 */
readonly class RouteWrapper
{
    /**
     * @var Route Represents the wrapped route.
     */
    public Route $route;
    /**
     * @var string Represents the HTTP method this route wrapper handles.
     */
    public string $method;

    /**
     * Initializes a new instance of the {@see RouteWrapper} class.
     *
     * @param Route $route The wrapped route.
     * @param string $method The HTTP method this route wrapper handles.
     */
    public function __construct(Route $route, string $method)
    {
        $this->route = $route;
        $this->method = $method;
    }

    /**
     * Registers a new middleware for this route.
     *
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return $this The current route.
     * @throws TooManyMiddlewaresOnRouteException If this middleware is already registered for this route.
     */
    public function middleware(MiddlewareDefinition $middleware): RouteWrapper
    {
        $this->route->middleware($middleware);
        return $this;
    }

    /**
     * Registers a new middleware for the specified method.
     *
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return $this The current route.
     * @throws Exception If method does not exist.
     * @throws TooManyMiddlewaresOnMethodException If this middleware is already registered for this method.
     */
    public function middlewareOnMethod(MiddlewareDefinition $middleware): RouteWrapper
    {
        $this->route->middlewareOnMethod($this->method, $middleware);
        return $this;
    }
}