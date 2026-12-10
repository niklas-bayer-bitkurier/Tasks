<?php

namespace Tasks\Models\Sessions;

use Tasks\Authentication\SessionHelper;
use Tasks\Models\Users\User;

/**
 * Represent encapsulated session data.
 */
readonly class Session implements SessionTokenHashProvider
{
    /**
     * @var string Represents the session token's hash value.
     */
    public string $tokenHash;
    /**
     * @var int Represents the timestamp when the session expires.
     */
    public int $expiresAt;
    /**
     * @var int Represents the timestamp when the session was created.
     */
    public int $createdAt;
    /**
     * @var User The owner of the session.
     */
    public User $owner;

    /**
     * Initializes a new instance of the {@see Sesion} class.
     *
     * @param string $tokenHash The token's hash value.
     * @param int $expiresAt The timestamp when the session expires.
     * @param int $createdAt The timestamp when the session was created.
     * @param User $owner The owner of the session.
     */
    public function __construct(string $tokenHash, int $expiresAt, int $createdAt, User $owner)
    {
        $this->tokenHash = $tokenHash;
        $this->expiresAt = $expiresAt;
        $this->createdAt = $createdAt;
        $this->owner = $owner;
    }

    /**
     * Determines whether the session is valid.
     *
     * @return bool True if the session is valid; otherwise, false.
     */
    public function isValid(): bool
    {
        if ($this->isExpired() || SessionHelper::isTerminated($this))
            return false;
        return $this->expiresAt > $this->createdAt && $this->createdAt > 0 && $this->createdAt <= time();
    }

    /**
     * Determines whether the session is expired.
     *
     * @return bool True if the session is expires; otherwise, false.
     */
    public function isExpired(): bool
    {
        return $this->expiresAt < time();
    }
}