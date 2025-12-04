<?php
require_once "../config/database.php";

$controller = $_GET['controller'] ?? 'flight';
$action = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . "Controller";
require_once "../controllers/$controllerName.php";

$controllerObject = new $controllerName();
$controllerObject->$action();
