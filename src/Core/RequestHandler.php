<?php

namespace Tasks\Core;

interface RequestHandler
{
    public function handle(Request $request): Response;
}