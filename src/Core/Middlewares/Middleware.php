<?php

namespace Tasks\Core\Middlewares;

use Tasks\Core\Request;
use Tasks\Core\RequestHandler;
use Tasks\Core\Response;

interface Middleware
{
    public string $name {
        get;
    }

    function handle(Request $request, RequestHandler $next): Response;
}