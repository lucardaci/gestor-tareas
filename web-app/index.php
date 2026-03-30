<?php
require_once __DIR__ . '/../config/cors.php';
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

$uri = explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'));
$method = $_SERVER['REQUEST_METHOD'];

$indexPos = array_search('index.php', $uri);
if ($indexPos !== false) {
    $controllerName = ucfirst($uri[$indexPos + 1] ?? '');
    $action = $uri[$indexPos + 2] ?? '';
} else {
    $controllerName = ucfirst($uri[0] ?? '');
    $action = $uri[1] ?? '';
}
$controllerFile = __DIR__ . "/src/controllers/{$controllerName}Controller.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $className = $controllerName . 'Controller';

    if (class_exists($className)) {
        $controller = new $className();

        if (method_exists($controller, $action)) {
            $input = json_decode(file_get_contents('php://input'), true) ?? [];
            echo json_encode($controller->$action($input));
            exit;
        }
    }
}

http_response_code(404);
echo json_encode(["error" => "Ruta no encontrada"]);
