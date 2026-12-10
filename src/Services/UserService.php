<?php

namespace Tasks\Services;

use Tasks\Models\Users\User;
use Tasks\Models\Users\UserIdProvider;
use Tasks\Models\Users\UserUpdateData;
use Tasks\Repositories\UserRepository;

readonly class UserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers(): array
    {
        return $this->userRepository->findAll();
    }

    public function getById(int|UserIdProvider $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function getByUsername(string $username): ?User
    {
        return $this->userRepository->findByUsername($username);
    }

    public function updateUser(UserUpdateData $user): bool
    {
        return $this->userRepository->update($user);
    }

    public function deleteUser(int|UserIdProvider $id): bool
    {
        return $this->userRepository->delete($id);
    }
}