<?php

namespace Tasks\Core;

readonly class RouterMatchResult
{
    public Route $route;
    public array $middlewares;
    public RequestHandler $handler;

    public function __construct(Route $route, array $middlewares, ?RequestHandler $handler)
    {
        $this->route = $route;
        $this->middlewares = $middlewares;
        $this->handler = $handler;
    }
}