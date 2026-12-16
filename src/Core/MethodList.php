<?php

namespace Tasks\Core;

use IteratorAggregate;
use Tasks\Core\Middlewares\MiddlewareDefinition;
use Traversable;

/**
 * Represents a sealable collection of HTTP methods.
 *
 * @implements IteratorAggregate<string, callable>
 */
class MethodList implements IteratorAggregate
{
    /** @var array<string, MethodDefinition> */
    private array $methods = [];
    private bool $isSealed;

    /**
     * Initializes a new instance of the {@see MethodList} class.
     */
    public function __construct()
    {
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
        foreach ($this->methods as $method)
            $method->middlewares->seal();
    }

    /**
     * Registers a new method for the method list.
     *
     * @param string $methodName The name of the method.
     * @param callable $handler The handler associated with this method.
     * @return bool True if the method is successfully registered; otherwise, false.
     */
    public function registerMethod(string $methodName, callable $handler): bool
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register on sealed method list.");

        if (isset($this->methods[$methodName]))
            return false;

        $this->methods[$methodName] = new MethodDefinition($handler);
        return true;
    }

    /**
     * Registers a new middleware for the specified method.
     *
     * @param string $methodName The name of the method to register for.
     * @param MiddlewareDefinition $middleware The middleware to be registered.
     * @return bool True if the middleware is registered successfully; otherwise, false.
     */
    public function registerMiddleware(string $methodName, MiddlewareDefinition $middleware): bool
    {
        if ($this->isSealed)
            throw new \RuntimeException("Cannot register on sealed method list.");

        if (!isset($this->methods[$methodName]))
            return false;

        return $this->methods[$methodName]->registerMiddleware($middleware);
    }

    /**
     * Retrieves the registered handler of the specified method.
     *
     * @param string $methodName The name of the method.
     * @return ?RequestHandler An object representing the HTTP method handler or null if the method could not be found.
     */
    public function getMethod(string $methodName): ?RequestHandler
    {
        if (!$this->isSealed)
            throw new \RuntimeException("Cannot use unsealed method list.");

        return $this->methods[$methodName]->handler ?? null;
    }

    /**
     * Retrieves the registered middlewares for the specified method.
     *
     * @param string $method The name of the method.
     * @return ?array<string, MethodDefinition> An array containing the registered middleware definitions.
     */
    public function getMiddlewares(string $method): ?array
    {
        return $this->methods[$method]->middlewares->get() ?? throw new \RuntimeException("Method not registered.");
    }

    public function getIterator(): Traversable
    {
        return new \ArrayIterator($this->methods);
    }
}