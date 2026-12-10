<?php

namespace Tasks\Models\Sessions;

use Tasks\Authentication\SessionHelper;
use Tasks\Models\Users\User;

readonly class Session
{
    public string $token;
    public int $expiresAt;
    public int $createdAt;
    public User $owner;
    public bool $isHashed;

    public function __construct(string $token, int $expiresAt, int $createdAt, User $owner, bool $isHashed = true)
    {
        $this->token = $token;
        $this->expiresAt = $expiresAt;
        $this->createdAt = $createdAt;
        $this->owner = $owner;
        $this->isHashed = $isHashed;
    }

    public function getTokenHash(): string
    {
        if ($this->isHashed)
            return $this->token;
        return SessionHelper::hashToken($this->token);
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