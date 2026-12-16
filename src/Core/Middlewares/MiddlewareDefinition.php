<?php

namespace Tasks\Core\Middlewares;

/**
 * Represents a definition of an arbitrary middleware implementation.
 */
readonly class MiddlewareDefinition
{
    /**
     * @var string Represents the name of the concrete middleware class this definition describes.
     */
    public string $class;
    /**
     * @var array Represents the constructor arguments of the concrete middleware class this definition describes.
     */
    public array $args;

    /**
     * Initializes a new instance of the {@see MiddlewareDefinition} class.
     *
     * @param string $class The name of the concrete middleware class this definition describes.
     * @param mixed ...$args The constructor arguments of the concrete middleware class this definition describes.
     */
    public function __construct(string $class, ...$args)
    {
        if (!is_subclass_of($class, Middleware::class))
            throw new \RuntimeException("Middleware '{$class}' must implement " . Middleware::class);
        $this->class = $class;
        $this->args = $args;
    }
}