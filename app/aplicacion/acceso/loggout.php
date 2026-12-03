<?php

// incluyo la cabecera con la autocarga de clases, la plantilla, la sesion y el objeto acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

// quito de la sesion el usuario conectado
$acceso->quitarRegistroUsuario();

// le mando a la pagina de inicio
header("Location: /index.php");
exit;
