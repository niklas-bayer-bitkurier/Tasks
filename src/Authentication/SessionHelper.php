<?php

namespace Tasks\Authentication;

use Random\RandomException;
use Tasks\Models\Sessions\Session;
use Tasks\Models\Sessions\SessionWithPlainToken;
use Tasks\Models\Users\User;
use Tasks\Repositories\SessionRepository;

class SessionHelper
{
    private static array $terminatedSessions = [];

    public static function getSessionCookieName(): string
    {
        return '__Session-token';
    }

    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Creates a new session for the specified user.
     * @param User $owner The owner of the session.
     * @param int $expiresIn An integer representing the session's validity period in hours.
     * @return SessionWithPlainToken The newly created session.
     */
    public static function create(User $owner, int $expiresIn = 1): SessionWithPlainToken
    {
        try {
            $createdAt = time();
            $expiresAt = $createdAt + self::hoursToSeconds($expiresIn);
            $value = bin2hex(random_bytes(32));
            return new SessionWithPlainToken($value, $expiresAt, $createdAt, $owner, fn ($token) => self::hashToken($token));
        } catch (RandomException $e) {
            throw new \RuntimeException("Cannot create token.", $e->getCode(), $e);
        }
    }

    public static function setSessionCookie(?SessionWithPlainToken $session): void
    {
        setcookie(
            self::getSessionCookieName(),
            $session?->token ?? '',
            [
                'expires' => $session?->expiresAt ?? 1,
                'path' => '/',
                'secure' => true,
                'httponly' => true,
                'samesite' => 'Lax'
            ]
        );
    }

    public static function getSessionFromGlobals(SessionRepository $sessionRepository): ?Session
    {
        $token = $_COOKIE[self::getSessionCookieName()] ?? null;
        if (!isset($token))
            return null;

        $session = $sessionRepository->findByTokenHash(self::hashToken($token));
        if (!$session->isValid())
            return null;

        return $session;
    }

    public static function terminate(Session $session): void
    {
        self::$terminatedSessions[] = $session;
    }

    public static function isTerminated(Session $session): bool
    {
        return in_array($session, self::$terminatedSessions, true);
    }

    /**
     * Converts the specified hours to seconds.
     *
     * @param int $hours The hours to be converted.
     * @return int An integer value representing the amount of seconds {@see $hours} contains.
     */
    private static function hoursToSeconds(int $hours): int
    {
        return $hours * 60 * 60;
    }
}