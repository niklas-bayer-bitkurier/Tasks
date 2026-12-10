<?php

namespace Tasks\Repositories;

use PDO;
use PDOStatement;
use Tasks\Models\Users\User;
use Tasks\Models\Users\UserCreateData;
use Tasks\Models\Users\UserIdProvider;
use Tasks\Models\Users\UserNameProvider;
use Tasks\Models\Users\UserUpdateData;
use Tasks\Models\Users\UserWithCredentials;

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
     * @return array<User> An array containing all user objects.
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
     * Retrieves a user by their ID.
     *
     * @param int|UserIdProvider $id The ID of the user to retrieve.
     * @return ?User An object representing the retrieved user or null if no user with the specified ID was found.
     */
    public function findById(int|UserIdProvider $id): ?User
    {
        if ($id instanceof UserIdProvider)
            $id = $id->id;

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
     * Retrieves a user by their name.
     *
     * @param string|UserNameProvider $username The name of the user to retrieve.
     * @return ?User An object representing the retrieved user or null if no user with the specified name was found.
     */
    public function findByUsername(string|UserNameProvider $username): ?User
    {
        if ($username instanceof UserNameProvider)
            $username = $username->name;

        $stmt = $this->pdo->prepare('
            SELECT id, name, role FROM tasks_user
            WHERE name = :name
        ');
        $stmt->execute([
            'name' => $username
        ]);
        return self::fetchUser($stmt);
    }

    /**
     * Retrieves a user and their credentials by their name.
     *
     * @param string|UserNameProvider $username The name of the user to retrieve.
     * @return ?UserWithCredentials An object representing the retrieved user or null if no user with the specified name was found.
     */
    public function findByUsernameIncludingHash(string|UserNameProvider $username): ?UserWithCredentials
    {
        if ($username instanceof UserNameProvider)
            $username = $username->name;

        $stmt = $this->pdo->prepare('
            SELECT id, name, role, hash FROM tasks_user
            WHERE name = :name
        ');
        $stmt->execute([
            'name' => $username
        ]);
        return self::fetchUser(
            $stmt,
            fn (...$args): UserWithCredentials => new UserWithCredentials(...$args)
        );
    }

    /**
     * Stores the user data.
     *
     * @param UserCreateData $user The user to store.
     * @return ?User An object representing the stored user.
     */
    public function save(UserCreateData $user): ?User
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
                'name' => $user->name,
                'hash' => $user->hash,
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
     * Updates a user.
     *
     * @param UserUpdateData $user The user to update.
     * @return bool True if the user could be updated; otherwise, false.
     */
    public function update(UserUpdateData $user): bool
    {
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('
                UPDATE tasks_user
                SET name = :name
                WHERE id = :id
            ');
            $stmt->execute([
                'id' => $user->id,
                'name' => $user->name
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
     * Deletes a user.
     *
     * @param int|UserIdProvider $id The ID of the user to delete.
     * @return bool True if the user could be deleted; otherwise, false.
     */
    public function delete(int|UserIdProvider $id): bool
    {
        if ($id instanceof UserIdProvider)
            $id = $id->id;

        if ($id->id < 1)
            throw new \RuntimeException("User ID may not be -1.");

        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare('
                DELETE FROM tasks_user
                WHERE id = :id
            ');
            $stmt->execute([
                'id' => $id->id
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
     * If a user ID is provided, only the ID is checked.
     * In this case, the username is ignored,
     * even if it differs from the stored one.
     *
     * @param UserIdProvider|UserNameProvider $user The user to check.
     * @return bool True if the user exists; otherwise, false.
     */
    public function exists(UserIdProvider|UserNameProvider $user): bool
    {
        if ($user->id > 0)
            return $this->existsById($user->id);
        return $this->existsByUsername($user->name);
    }

    /**
     * Checks whether a user with the specified ID exists.
     *
     * @param int|UserIdProvider $id The ID of the user to check.
     * @return bool True if the user exists; otherwise, false.
     */
    public function existsById(int|UserIdProvider $id): bool
    {
        if ($id instanceof UserIdProvider)
            $id = $id->id;

        $stmt = $this->pdo->prepare('
            SELECT COUNT(ID) FROM tasks_user
            WHERE id = :id
        ');
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Checks whether a user with the specified name exists.
     *
     * @param string|UserNameProvider $username The name of the user to check.
     * @return bool True if the user exists; otherwise, false.
     */
    public function existsByUsername(string|UserNameProvider $username): bool
    {
        if ($username instanceof UserNameProvider)
            $username = $username->name;

        $stmt = $this->pdo->prepare('
            SELECT COUNT(id) FROM tasks_user
            WHERE name = :name
        ');
        $stmt->execute([
            'name' => $username
        ]);

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Fetches the specified statement and maps the results to an user array.
     *
     * @param PDOStatement $stmt The statement to fetch from.
     * @return array<User> An array containing all fetched user objects.
     */
    private static function fetchUsers(PDOStatement $stmt): array
    {
        return array_map(
            fn (array $args) => new User(...$args),
            $stmt->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    /**
     * Fetches the specified statement once.
     *
     * @template T of User
     * @param PDOStatement $stmt The statement to fetch.
     * @param ?callable(mixed ...$args): T $handler A callable that calls the constructor with specified arguments if children of {@see User} are preferred. Null if you want a normal user object.
     * @return ?T An object representing the fetched user.
     */
    private static function fetchUser(PDOStatement $stmt, ?callable $handler = null): ?User {
        $handler ??= fn (...$args): User => new User(...$args);
        $args = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$args) {
            return null;
        }

        return $handler(...$args);
    }
}