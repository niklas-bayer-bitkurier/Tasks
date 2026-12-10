<?php

namespace Tasks\Models\Users;

/**
 * Represents an encapsulated username.
 */
interface UserNameProvider
{
    /**
     * @var string Represents the user's name.
     */
    public string $name {
        get;
    }
}