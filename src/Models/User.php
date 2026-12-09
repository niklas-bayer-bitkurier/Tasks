<?php

namespace Tasks\Models;

readonly class User implements \JsonSerializable
{
    public int $id;
    public string $name;
    public string $role;
    public ?string $hash;

    public function __construct(int $id, string $name, string $role, ?string $hash = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->role = $role;
        $this->hash = $hash;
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