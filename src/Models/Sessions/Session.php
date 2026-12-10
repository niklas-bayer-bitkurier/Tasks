<?php

namespace Tasks\Models\Sessions;

use Tasks\Authentication\SessionHelper;
use Tasks\Models\Users\User;

readonly class Session implements SessionTokenHashProvider
{
    public string $tokenHash;
    public int $expiresAt;
    public int $createdAt;
    public User $owner;

    public function __construct($tokenHash, int $expiresAt, int $createdAt, User $owner)
    {
        $this->tokenHash = $tokenHash;
        $this->expiresAt = $expiresAt;
        $this->createdAt = $createdAt;
        $this->owner = $owner;
    }

    public function isValid(): bool
    {
        if ($this->isExpired() || SessionHelper::isTerminated($this))
            return false;
        return $this->expiresAt > $this->createdAt && $this->createdAt > 0 && $this->createdAt <= time();
    }

    public function isExpired(): bool
    {
        return $this->expiresAt < time();
    }
}