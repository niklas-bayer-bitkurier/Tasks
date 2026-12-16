<?php

namespace Tasks\Core\Middlewares;

readonly class MiddlewareDefinition
{
    /**
     * @var string
     */
    public string $class;
    /**
     * @var array
     */
    public array $args;

    /**
     * @param string $name
     * @param mixed ...$args
     */
    public function __construct(string $name, ... $args)
    {
        $this->class = $name;
        $this->args = $args;
    }
}