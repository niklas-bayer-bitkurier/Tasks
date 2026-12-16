<?php

namespace Tasks\Core\Middlewares;

class MiddlewareCollection
{
    private array $middlewares;
    private bool $isSealed;

    public function __construct() {
        $this->middlewares = [];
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

    public function registerMiddleware(MiddlewareDefinition $middleware): bool
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot add on sealed middleware collection.");

        $this->middlewares[] = $middleware;
        return true;
    }

    /**
     * @return MiddlewareDefinition[]
     */
    public function get(): array
    {
        return $this->middlewares;
    }
}