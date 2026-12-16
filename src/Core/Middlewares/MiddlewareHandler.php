<?php

namespace Tasks\Core\Middlewares;

use Tasks\Core\Request;
use Tasks\Core\RequestHandler;
use Tasks\Core\Response;

readonly class MiddlewareHandler implements RequestHandler
{
    private Middleware $middleware;
    private RequestHandler $next;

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