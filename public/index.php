<?php

require_once __DIR__ . '/../vendor/autoload.php';

$request = Tasks\Core\Request::fromGlobals();
$response = new Tasks\Core\Response("response message", 200);
$response->body = [$request->toString()];
$response->headers = [
    "Content-Type: application/json; charset=UTF-8",
    "Access-Control-Allow-Origin: null",
    "Access-Control-Allow-Credentials: true",
    "Access-Control-Allow-Methods: GET, POST, PATCH, DELETE",
    "Access-Control-Allow-Headers: Content-Type"
];

$response->send();