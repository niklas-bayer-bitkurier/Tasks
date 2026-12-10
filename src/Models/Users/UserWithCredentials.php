<?php

namespace Tasks\Models\Users;

/**
 * Represents encapsulated user data including their hash.
 */
final readonly class UserWithCredentials extends User implements UserHashProvider
{
    /**
     * @var string Represents the user's hash.
     */
    public string $hash;

    /**
     * Initializes a new instance of the {@see UserWithCredentials} class.
     *
     * @param int $id The ID of the user.
     * @param string $name The name of the user.
     * @param string $role The role of the user.
     * @param string $hash The hash of the user.
     */
    public function __construct(int $id, string $name, string $role, string $hash)
    {
        parent::__construct($id, $name, $role);
        $this->hash = $hash;
    }
}