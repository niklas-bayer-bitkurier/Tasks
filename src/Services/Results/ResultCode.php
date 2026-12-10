<?php

namespace Tasks\Services\Results;

enum ResultCode: string
{
    // General
    case SUCCESS = 'success';
    case INTERNAL_ERROR = 'internal_error';

    // Login
    case USER_DOES_NOT_EXIST = 'user_does_not_exist';
    case WRONG_CREDENTIALS = 'wrong_credentials';

    // Signup
    case USER_ALREADY_EXISTS = 'user_already_exists';

    // Logout
    case COULD_NOT_LOGOUT = 'could_not_logout';
}