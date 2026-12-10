<?php

namespace Tasks\Models\Users;

/**
 * Represents encapsulated user data necessary for saving a new user object.
 */
final readonly class UserCreateData implements UserNameProvider, UserHashProvider
{
    /**
     * @var string Represents the user's name.
     */
    public string $name;
    /**
     * @var string Represents the user's hash.
     */
    public string $hash;

    /**
     * Initializes a new instance of the {@see UserCreateData} class.
     *
     * @param string $name The name of the user to create.
     * @param string $hash The hash of the user to create.
     */
    public function __construct(string $name, string $hash)
    {
        $this->$name = $name;
        $this->hash = $hash;
    }
}