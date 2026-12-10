<?php

namespace Tasks\Models\Users;

interface UserNameProvider
{
    public string $name {
        get;
    }
}