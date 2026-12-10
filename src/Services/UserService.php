<?php

namespace Tasks\Services;

use Tasks\Models\Users\User;
use Tasks\Models\Users\UserIdProvider;
use Tasks\Models\Users\UserNameProvider;
use Tasks\Models\Users\UserUpdateData;
use Tasks\Repositories\UserRepository;

/**
 * Represents a service that handles business processes for retrieving, updating and deleting users.
 */
readonly class UserService
{
    private UserRepository $userRepository;

    /**
     * Initializes a new instance of the {@see UserService} class.
     *
     * @param UserRepository $userRepository The repository responsible for retrieving, updating, and deleting users.
     */
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * Retrieves all users.
     *
     * @return array<User> An array containing the retrieved users.
     */
    public function getAllUsers(): array
    {
        return $this->userRepository->findAll();
    }

    /**
     * Retrieves a specific user by their ID.
     *
     * @param int|UserIdProvider $id The ID if the user to retrieve.
     * @return ?User An object representing the retrieved user.
     */
    public function getById(int|UserIdProvider $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    /**
     * Retrieves a specific user by their name.
     *
     * @param string|UserNameProvider $username The name of the user to retrieve.
     * @return ?User An object representing the retrieved user.
     */
    public function getByUsername(string|UserNameProvider $username): ?User
    {
        return $this->userRepository->findByUsername($username);
    }

    /**
     * Updates a user by the specified update data.
     *
     * @param UserUpdateData $user The update data.
     * @return bool True if the user could be updated, otherwise, false.
     */
    public function updateUser(UserUpdateData $user): bool
    {
        return $this->userRepository->update($user);
    }

    /**
     * Deletes a specified user by their ID.
     *
     * @param int|UserIdProvider $id The ID of the user to delete.
     * @return bool True if the user could be deleted, otherwise, false.
     */
    public function deleteUser(int|UserIdProvider $id): bool
    {
        return $this->userRepository->delete($id);
    }
}