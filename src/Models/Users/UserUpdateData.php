<?php

namespace Tasks\Models\Users;

final readonly class UserUpdateData implements UserIdProvider, UserNameProvider
{

    public int $id;
    public string $name;

    public function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }
}