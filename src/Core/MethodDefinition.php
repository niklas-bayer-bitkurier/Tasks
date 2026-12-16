<?php

namespace Tasks\Core;

use RuntimeException;
use Tasks\Core\Middlewares\MiddlewareCollection;
use Tasks\Core\Middlewares\MiddlewareDefinition;

/**
 * Represents the definition of a HTTP method.
 */
readonly class MethodDefinition
{
    /**
     * @var MethodHandler Represents the handler
     */
    public MethodHandler $handler;
    /**
     * @var MiddlewareCollection Represents the collection of middlewares registered for this method.
     */
    public MiddlewareCollection $middlewares;
    private bool $isSealed;

    /**
     * Initializes a new instance of the {@see MethodDefinition} class.
     *
     * @param callable $handler A callable that is executed when this method is addressed. This callable should be responsible to run the controller for this method.
     */
    public function __construct(callable $handler)
    {
        $this->handler = new MethodHandler($handler);
        $this->middlewares = new MiddlewareCollection();
        $this->isSealed = false;
    }

    /**
     * Registers a new middleware for this method.
     *
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return bool True if the middleware is successfully registered; otherwise, false.
     * @throws RuntimeException If the method definition is already sealed.
     */
    public function registerMiddleware(MiddlewareDefinition $middleware): bool
    {
        if ($this->isSealed)
            throw new RuntimeException("Cannot register on sealed method list.");

        return $this->middlewares->registerMiddleware($middleware);
    }
}