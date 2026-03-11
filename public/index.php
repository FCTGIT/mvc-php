<?php
ob_start(); // <- Inicia el buffer

$resource = $_GET['resource'] ?? 'users';
$action = $_GET['action'] ?? 'index';


include __DIR__ . '/header.php';


switch($resource){
    case 'clientes':
        require_once "../app/controller/ClienteController.php";
        $controller = new ClienteController();
        break;
    case 'users':
    default:
        require_once "../app/controller/UserController.php";
        $controller = new UserController();
        break;
}


switch($action){
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}

ob_end_flush(); // <- Envía toda la salida al navegador