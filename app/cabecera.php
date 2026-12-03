<?php

define("RUTABASE", dirname(__FILE__));
//define("MODO_TRABAJO","produccion"); //en "produccion o en desarrollo
define("MODO_TRABAJO", "desarrollo"); //en "produccion o en desarrollo
date_default_timezone_set('Europe/Madrid');

if (MODO_TRABAJO == "produccion")
    error_reporting(0);
else
    error_reporting(E_ALL);

// autocarga de las clases que haya en /modelos
spl_autoload_register(function ($clase) {
    $fichero = RUTABASE . "/modelos/$clase.php";

    if (file_exists($fichero)) {
        require_once($fichero);
    }
    else {
        throw new Exception("La clase $clase no se ha encontrado.");
    }
});

include(RUTABASE . "/vistas/plantilla.php");
include(RUTABASE . "/librerias/validacion.php");

// iniciamos la sesion para tener el array con los datos de la sesion
session_start();

// objeto con el usuario conectado (se recoge de la sesion)
$acceso = new Acceso();