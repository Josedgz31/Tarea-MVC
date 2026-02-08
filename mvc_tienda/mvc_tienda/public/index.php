<?php

$controller = $_GET['controller'] ?? 'producto';
$action = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';

require_once __DIR__ . '/../controllers/' . $controllerName . '.php';

$controllerObj = new $controllerName();
$controllerObj->$action();
