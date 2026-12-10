<?php

namespace Tasks\Models\Users;

/**
 * Represents an encapsulated user hash.
 */
interface UserHashProvider
{
    /**
     * @var string Represents the user's hash.
     */
    public string $hash {
        get;
    }
}