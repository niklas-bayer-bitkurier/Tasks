<?php

namespace Tasks\Core;

use Tasks\Authentication\SessionHelper;
use Tasks\Models\Sessions\Session;
use Tasks\Repositories\SessionRepository;

/**
 * Represents encapsulated request data.
 */
readonly class Request
{
    /**
     * @var string Represents the request's route.
     */
    public string $path;
    /**
     * @var string Represents the request's method.
     */
    public string $method;
    /**
     * @var ?string Represents the request's query.
     */
    public ?string $query;
    /**
     * @var ?array<string> Represents the request's body.
     */
    public ?array $body;
    /**
     * @var ?array Represents the request's GET parameters or null if the request method was not GET or no parameters where given.
     */
    public ?array $params;
    /**
     * @var ?Session Represents the request's associated session or null of not session is associated.
     */
    public ?Session $session;

    /**
     * Initializes a new instance of the {@see Request} class.
     *
     * @param string $path The route that is accessed.
     * @param string $method The method that is accessed.
     * @param ?string $query The query of the request or null.
     * @param ?array<string> $body The body of the request or null.
     * @param ?array $params The GET parameters.
     */
    public function __construct(string $path, string $method, ?string $query = null, ?array $body = null, ?array $params = null, ?Session $session = null)
    {
        $this->path = $path;
        $this->method = $method;
        $this->query = $query;
        $this->body = $body;
        $this->params = $params;
        $this->session = $session;
    }

    /**
     * Gets the string representation of the request.
     *
     * @return string A string instance representing the request.
     */
    public function toString(): string
    {
        $path = $this->path;
        $method = $this->method;
        $query = $this->query ?? "";
        $body = json_encode($this->body ?? [], JSON_UNESCAPED_UNICODE);
        $params = json_encode($this->params ?? [], JSON_UNESCAPED_UNICODE);
        return "path: {$path}; method: {$method}; query: {$query}; body: {$body}; params: {$params}";
    }

    /**
     * Creates a new instance of the {@see Request} class from the globally accessible request data.
     *
     * @param ?SessionRepository $sessionRepository The repository responsible for retrieving sessions.
     * @return self A request instance representing the transferred request data.
     */
    public static function fromGlobals(?SessionRepository $sessionRepository = null): self
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];
        $query = $_SERVER['QUERY_STRING'];
        $body = json_decode(file_get_contents("php://input"), true);
        $params = $method === 'GET' ? $_GET : null;

        if (!is_array($body) && $body !== null)
            $body = null;

        $session = isset($sessionRepository)
            ? SessionHelper::getSessionFromGlobals($sessionRepository)
            : null;

        return new self($path, $method, $query, $body, $params, $session);
    }
}