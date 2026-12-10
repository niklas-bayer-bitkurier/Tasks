<?php

namespace Tasks\Models\Sessions;

use Tasks\Models\Users\User;

/**
 * Represent encapsulated session data including its token string.
 */
final readonly class SessionWithPlainToken extends Session implements SessionTokenProvider
{
    /**
     * @var string Represents the session token string.
     */
    public string $token;

    /**
     * Initializes a new instance of the {@see SessionWithPlainToken} class.
     *
     * @param string $token The token string.
     * @param int $expiresAt The timestamp when the session expires.
     * @param int $createdAt The timestamp when the session was created.
     * @param User $owner The owner of the session.
     * @param callable(string $token): string $toTokenHash The callable that converts the token string into the token hash.
     */
    public function __construct(string $token, int $expiresAt, int $createdAt, User $owner, callable $toTokenHash)
    {
        parent::__construct($toTokenHash($token), $expiresAt, $createdAt, $owner);
        $this->token = $token;
    }
}