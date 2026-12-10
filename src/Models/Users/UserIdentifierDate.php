<?php

namespace Tasks\Models\Users;

final readonly class UserIdentifierDate implements UserIdProvider
{
    public int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}