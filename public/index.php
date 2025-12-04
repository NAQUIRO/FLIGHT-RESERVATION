<?php
require_once "../config/database.php";

$controller = $_GET['controller'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Si no hay controlador especificado, mostrar home
if ($controller === 'home') {
    include "../views/home.php";
    exit;
}

// Cargar controlador solicitado
$controllerName = ucfirst($controller) . "Controller";
$controllerFile = "../controllers/$controllerName.php";

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    $controllerObject = new $controllerName();

    if (method_exists($controllerObject, $action)) {
        $controllerObject->$action();
    } else {
        die("Acción no encontrada: $action");
    }
} else {
    die("Controlador no encontrado: $controllerName");
}
