<?php

namespace Tasks\Models\Users;

readonly class User implements UserIdProvider, UserNameProvider, \JsonSerializable
{
    public int $id;
    public string $name;
    public string $role;

    public function __construct(int $id, string $name, string $role)
    {
        $this->id = $id;
        $this->name = $name;
        $this->role = $role;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'role' => $this->role,
        ];
    }

    public function toJson(): string
    {
        return json_encode($this->toArray());
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}