<?php

require_once __DIR__ . '/../modelo/Personaje.php';
require_once __DIR__ . '/../modelo/Acceso.php';

class PersonajeControlador {

    public function lista(): void {
        $acceso = new Acceso();

        // si no hay usuario conectado, al login
        if (!$acceso->hayUsuario()) {
            header("Location: index.php?accion=login");
            exit;
        }

        $modelo = new Personaje();
        $personajes = $modelo->obtenerPersonajesUsuario($acceso->getId());

        require __DIR__ . '/../vistas/personajes.php';
    }
}