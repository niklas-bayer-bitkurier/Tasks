<?php

namespace Tasks\Models\Users;

use JsonException;

/**
 * Represents encapsulated user data.
 */
readonly class User implements UserIdProvider, UserNameProvider, \JsonSerializable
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
     * @var string Represents the user's role.
     */
    public string $role;

    /**
     * Initializes a new instance of the {@see User} class.
     *
     * @param int $id The ID of the user.
     * @param string $name The name of the user.
     * @param string $role The role of the user.
     */
    public function __construct(int $id, string $name, string $role)
    {
        $this->id = $id;
        $this->name = $name;
        $this->role = $role;
    }

    /**
     * Converts the user object to its array representation.
     *
     * @return array An associative array containing the user data.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'role' => $this->role,
        ];
    }

    /**
     * Serializes the user object to its JSON representation.
     *
     * @return string A JSON string representing the user data.
     * @throws JsonException If the user data could not be serialized.
     */
    public function toJson(): string
    {
        return json_encode($this, JSON_THROW_ON_ERROR);
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}