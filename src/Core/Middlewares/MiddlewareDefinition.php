<?php

namespace Tasks\Core\Middlewares;

readonly class MiddlewareDefinition
{
    /**
     * @var string
     */
    public string $class;
    /**
     * @var array
     */
    public array $args;

    /**
     * @param string $class
     * @param mixed ...$args
     */
    public function __construct(string $class, ...$args)
    {
        if (!is_subclass_of($class, Middleware::class))
            throw new \RuntimeException("Middleware '{$class}' must implement " . Middleware::class);
        $this->class = $class;
        $this->args = $args;
    }
}