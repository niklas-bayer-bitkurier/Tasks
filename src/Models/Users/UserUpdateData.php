<?php

namespace Tasks\Models\Users;

/**
 * Represents encapsulated user data necessary for updating a existing user object.
 */
final readonly class UserUpdateData implements UserIdProvider, UserNameProvider
{
    /**
     * @var int Represents the user's ID.
     */
    public int $id;
    /**
     * @var string Represents the user's name.
     */
    public string $name;

    /**
     * Initializes a new instance of the {@see UserUpdateData} class.
     *
     * @param int $id The ID of the user to update.
     * @param string $name The name of the user to update.
     */
    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
}