<?php

namespace Tasks\Database;

use PDO;
use PDOException;

/**
 * Represents an active connection to a database.
 */
readonly class Database
{
    private PDO $pdo;

    /**
     * Initializes a new instance of the {@see Database} class.
     *
     * @param array $credentials The login credentials for the database.
     */
    public function __construct(array $credentials)
    {
        try {
            $pdo = new PDO(
                "mysql:host=$credentials[host];dbname=$credentials[dbname];charset=$credentials[charset]",
                $credentials['username'],
                $credentials['password']
            );
            $pdo->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );
            $pdo->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );
            $this->pdo = $pdo;
        } catch (PDOException $e) {
            error_log('Could not connect to database: ' . $e->getMessage());

            throw new \RuntimeException(
                'Database connection failed.',
                0,
                $e
            );
        }
    }

    /**
     * Retrieves the database connection.
     *
     * @return PDO A PDO object that handles the database connection.
     */
    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}