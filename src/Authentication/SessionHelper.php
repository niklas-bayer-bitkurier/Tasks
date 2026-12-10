<?php

namespace Tasks\Authentication;

use Random\RandomException;
use Tasks\Models\Sessions\Session;
use Tasks\Models\Users\User;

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
     * @return Session The newly created session.
     */
    public static function create(User $owner, int $expiresIn = 1): Session
    {
        try {
            $createdAt = time();
            $expiresAt = $createdAt + self::hoursToSeconds($expiresIn);
            $value = bin2hex(random_bytes(32));
            return new Session($value, $expiresAt, $createdAt, $owner, false);
        } catch (RandomException $e) {
            throw new \RuntimeException("Cannot create token.", $e->getCode(), $e);
        }
    }

    public static function setSessionCookie(?Session $session): void
    {
        if ($session?->isHashed)
            throw new \LogicException("Cannot set hashed session token as cookie.");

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