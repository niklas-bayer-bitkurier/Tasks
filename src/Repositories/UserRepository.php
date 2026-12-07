<?php

namespace Tasks\Repositories;
use PDO;
use PDOStatement;
use Tasks\Models\DeleteInformation;
use Tasks\Models\User;

/**
 * Represents a repository class for a {@see User}.
 */
readonly class UserRepository
{
    private PDO $pdo;

    /**
     * Initializes a new instance of the {@see UserRepository} class.
     *
     * @param PDO $pdo The database connection.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retrieves all users.
     *
     * @return array An array containing all user objects.
     */
    public function findAll(): array
    {
        $stmt = $this->pdo->prepare('
            SELECT id, name, role FROM tasks_user
        ');
        $stmt->execute();
        return self::fetchUsers($stmt);
    }

    /**
     * Retrieves a user by its ID.
     *
     * @param int $id The ID of the user to retrieve.
     * @return User|null An object representing the retrieved user or null if no user with the specified ID was found.
     */
    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare('
            SELECT id, name, role FROM tasks_user
            WHERE id = :id
        ');
        $stmt->execute([
            'id' => $id
        ]);
        return self::fetchUser($stmt);
    }

    private static function fetchUsers(PDOStatement $stmt): array
    {
        return array_map(
            fn (array $args) => new User(...$args),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    private static function fetchUser(PDOStatement $stmt): ?User
    {
        $args = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$args)
            return null;
        return new User(...$args);
    }
}