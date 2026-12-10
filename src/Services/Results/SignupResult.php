<?php

namespace Tasks\Services\Results;
use Tasks\Models\Sessions\Session;

readonly class SignupResult extends Result
{
    public ?Session $session;

    private function __construct(ResultCode $code, ?Session $session = null)
    {
        parent::__construct($code);
        $this->session = $session;
    }

    public static function success(Session $session): SignupResult
    {
        return new self(ResultCode::SUCCESS, $session);
    }

    public static function userAlreadyExists(): SignupResult
    {
        return new self(ResultCode::USER_ALREADY_EXISTS);
    }

    public static function internalError(): SignupResult
    {
        return new self(ResultCode::INTERNAL_ERROR);
    }
}