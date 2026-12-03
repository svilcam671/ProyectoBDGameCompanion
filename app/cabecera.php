<?php

// guardo la ruta de la carpeta raiz de la aplicacion para usarla en los include
define("RUTABASE", dirname(__FILE__));

// modo de trabajo, en desarrollo se muestran todos los errores y en produccion ninguno
define("MODO_TRABAJO", "desarrollo");
//define("MODO_TRABAJO", "produccion");

// pongo la zona horaria de españa
date_default_timezone_set('Europe/Madrid');

if (MODO_TRABAJO == "produccion")
    error_reporting(0);
else
    error_reporting(E_ALL);

// autocarga de clases, cuando se usa una clase se busca su fichero en la carpeta modelos y se incluye
spl_autoload_register(function ($clase) {

    $fichero = RUTABASE . "/modelos/$clase.php";

    if (file_exists($fichero)) {
        require_once($fichero);
    }
    else {
        throw new Exception("La clase $clase no se ha encontrado.");
    }
});

// incluyo la plantilla con las funciones para dibujar la pagina y la libreria de validaciones
include(RUTABASE . "/vistas/plantilla.php");
include(RUTABASE . "/librerias/validacion.php");

// inicio la sesion para poder usar $_SESSION
session_start();

// creo el objeto acceso, que recoge de la sesion el usuario conectado si lo hay
$acceso = new Acceso();
