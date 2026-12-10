<?php

namespace Tasks\Models\Sessions;

use Tasks\Models\Users\User;

final readonly class SessionWithPlainToken extends Session implements SessionTokenProvider
{
    public string $token;

    /**
     * Initializes a new instance of the {@see SessionWithPlainToken} class.
     *
     * @param string $token The token string.
     * @param int $expiresAt The timestamp where the token expires at.
     * @param int $createdAt The timestamp where the token was created at.
     * @param User $owner The owner of the token.
     * @param callable(string $token): string $toTokenHash The callable that converts the token string into the token hash.
     */
    public function __construct(string $token, int $expiresAt, int $createdAt, User $owner, callable $toTokenHash)
    {
        parent::__construct($toTokenHash($token), $expiresAt, $createdAt, $owner);
        $this->token = $token;
    }
}