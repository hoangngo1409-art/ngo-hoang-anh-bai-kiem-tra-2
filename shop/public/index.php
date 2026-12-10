<?php
// Front controller: mọi request đều đi qua file này
session_start();

$root = dirname(__DIR__);
require "$root/config/database.php";
require "$root/app/helpers.php";

spl_autoload_register(function (string $class) use ($root) {
    foreach (['models', 'controllers'] as $dir) {
        $file = "$root/app/$dir/$class.php";
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

// Danh sách route được phép
$routes = [
    'product' => ['index'],
    'cart'    => ['index', 'add', 'remove'],
    'order'   => ['store', 'success'],
];

$controller = $_GET['controller'] ?? 'product';
$action     = $_GET['action'] ?? 'index';

if (!is_string($controller) || !in_array($action, $routes[$controller] ?? [], true)) {
    http_response_code(404);
    exit('404 - Không tìm thấy trang.');
}

$class = ucfirst($controller) . 'Controller';
(new $class())->$action();
