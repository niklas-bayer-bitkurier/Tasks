<?php

namespace Tasks\Core\Middlewares;

use RuntimeException;

/**
 * Represents a collection of middleware definitions.
 */
class MiddlewareCollection
{
    /** @var MiddlewareDefinition[] */
    private array $middlewares = [];
    private bool $isSealed;

    /**
     * Initializes a new instance of the {@see MiddlewareCollection} class.
     */
    public function __construct() {
        $this->isSealed = false;
    }

    /**
     * Seals the method list, making it unmodifiable.
     *
     * @return void
     */
    public function seal(): void
    {
        $this->isSealed = true;
    }

    /**
     * Registers a new middleware.
     *
     * @param MiddlewareDefinition $middleware The middleware to register.
     * @return bool True if the middleware is successfully registered; otherwise, false.
     * @throws RuntimeException If the collection is already sealed.
     */
    public function registerMiddleware(MiddlewareDefinition $middleware): bool
    {
        if ($this->isSealed)
            throw new RuntimeException("Cannot add on sealed middleware collection.");

        $this->middlewares[] = $middleware;
        return true;
    }

    /**
     * Retrieves the registered middlewares.
     *
     * @return MiddlewareDefinition[] An array containing the registered middlewares.
     */
    public function get(): array
    {
        return $this->middlewares;
    }
}