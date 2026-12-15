<?php
include(__DIR__ . "/../config.php");
$routes = [
    'home' => [
        'type' => 'controller',
        'controller' => "HomeController",
        'file' => '../app/controllers/Users/HomeController.php'
    ],
    'users/home' => [
        'type' => 'controller',
        'controller' => "HomeController",
        'file' => '../app/controllers/Users/HomeController.php'
    ],
    'users/products' => [
        'type' => 'controller',
        'controller' => "ProductsController",
        'file' => '../app/controllers/Users/ProductsController.php'
    ],
    'cart' => [
        'type' => 'controller',
        'controller' => "CartController",
        'method' => 'handleRequest',
        'file' => '../app/controllers/Users/CartController.php'
    ],
    'admin/login' => [
        'type' => 'view',
        'file' => '../app/views/Admin/login.php'
    ],

    'admin/login/submit' => [
        'type' => 'controller',
        'controller' => 'LoginController',
        'method' => 'login',
        'file' => '../app/controllers/Admin/LoginController.php'
    ],
    'admin/logout' => [
        'type' => 'controller',
        'controller' => 'LogoutController',
        'method' => 'logout',
        'file' => '../app/controllers/Admin/LogoutController.php'
    ],
    'admin/dashboard' => [
        'type' => 'controller',
        'controller' => 'DashboardController',
        'method' => 'handleRequest',
        'file' => '../app/controllers/Admin/DashboardController.php'
    ],
    'admin/products' => [
        'type' => 'controller',
        'controller' => 'ProductController',
        'method' => 'handleRequest',
        'file' => '../app/controllers/Admin/ProductController.php'
    ],
    'users/register' => [
        'type' => 'view',
        'file' => '../app/views/Users/register.php'
    ],

    'users/register/submit' => [
        'type' => 'controller',
        'controller' => 'RegisterController',
        'method' => 'register',
        'file' => '../app/controllers/Users/RegisterController.php'
    ],

    'users/login' => [
        'type' => 'view',
        'file' => '../app/views/Users/login.php'
    ],

    'users/login/submit' => [
        'type' => 'controller',
        'controller' => 'LoginController',
        'method' => 'login',
        'file' => '../app/controllers/Users/LoginController.php'
    ],
    'users/logout' => [
        'type' => 'controller',
        'controller' => 'LogoutController',
        'method' => 'logout',
        'file' => '../app/controllers/Users/LogoutController.php'
    ],
    'payment' => [
        'type' => 'controller',
        'controller' => 'PaymentController',
        'method' => 'index',
        'file' => '../app/controllers/Users/PaymentController.php'
    ],
    'users/order' => [
        'type' => 'controller',
        'controller' => 'OrderController',
        'method' => 'handleRequest',
        'file' => '../app/controllers/Users/OrderController.php',
        'args' => [STRIPE_SECRET_KEY]
    ],
    'user/orders' => [
        'type' => 'controller',
        'controller' => 'OrderController',
        'method' => 'orders',
        'file' => '../app/controllers/Users/OrderController.php'
    ],
    'users/order/success' => [
        'type' => 'controller',
        'controller' => 'OrderController',
        'method' => 'success',
        'file' => '../app/controllers/Users/OrderController.php'
    ]
];
$page = $_GET['page'] ?? 'home';
if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    exit("404 The page not found");
}

$route = $routes[$page];
$fullPath = __DIR__ . "/" . $route['file'];
if ($route['type'] == "view") {
    require_once $fullPath;
} else if ($route['type'] == 'controller') {
    require_once $fullPath;
    $args = $route['args'] ?? [];
    $controllerName = $route['controller'];
    $methodName = $route['method'] ?? 'index';
    $controller = new $controllerName(...$args);
    $controller->$methodName();
}


