<?php

namespace Tasks\Models\Sessions;

/**
 * Represents an encapsulated session token hash.
 */
interface SessionTokenHashProvider
{
    /**
     * @var string Represents the session token's hash value.
     */
    public string $tokenHash {
        get;
    }
}