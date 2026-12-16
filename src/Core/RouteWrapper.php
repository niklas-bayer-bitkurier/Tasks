<?php

namespace Tasks\Core;

use Tasks\Core\Middlewares\MiddlewareDefinition;

readonly class RouteWrapper
{
    public Route $route;
    public string $method;

    public function __construct(Route $route, string $method)
    {
        $this->route = $route;
        $this->method = $method;
    }

    public function middleware(MiddlewareDefinition $middleware): RouteWrapper
    {
        $this->route->middleware($middleware);
        return $this;
    }

    public function middlewareOnMethod(MiddlewareDefinition $middleware): RouteWrapper
    {
        $this->route->middlewareOnMethod($this->method, $middleware);
        return $this;
    }
}