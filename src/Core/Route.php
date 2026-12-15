<?php

namespace Tasks\Core;

/**
 * Represents a HTTP route.
 */
class Route
{
    /**
     * @var string The name of the route.
     */
    public readonly string $name;
    /**
     * @var string The path of the route.
     */
    public readonly string $path;
    /**
     * @var MethodList The methods registered for the route.
     */
    public MethodList $methods;
    /**
     * @var RouteList
     * The subroutes of the route.
     */
    public RouteList $children;

    /**
     * Initializes a new instance of the {@see Route} class.
     *
     * @param string $path The path of the route.
     */
    public function __construct(string $path)
    {
        $this->name = self::extractName($path);
        $this->path = $path;
        $this->methods = new MethodList();
        $this->children = new RouteList();
    }

    /**
     * Seals the route, making it unmodifiable.
     *
     * @return void
     */
    public function seal(): void
    {
        $this->methods->seal();
        $this->children->seal();
    }

    /**
     * Retrieves the name of the specified path which is the last segment of the path or '/' for root paths.
     *
     * @param string $path The path to retrieve its name from.
     * @return string A string representing the name of the path.
     */
    private static function extractName(string $path): string
    {
        $array = explode('/', $path);
        $end = end($array);
        return $end === '' ? '/' : $end;
    }
}