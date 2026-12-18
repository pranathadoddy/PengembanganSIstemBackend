<?php

require_once __DIR__."/config.php";
require_once __DIR__."/helpers.php";
require_once __DIR__."/routes.php";

require_once __DIR__."/Models/Mahasiswa.php";
require_once __DIR__."/Controllers/MahasiswaController.php";

$method = $_SERVER['REQUEST_METHOD'];

// localhost:8000/mahasiswa
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

foreach ($routes as $route) {
    [$routeMethod, $routePath, $controllerName, $action] = $route; // destructuring array

    if ($method === $routeMethod && $path === $routePath) {
        $controller = new $controllerName($pdo);
        $controller->$action();
        exit;
    }
}
