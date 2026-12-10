<?php

namespace Tasks\Repositories;

use PDO;
use PDOException;
use Tasks\Models\Sessions\Session;
use Tasks\Models\Users\User;

readonly class SessionRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findByTokenHash(string $tokenHash): ?Session
    {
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
            return new Session($result['token_hash'], $result['expires_at'], $result['created_at'], $user, true);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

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
                'token_hash' => $session->getTokenHash(),
                'expires_at' => $session->expiresAt,
                'created_at' => $session->createdAt
            ]);
            return true;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        }
    }

    public function delete(Session $session): bool
    {
        try {
            $stmt = $this->pdo->prepare('
                DELETE FROM tasks_auth_token
                WHERE token_hash = :token_hash
            ');
            $stmt->execute([
                'token_hash' => $session->getTokenHash()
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