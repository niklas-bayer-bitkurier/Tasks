<?php

namespace Tasks\Core\Exceptions;

use Exception;
use Tasks\Core\Middlewares\MiddlewareDefinition;

class TooManyMiddlewaresOnRouteException extends Exception
{
    /**
     * Initializes a new instance of the {@see TooManyMiddlewaresOnRouteException} class.
     *
     * @param string $path The path of the route for which {@see $method} is already registered.
     * @param MiddlewareDefinition $middleware The method whose registration was attempted.
     */
    public function __construct(string $path, MiddlewareDefinition $middleware)
    {
        parent::__construct("Middleware '{$middleware->class}' is already registered for route '{$path}'.");
    }
}