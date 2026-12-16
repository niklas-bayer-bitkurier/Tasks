<?php

namespace Tasks\Core;

use Tasks\Core\Middlewares\MiddlewareCollection;
use Tasks\Core\Middlewares\MiddlewareDefinition;

readonly class MethodDefinition
{
    public RequestHandler $handler;
    public MiddlewareCollection $middlewares;
    public bool $isSealed;

    public function __construct(callable $handler)
    {
        $this->handler = new CallableRequestHandler($handler);
        $this->middlewares = new MiddlewareCollection();
        $this->isSealed = false;
    }

    public function registerMiddleware(MiddlewareDefinition $middleware): bool
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register on sealed method list.");

        return $this->middlewares->registerMiddleware($middleware);
    }
}