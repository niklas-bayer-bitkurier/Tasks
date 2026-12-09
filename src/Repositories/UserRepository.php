<?php

namespace Tasks\Repositories;
use PDO;
use PDOStatement;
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

    /**
     * Retrieves a user by its name.
     *
     * @param string $username The name of the user to retrieve.
     * @return User|null An object representing the retrieved user or null if no user with the specified name was found.
     */
    public function findByUsername(string $username): ?User
    {
        $stmt = $this->pdo->prepare('
            SELECT id, name, role FROM tasks_user
            WHERE name = :name
        ');
        $stmt->execute([
            'name' => $username
        ]);
        return self::fetchUser($stmt);
    }

    public function findByUsernameIncludingHash(string $username): ?User
    {
        $stmt = $this->pdo->prepare('
            SELECT id, name, role, hash FROM tasks_user
            WHERE name = :name
        ');
        $stmt->execute([
            'name' => $username
        ]);
        return self::fetchUser($stmt);
    }

    /**
     * Stores a newly created user.
     *
     * Newly created users may not provide a valid ID; furthermore, their ID must be a value less than 0. Additionally, their hash property must be set.
     *
     * @param array $user The user to store.
     * @return User|null An object representing the stored user, based on the specified user, but with its actual ID, or null if the user could not be saved.
     */
    public function save(array $user): ?User
    {
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('
                INSERT INTO tasks_user (
                    name, role, hash
                ) VALUES (
                    :name, "u", :hash
                )
            ');
            $stmt->execute([
                'name' => $user['name'],
                'hash' => $user['hash'],
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return null;
            }

            $userId = (int)$this->pdo->lastInsertId();
            $this->pdo->commit();
            return new User($userId, $user['name'], $user['role'] ?? 'u');
        } catch (\Exception $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();
            if ($e instanceof \PDOException)
                throw $e;
            return null;
        }
    }

    /**
     * Updates an already saved user.
     *
     * @param User $user The user to update.
     * @return bool True if the user could be updated; otherwise, false.
     */
    public function update(User $user): bool
    {
        if ($user->id < 1)
            throw new \RuntimeException("User ID may not be -1.");

        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('
                UPDATE tasks_user
                SET name = :name, role = :role
                WHERE id = :id
            ');
            $stmt->execute([
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
            ]);

            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }

            $this->pdo->commit();
            return true;
        } catch (\Exception $e) {
            if ($this->pdo->inTransaction())
                $this->pdo->rollBack();
            if ($e instanceof \PDOException)
                throw $e;
            return false;
        }
    }

    /**
     * Checks whether the specified user exists.
     *
     * The user is identified by either their ID or username.
     * If a valid user ID is provided, only the ID is checked.
     * In this case, other user credentials are ignored,
     * even if they differ from the stored ones.
     *
     * @param array $user The user to check.
     * @return bool True if the user exists; otherwise, false.
     */
    public function exists(array $user): bool
    {
        if ($user->id > 0)
            return $this->existsById($user->id);
        return $this->existsByUsername($user->name);
    }

    public function existsById(int $id): bool
    {
        $stmt = $this->pdo->prepare('
            SELECT COUNT(ID) FROM tasks_user
            WHERE id = :id
        ');
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetchColumn() > 0;
    }

    public function existsByUsername(string $username): bool
    {
        $stmt = $this->pdo->prepare('
            SELECT COUNT(id) FROM tasks_user
            WHERE name = :name
        ');
        $stmt->execute([
            'name' => $username
        ]);

        return $stmt->fetchColumn() > 0;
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