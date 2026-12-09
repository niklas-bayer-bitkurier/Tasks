<?php

namespace Tasks\Services;
use Tasks\Models\User;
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

    public function getById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }
}