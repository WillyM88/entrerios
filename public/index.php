<?php
session_start();

// Simple dev error display
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Model.php';
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/config/config.php';

// Autoload controllers and models (very simple)
spl_autoload_register(function ($class) {
    $controllerPath = __DIR__ . '/../app/controllers/' . $class . '.php';
    $modelPath      = __DIR__ . '/../app/models/' . $class . '.php';

    if (file_exists($controllerPath)) {
        require_once $controllerPath;
    } elseif (file_exists($modelPath)) {
        require_once $modelPath;
    }
});

// Parse URL: index.php?url=controller/method/param
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
$url = filter_var($url, FILTER_SANITIZE_URL);
$urlParts = explode('/', $url);

// Default route: AttendanceController@index
$controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'AuthController';
$methodName     = isset($urlParts[1]) && $urlParts[1] !== '' ? $urlParts[1] : 'index';
$params         = array_slice($urlParts, 2);

if (!class_exists($controllerName)) {
    $controllerName = 'AttendanceController';
}

$controller = new $controllerName;

if (!method_exists($controller, $methodName)) {
    $methodName = 'index';
}

call_user_func_array([$controller, $methodName], $params);
