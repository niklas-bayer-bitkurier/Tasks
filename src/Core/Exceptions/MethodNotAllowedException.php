<?php

namespace Tasks\Core\Exceptions;

use Exception;

/**
 * Represents an exception thrown when a request is dispatched to a route that doesn't allow the applied method.
 */
class MethodNotAllowedException extends Exception
{
    /**
     * Initializes a new instance of the {@see MethodNotAllowedException} class.
     *
     * @param string $path The path of the route which was attempted to access.
     * @param string $method The method used to attempt to access {@see $path}.
     */
    public function __construct(string $path, string $method)
    {
        parent::__construct("Method {$method} is not allowed for route '{$path}'.}");
    }
}