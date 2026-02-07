<?php
$router = new \AltoRouter();

$base_url = str_replace('/index.php', '', $_SERVER['SCRIPT_NAME']);
$router->setBasePath($base_url);

$router->map('GET', '/', ['App\Controllers\client\CarController', 'index']);
$router->map('GET', '/admin', ['App\Controllers\admin\DashboardController', 'index']);
$router->map('GET', '/admin/cars', ['App\Controllers\admin\CarController', 'index']);
$router->map('GET', '/admin/cars/create', ['App\Controllers\admin\CarController', 'create']);
$router->map('POST', '/admin/cars/store', ['App\Controllers\admin\CarController', 'store']);
$router->map('GET', '/admin/cars/edit/[i:id]', ['App\Controllers\admin\CarController', 'edit']);
$router->map('POST', '/admin/cars/update/[i:id]', ['App\Controllers\admin\CarController', 'update']);
$router->map('GET', '/admin/cars/delete/[i:id]', ['App\Controllers\admin\CarController', 'destroy']);
$router->map('GET', '/admin/cars/show/[i:id]', ['App\Controllers\admin\CarController', 'show']);
$router->map('GET', '/admin/cars/get-versions/[i:id]', ['App\Controllers\admin\CarController', 'getVersions']);

$match = $router->match();

if ($match) {
    [$controller, $method] = $match['target'];
    if (class_exists($controller) && method_exists($controller, $method)) {
        call_user_func_array([new $controller, $method], $match['params']);
    } else {
        header("HTTP/1.0 500 Internal Server Error");
        echo "Error: Controller or Method not found.";
    }
} else {
    header("HTTP/1.0 404 Not Found");
    echo "404 - Page Not Found";
}