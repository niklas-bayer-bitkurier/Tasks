<?php

namespace Tasks\Core;

use Tasks\Core\Middlewares\Middleware;
use Tasks\Core\Middlewares\MiddlewareDefinition;
use Tasks\Core\Middlewares\MiddlewareHandler;

class RequestHandlerPipeline
{
    /**
     * @var RequestHandler[]
     */
    private array $handlers;

    /**
     * @param array<Middleware> $middlewares
     */
    private function __construct(array $middlewares)
    {
        $this->handlers = $middlewares;
    }

    /**
     * @param MiddlewareDefinition[] $middlewareDefinitions
     * @return RequestHandlerPipeline
     */
    public static function build(array $middlewareDefinitions): RequestHandlerPipeline
    {
        $middlewares = [];
        foreach ($middlewareDefinitions as $definition) {
            $middleware = new $definition->class(...$definition->args);
            $middlewares[] = $middleware;
        }
        return new RequestHandlerPipeline($middlewares);
    }

    public function handle(Request $request, RequestHandler $handler): Response
    {
        $next = $handler;

        foreach (array_reverse($this->handlers) as $middleware) {
            $next = new MiddlewareHandler($middleware, $next);
        }

        return $next->handle($request);
    }
}