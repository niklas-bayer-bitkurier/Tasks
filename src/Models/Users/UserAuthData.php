<?php

namespace Tasks\Models\Users;

final readonly class UserAuthData implements UserHashProvider
{
    public string $hash;

    public function __construct(string $hash)
    {
        $this->hash = $hash;
    }
}