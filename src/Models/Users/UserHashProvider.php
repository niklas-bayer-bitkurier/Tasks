<?php

namespace Tasks\Models\Users;

interface UserHashProvider
{
    public string $hash {
        get;
    }
}