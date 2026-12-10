<?php

namespace Tasks\Models\Sessions;

interface SessionTokenHashProvider
{
    public string $tokenHash {
        get;
    }
}