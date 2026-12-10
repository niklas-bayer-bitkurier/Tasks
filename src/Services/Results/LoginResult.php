<?php

namespace Tasks\Services\Results;
use Tasks\Models\Sessions\Session;

readonly class LoginResult extends Result
{
    public ?Session $session;

    private function __construct(ResultKind $kind, ?Session $session = null)
    {
        parent::__construct($kind);
        $this->session = $session;
    }

    public static function success(Session $session): LoginResult
    {
        return new self(ResultKind::SUCCESS, $session);
    }

    public static function userDoesNotExist(): LoginResult
    {
        return new self(ResultKind::USER_DOES_NOT_EXIST);
    }

    public static function wrongCredentials(): LoginResult
    {
        return new self(ResultKind::WRONG_CREDENTIALS);
    }

    public static function internalError(): LoginResult
    {
        return new self(ResultKind::INTERNAL_ERROR);
    }
}