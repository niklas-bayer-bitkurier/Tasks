<?php

namespace Tasks\Services\Results;

readonly class LogoutResult extends Result
{
    private function __construct(ResultKind $kind)
    {
        parent::__construct($kind);
    }

    public static function success(): LogoutResult
    {
        return new self(ResultKind::SUCCESS);
    }

    public static function couldNotLogout(): LogoutResult
    {
        return new self(ResultKind::COULD_NOT_LOGOUT);
    }
}