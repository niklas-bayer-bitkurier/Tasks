<?php

namespace Tasks\Core\Exceptions;

use Exception;

/**
 * Represents an exception thrown when a request is dispatched to a non-existing route.
 */
class NotFoundException extends Exception
{
    /**
     * Initializes a new instance of the {@see NotFoundException} class.
     *
     * @param string $path The path of the route which was attempted to access.
     */
    public function __construct(string $path)
    {
        parent::__construct("No method has been registered for route {$path}.");
    }
}