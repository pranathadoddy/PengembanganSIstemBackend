<?php

header('Content-type: application/json; charset=utf-8');

$body = file_get_contents('php://input');

echo json_encode([
    "method" => $_SERVER['REQUEST_METHOD'],
    "query" => $_GET,
    "body" => $body
]);
