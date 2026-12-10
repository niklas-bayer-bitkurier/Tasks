<?php

namespace Tasks\Services;

use Tasks\Authentication\PasswordHelper;
use Tasks\Authentication\SessionHelper;
use Tasks\Models\Sessions\Session;
use Tasks\Models\Users\User;
use Tasks\Models\Users\UserCreateData;
use Tasks\Repositories\SessionRepository;
use Tasks\Repositories\UserRepository;
use Tasks\Services\Results\LoginResult;
use Tasks\Services\Results\LogoutResult;
use Tasks\Services\Results\SignupResult;

readonly class SessionService
{
    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;

    public function __construct(SessionRepository $sessionRepository, UserRepository $userRepository)
    {
        $this->sessionRepository = $sessionRepository;
        $this->userRepository = $userRepository;
    }

    public function login($username, $password): LoginResult
    {
        $owner = $this->userRepository->findByUsernameIncludingHash($username);

        if (!isset($owner))
            return LoginResult::userDoesNotExist();

        if (!$this->checkCredentials($owner, $password))
            return LoginResult::wrongCredentials();

        $session = $this->createSessionFor($owner);

        if ($session === null)
            return LoginResult::internalError();

        return LoginResult::success($session);
    }

    public function logout(Session $session): LogoutResult
    {
        if (!$this->sessionRepository->delete($session)) {
            return LogoutResult::couldNotLogout();
        }

        SessionHelper::terminate($session);
        SessionHelper::setSessionCookie(null);
        return LogoutResult::success();
    }

    public function signup($username, $password): SignupResult
    {
        $hash = PasswordHelper::hashPassword($password);

        if ($this->userRepository->findByUsername($username) !== null)
            return SignupResult::userAlreadyExists();

        $user = new UserCreateData($username, $hash);
        $user = $this->userRepository->save($user);

        if (!isset($user))
            return SignupResult::internalError();

        $session = $this->createSessionFor($user);

        if (!isset($session))
            return SignupResult::internalError();

        return SignupResult::success($session);
    }

    private function checkCredentials(User $user, string $password): bool
    {
        $hash = $user->hash ?? throw new \RuntimeException("Hash must be set.");
        return PasswordHelper::verifyPassword($password, $hash);
    }

    private function createSessionFor(User $user): ?Session
    {
        $session = SessionHelper::create($user);

        if (!$this->sessionRepository->save($session))
            return null;

        SessionHelper::setSessionCookie($session);
        return $session;
    }
}