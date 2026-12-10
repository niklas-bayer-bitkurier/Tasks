<?php

namespace Tasks\Services\Results;
use Tasks\Models\Sessions\Session;

readonly class SignupResult extends Result
{
    public ?Session $session;

    private function __construct(ResultKind $kind, ?Session $session = null)
    {
        parent::__construct($kind);
        $this->session = $session;
    }

    public static function success(Session $session): SignupResult
    {
        return new self(ResultKind::SUCCESS, $session);
    }

    public static function userAlreadyExists(): SignupResult
    {
        return new self(ResultKind::USER_ALREADY_EXISTS);
    }

    public static function internalError(): SignupResult
    {
        return new self(ResultKind::INTERNAL_ERROR);
    }
}