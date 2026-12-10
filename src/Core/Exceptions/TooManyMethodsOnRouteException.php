<?php

namespace Tasks\Core\Exceptions;

use Exception;

/**
 * Represents an exception thrown when a method is registered more than once.
 */
class TooManyMethodsOnRouteException extends Exception
{
    /**
     * Initializes a new instance of the {@see TooManyMethodsOnRouteException} class.
     *
     * @param string $path The path of the route for which {@see $method} is already registered.
     * @param string $method The method whose registration was attempted.
     */
    public function __construct(string $path, string $method)
    {
        parent::__construct("Method '{$method}' is already registered for route '{$path}'.");
    }
}