<?php

namespace Tasks\Core;

/**
 * Represents an encapsulated callable that is executed when a HTTP method is addressed.
 *
 * @implements RequestHandler
 */
readonly class MethodHandler implements RequestHandler
{
    private \Closure $handler;

    /**
     * Initializes a new instance of the {@see MethodHandler} class.
     *
     * @param callable $callback The encapsulated callable.
     */
    public function __construct(callable $callback)
    {
        $this->handler = $callback(...);
    }

    public function handle(Request $request): Response
    {
        return ($this->handler)($request);
    }
}