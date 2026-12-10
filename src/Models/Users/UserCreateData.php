<?php

namespace Tasks\Models\Users;

final readonly class UserCreateData implements UserNameProvider, UserHashProvider
{
    public string $name;
    public string $hash;

    public function __construct(string $name, string $hash)
    {
        $this->$name = $name;
        $this->hash = $hash;
    }
}