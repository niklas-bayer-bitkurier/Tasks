<?php

namespace Tasks\Core;

/**
 * Represents encapsulated response data.
 */
class Response
{
    /**
     * @var string Represents the response message;
     */
    public string $message;
    /**
     * @var array Represents the response body.
     */
    public array $body;
    /**
     * @var array Represents a set of headers that are applied before echoing the response.
     */
    public array $headers;
    /**
     * @var int Represents the HTML response code.
     */
    public int $response_code;

    /**
     * Initialized a new instance of the {@see Response} class.
     *
     * @param string $message The response message.
     * @param int $response_code The HTML response code.
     */
    public function __construct(string $message = "", int $response_code = 500)
    {
        $this->message = $message;
        $this->body = [];
        $this->headers = [];
        $this->response_code = $response_code;
    }

    /**
     * Gets a value that determines whether this response represents a success.
     *
     * @return bool True if this response is a success; otherwise, false.
     */
    public function success(): bool
    {
        return $this->response_code >= 200 && $this->response_code <= 299;
    }

    /**
     * Sends the response data to the client.
     *
     * @return void
     */
    public function send(): void
    {
        http_response_code($this->response_code);
        for ($i = 0; $i < count($this->headers); $i++) {
            $header = $this->headers[$i];
            header($header);
        }
        if (!in_array('Content-Type: application/json; charset=UTF-8', $this->headers)) {
            echo "{$this->response_code}: {$this->message}";
            return;
        }
        $result['message'] = $this->message;
        $result['body'] = $this->body;
        $result['status'] = $this->response_code;
        echo json_encode($result);
    }
}