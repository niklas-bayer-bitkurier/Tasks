<?php

namespace Tasks\Core\Exceptions;

use Exception;
use Tasks\Core\Middlewares\MiddlewareDefinition;

/**
 * Represents an exception thrown when a middleware is registered more than once for the same method.
 */
class TooManyMiddlewaresOnMethodException extends Exception
{
    /**
     * Initializes a new instance of the {@see TooManyMethodsOnRouteException} class.
     *
     * @param string $path The path of the route for which {@see $method} is already registered.
     * @param MiddlewareDefinition $middleware The method whose registration was attempted.
     */
    public function __construct(string $path, string $method, MiddlewareDefinition $middleware)
    {
        parent::__construct("Middleware '{$middleware->class}' on route {$path} is already registered for method '{$method}'.");
    }
}