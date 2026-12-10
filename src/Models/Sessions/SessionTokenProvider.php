<?php

namespace Tasks\Models\Sessions;

interface SessionTokenProvider
{
    public string $token {
        get;
    }
}