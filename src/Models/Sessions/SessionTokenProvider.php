<?php

namespace Tasks\Models\Sessions;

/**
 * Represents an encapsulated session token.
 */
interface SessionTokenProvider
{
    /**
     * @var string Represents the session token string.
     */
    public string $token {
        get;
    }
}