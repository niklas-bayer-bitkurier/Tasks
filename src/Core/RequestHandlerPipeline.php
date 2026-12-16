<?php

namespace Tasks\Core;

use Tasks\Core\Middlewares\Middleware;
use Tasks\Core\Middlewares\MiddlewareDefinition;
use Tasks\Core\Middlewares\MiddlewareHandler;

/**
 * Represents a pipeline of HTTP request handlers each request must go through.
 */
class RequestHandlerPipeline
{
    /** @var Middleware[] */
    private array $middlewares;

    /**
     * Initializes a new instance of the {@see RequestHandlerPipeline} class.
     *
     * @param Middleware[] $middlewares The middlewares this pipeline consists of.
     */
    private function __construct(array $middlewares)
    {
        $this->middlewares = $middlewares;
    }

    /**
     * Build a new {@see RequestHandlerPipeline} from the specified middleware definitions.
     *
     * @param MiddlewareDefinition[] $middlewareDefinitions The middleware definitions.
     * @return RequestHandlerPipeline An object representing the newly created request handler pipeline.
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

    /**
     * Handles the specified request by letting it pass each registered middleware, finally executing the specified handler.
     *
     * @param Request $request The incoming request.
     * @param RequestHandler $handler A HTTP request handler that marks the end of this pipeline, which generally the HTTP method handler.
     * @return Response An object representing HTTP response which contains the result of the whole pipeline.
     */
    public function handle(Request $request, RequestHandler $handler): Response
    {
        $next = $handler;

        foreach (array_reverse($this->middlewares) as $middleware) {
            $next = new MiddlewareHandler($middleware, $next);
        }

        return $next->handle($request);
    }
}