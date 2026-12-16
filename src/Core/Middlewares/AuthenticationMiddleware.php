<?php

namespace Tasks\Core\Middlewares;

use Tasks\Core\Request;
use Tasks\Core\RequestHandler;
use Tasks\Core\Response;

readonly class AuthenticationMiddleware implements Middleware
{
    public string $name;

    public function __construct()
    {
        $this->name = self::class;
    }

    function handle(Request $request, RequestHandler $next): Response
    {
        $result = isset($request->session);
        if (!$result)
            return new Response("Authentication failed", 400);
        return $next->handle($request);
    }
}