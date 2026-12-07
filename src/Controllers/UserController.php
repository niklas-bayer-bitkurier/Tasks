<?php

namespace Tasks\Controllers;
use Tasks\Core\Request;
use Tasks\Core\Response;
use Tasks\Services\UserService;

class UserController
{
    private readonly UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function getAll(Request $request): Response
    {
        $users = $this->userService->getAllUsers();
        $response = new Response("All users fetched", 200);
        $response->body = $users;
        return $response;
    }

    public function getById(Request $request): Response
    {
        if ($request->query === null || ($requestee_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)) === null) {
            return new Response("A user must be specified", 404);
        }

        if (!$requestee_id) {
            $response = new Response("Specified user was in wrong format. It must be an integer value greater than 0 representing the user ID.", 404);
            $response->body = ['params' => implode(', ',$request->params)];
            return $response;
        }
        $user = $this->userService->getById($requestee_id);
        if (!isset($user)) {
            return new Response("Specified user not found", 404);
        }
        $response = new Response("Specified user fetched", 200);
        $response->body = [$user->toArray()];
        return $response;
    }
}