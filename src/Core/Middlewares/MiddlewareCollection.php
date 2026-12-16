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

        if(!is_subclass_of($middleware->class, Middleware::class))
            throw new \RuntimeException("Middleware '{$middleware->class}' must implement " . Middleware::class);

        if (in_array($middleware, $this->middlewares, true))
            return false;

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