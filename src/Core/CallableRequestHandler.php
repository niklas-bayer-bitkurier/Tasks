<?php

namespace Tasks\Core;

readonly class CallableRequestHandler implements RequestHandler
{
    private \Closure $handler;

    public function __construct(callable $callback)
    {
        $this->handler = $callback(...);
    }

    public function handle(Request $request): Response
    {
        return ($this->handler)($request);
    }
}