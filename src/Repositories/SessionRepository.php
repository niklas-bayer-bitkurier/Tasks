<?php

namespace Tasks\Repositories;

use PDO;
use PDOException;
use Tasks\Models\Sessions\Session;
use Tasks\Models\Sessions\SessionTokenHashProvider;
use Tasks\Models\Users\User;

/**
 * Represents a repository that handles finding, saving, and deleting operation for session data.
 */
readonly class SessionRepository
{
    private PDO $pdo;

    /**
     * Initializes a new instance of the {@see SessionRepository} class.
     *
     * @param PDO $pdo The database connection to use.
     */
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retrieves a session by its token hash.
     *
     * @param string|SessionTokenHashProvider $tokenHash The token hash to look for.
     * @return ?Session An object representing the retrieves session or null if no session with the specified token hash was be found.
     */
    public function findByTokenHash(string|SessionTokenHashProvider $tokenHash): ?Session
    {
        if ($tokenHash instanceof SessionTokenHashProvider)
            $tokenHash = $tokenHash->tokenHash;

        try {
            $stmt = $this->pdo->prepare('
                SELECT
                    tasks_auth_token.user_id,
                    user.name AS user_name,
                    user.role AS user_role,
                    tasks_auth_token.token_hash,
                    tasks_auth_token.expires_at,
                    tasks_auth_token.created_at
                FROM tasks_auth_token
                JOIN tasks_user user
                    ON user.id = tasks_auth_token.user_id
                WHERE tasks_auth_token.token_hash = :token_hash;
            ');
            $stmt->execute(['token_hash' => $tokenHash]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$result)
                return null;
            $user = new User($result['user_id'], $result['user_name'], $result['user_role']);
            return new Session($result['token_hash'], $result['expires_at'], $result['created_at'], $user);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    /**
     * Stores the session data.
     *
     * @param Session $session The session to store.
     * @return bool True if the session could be stored; otherwise, false.
     */
    public function save(Session $session): bool
    {
        try {
            $stmt = $this->pdo->prepare('
                INSERT INTO tasks_auth_token (
                    user_id, token_hash, expires_at, created_at
                ) VALUES (
                    :user_id, :token_hash, :expires_at, :created_at
                )
            ');
            $stmt->execute([
                'user_id' => $session->owner->id,
                'token_hash' => $session->tokenHash,
                'expires_at' => $session->expiresAt,
                'created_at' => $session->createdAt
            ]);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    /**
     * Deletes a session.
     *
     * @param string|SessionTokenHashProvider $tokenHash The session token hash that identifies the session to delete.
     * @return bool True if the session could be deleted; otherwise, false.
     */
    public function delete(string|SessionTokenHashProvider $tokenHash): bool
    {
        if ($tokenHash instanceof SessionTokenHashProvider)
            $tokenHash = $tokenHash->tokenHash;

        try {
            $stmt = $this->pdo->prepare('
                DELETE FROM tasks_auth_token
                WHERE token_hash = :token_hash
            ');
            $stmt->execute([
                'token_hash' => $tokenHash
            ]);

            if ($stmt->rowCount() !== 1)
                return false;

            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}