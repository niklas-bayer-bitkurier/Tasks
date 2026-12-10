<?php

namespace Tasks\Models\Users;

final readonly class UserWithCredentials extends User implements UserHashProvider
{
    public string $hash;

    public function __construct(int $id, string $name, string $role, string $hash)
    {
        parent::__construct($id, $name, $role);
        $this->hash = $hash;
    }
}