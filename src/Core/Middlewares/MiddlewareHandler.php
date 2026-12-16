<?php

namespace Tasks\Core\Middlewares;

use Tasks\Core\Request;
use Tasks\Core\RequestHandler;
use Tasks\Core\Response;

/**
 * Represents a segment of the request handler pipeline that is responsible for providing the executed middleware with its successive request handler.
 *
 * @implements RequestHandler
 */
readonly class MiddlewareHandler implements RequestHandler
{
    private Middleware $middleware;
    private RequestHandler $next;

    /**
     * Initializes a new instance of the {@see MiddlewareHandler} class.
     *
     * @param Middleware $middleware The middleware to execute.
     * @param RequestHandler $next The next request handler to pass to the middleware.
     */
    public function __construct(Middleware $middleware, RequestHandler $next)
    {
        $this->middleware = $middleware;
        $this->next = $next;
    }

    public function handle(Request $request): Response
    {
        return $this->middleware->handle(
            $request,
            $this->next
        );
    }
}