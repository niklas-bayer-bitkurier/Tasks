<?php

namespace Tasks\Controllers;

use Tasks\Core\Request;
use Tasks\Core\Response;
use Tasks\Services\Results\ResultCode;
use Tasks\Services\SessionService;

/**
 * Represents a controller that manages requests related to signing up, logging in, and logging out.
 */
readonly class SessionController
{
    private SessionService $sessionService;

    /**
     * Initializes a new instance of the {@see SessionService} class.
     *
     * @param SessionService $sessionService The session service that takes care of the session operations.
     */
    public function __construct(SessionService $sessionService)
    {
        $this->sessionService = $sessionService;
    }

    /**
     * Retrieves the current login status.
     *
     * @param Request $request The request data that demanded to fetch the login status.
     * @return Response The generated response data with information about the login status.
     */
    public function getLoginStatus(Request $request): Response
    {
        if (isset($request->session))
            return new Response("Logged in status: true", 200);
        return new Response("Logged in status: false", 200);
    }

    /**
     * Logs the specified user in.
     *
     * @param Request $request The request data that demanded to log in.
     * @return Response The generated response data with information about the login success.
     */
    public function login(Request $request): Response
    {
        $username = $request->body['username'] ?? null;
        $password = $request->body['password'] ?? null;

        if ($username === null || $password === null)
            return new Response("A username and a password must be specified in request body.", 400);

        if (isset($request->session))
            return new Response("Already logged in.", 400);

        $result = $this->sessionService->login($username, $password);

        return match ($result->code) {
            ResultCode::SUCCESS
            => new Response("Logged in successfully.", 200),
            ResultCode::WRONG_CREDENTIALS, ResultCode::USER_DOES_NOT_EXIST
            => new Response("Wrong username or password.", 400),
            ResultCode::INTERNAL_ERROR
            => new Response('Could not log in.', 500),
            default
            => throw new \LogicException("Unhandled session service result: {$result->code}}")
        };
    }

    /**
     * Logs the current user out.
     *
     * @param Request $request The request data that demanded to log out.
     * @return Response The generated response data with information about the logout success.
     */
    public function logout(Request $request): Response
    {
        if (!isset($request->session))
            return new Response("Already logged out.", 400);

        $result = $this->sessionService->logout($request->session);

        return match ($result->code) {
            ResultCode::SUCCESS
            => new Response("Logged out successfully.", 200),
            ResultCode::COULD_NOT_LOGOUT
            => new Response("Could not log out.", 400),
            default
            => throw new \LogicException("Unhandled session service result: {$result->code}")
        };
    }

    /**
     * Signs the specified user up.
     *
     * @param Request $request The request data that demanded to sign up.
     * @return Response The generated response data with information about the signup success.
     */
    public function signup(Request $request): Response
    {
        $username = $request->body['username'] ?? null;
        $password = $request->body['password'] ?? null;

        if ($username === null || $password === null)
            return new Response("A username and a password must be specified in request body.", 400);

        if (isset($request->session))
            return new Response("Already logged in.", 400);

        $result = $this->sessionService->signup($username, $password);

        return match ($result->code) {
            ResultCode::SUCCESS
            => new Response("Logged in successfully.", 200),
            ResultCode::USER_ALREADY_EXISTS
            => new Response("The username is invalid.", 400),
            ResultCode::INTERNAL_ERROR
            => new Response('Could not sign up.', 500),
            default
            => throw new \LogicException("Unhandled session service result: {$result->code}")
        };
    }
}