<?php

session_start();

require_once __DIR__ . '/controladores/AutenticacionControlador.php';
require_once __DIR__ . '/controladores/PersonajeControlador.php';

$accion = isset($_GET["accion"]) ? $_GET["accion"] : "personajes";

switch ($accion) {
    case "login":
        $controlador = new AutenticacionControlador();
        $controlador->login();
        break;

    case "registro":
        $controlador = new AutenticacionControlador();
        $controlador->registro();
        break;

    case "logout":
        $controlador = new AutenticacionControlador();
        $controlador->logout();
        break;

    default:
        $controlador = new PersonajeControlador();
        $controlador->lista();
        break;
}