<?php

namespace Tasks\Services;

use Tasks\Authentication\PasswordHelper;
use Tasks\Authentication\SessionHelper;
use Tasks\Models\Sessions\Session;
use Tasks\Models\Users\User;
use Tasks\Models\Users\UserCreateData;
use Tasks\Models\Users\UserWithCredentials;
use Tasks\Repositories\SessionRepository;
use Tasks\Repositories\UserRepository;
use Tasks\Services\Results\LoginResult;
use Tasks\Services\Results\LogoutResult;
use Tasks\Services\Results\SignupResult;

/**
 * Represents a service that handles business processes for logins, logouts, and signups.
 */
readonly class SessionService
{
    private SessionRepository $sessionRepository;
    private UserRepository $userRepository;

    /**
     * Initializes a new instance of the {@see SessionService} class.
     *
     * @param SessionRepository $sessionRepository The repository responsible for retrieving and storing sessions.
     * @param UserRepository $userRepository The repository responsible for retrieving and storing users.
     */
    public function __construct(SessionRepository $sessionRepository, UserRepository $userRepository)
    {
        $this->sessionRepository = $sessionRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Logs the specified user in by their credentials.
     *
     * @param string $username The name of the user to log in.
     * @param string $password The password of th user to log in.
     * @return LoginResult An object representing the result of the login process.
     */
    public function login(string $username, string $password): LoginResult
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

    /**
     * Logs a user out by their specified session.
     *
     * @param Session $session The session owned by the user.
     * @return LogoutResult An object representing the result of the logout process.
     */
    public function logout(Session $session): LogoutResult
    {
        if (!$this->sessionRepository->delete($session)) {
            return LogoutResult::couldNotLogout();
        }

        SessionHelper::terminate($session);
        SessionHelper::setSessionCookie(null);
        return LogoutResult::success();
    }

    /**
     * Signs the specified user up by their credentials.
     *
     * @param string $username The name of the user to sign up.
     * @param string $password The password of th user to sign up.
     * @return SignupResult An object representing the result of the signup process.
     */
    public function signup(string $username, string $password): SignupResult
    {
        $hash = PasswordHelper::hashPassword($password);

        if (!isset($hash))
            return SignupResult::internalError();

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

    /**
     * Determines whether the specified password matches the user's credentials.
     *
     * @param UserWithCredentials $user The user.
     * @param string $password The password to check.
     * @return bool True if the specified password matches the user's credentials, otherwise, false.
     */
    private function checkCredentials(UserWithCredentials $user, string $password): bool
    {
        $hash = $user->hash ?? throw new \RuntimeException("Hash must be set.");
        return PasswordHelper::verifyPassword($password, $hash);
    }

    /**
     * Creates a new session for the specified user.
     *
     * @param User $user The user to create the session for.
     * @return ?Session An object representing the created session or null if an internal error occurred.
     */
    private function createSessionFor(User $user): ?Session
    {
        $plainSession = SessionHelper::create($user);
        $session = new Session($plainSession->tokenHash, $plainSession->expiresAt, $plainSession->createdAt, $plainSession->owner);

        if (!$this->sessionRepository->save($session))
            return null;

        SessionHelper::setSessionCookie($plainSession);
        return $session;
    }
}