<?php

namespace Tasks\Controllers;

use Tasks\Core\Request;
use Tasks\Core\Response;
use Tasks\Services\Results\ResultKind;
use Tasks\Services\SessionService;

readonly class SessionController
{
    private SessionService $sessionService;

    public function __construct(SessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    public function getLoginStatus(Request $request): Response
    {
        if (isset($request->session))
            return new Response("Logged in status: true", 200);
        return new Response("Logged in status: false", 200);
    }

    public function login(Request $request): Response
    {
        $username = $request->body['username'] ?? null;
        $password = $request->body['password'] ?? null;

        if ($username === null || $password === null)
            return new Response("A username and a password must be specified in request body.", 400);

        if (isset($request->session))
            return new Response("Already logged in.", 400);

        $result = $this->sessionService->login($username, $password);

        return match ($result->kind) {
            ResultKind::SUCCESS
            => new Response("Logged in successfully.", 200),
            ResultKind::WRONG_CREDENTIALS, ResultKind::USER_DOES_NOT_EXIST
            => new Response("Wrong username or password.", 400),
            ResultKind::INTERNAL_ERROR
            => new Response('Could not log in.', 500),
            default
            => throw new \LogicException("Unhandled session service result: {$result->kind}}")
        };
    }

    public function logout(Request $request): Response
    {
        if (!isset($request->session))
            return new Response("Already logged out.", 400);

        $result = $this->sessionService->logout($request->session);

        return match ($result->kind) {
            ResultKind::SUCCESS
            => new Response("Logged out successfully.", 200),
            ResultKind::COULD_NOT_LOGOUT
            => new Response("Could not log out.", 400),
            default
            => throw new \LogicException("Unhandled session service result: {$result->kind}")
        };
    }

    public function signup(Request $request): Response
    {
        $username = $request->body['username'] ?? null;
        $password = $request->body['password'] ?? null;

        if ($username === null || $password === null)
            return new Response("A username and a password must be specified in request body.", 400);

        if (isset($request->session))
            return new Response("Already logged in.", 400);

        $result = $this->sessionService->signup($username, $password);

        return match ($result->kind) {
            ResultKind::SUCCESS
            => new Response("Logged in successfully.", 200),
            ResultKind::USER_ALREADY_EXISTS
            => new Response("The username is invalid.", 400),
            ResultKind::INTERNAL_ERROR
            => new Response('Could not sign up.', 500),
            default
            => throw new \LogicException("Unhandled session service result: {$result->kind}")
        };
    }
}