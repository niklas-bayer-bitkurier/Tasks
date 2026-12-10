<?php

namespace Tasks\Controllers;
use Tasks\Core\Request;
use Tasks\Core\Response;
use Tasks\Models\Users\UserUpdateData;
use Tasks\Services\UserService;

readonly class UserController
{
    private UserService $userService;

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

    public function update(Request $request): Response {
        $user_id = $request->body['user_id'] ?? null;
        $username = $request->body['username'] ?? null;

        if ($user_id || $username === null) {
            return new Response("A user ID and the new username must be specified in request body.", 400);
        }

        $user = new UserUpdateData($user_id, $username);
        $res = $this->userService->updateUser($user);

        if ($res)
            return new Response("User updated", 200);

        return new Response("User update failed", 400);
    }

    public function delete(Request $request): Response {
        $user_id = $request->body['user_id'] ?? null;

        if ($user_id) {
            return new Response("A user ID must be specified in request body.", 400);
        }

        $res = $this->userService->deleteUser($user_id);

        if ($res)
            return new Response("User deleted", 200);

        return new Response("User deletion failed", 400);
    }
}