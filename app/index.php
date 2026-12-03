<?php

// incluyo la cabecera con la autocarga de clases, la plantilla, la sesion y el objeto acceso
include_once(dirname(__FILE__) . "/cabecera.php");

//controlador

// guardo la direccion de esta pagina para volver a ella despues de iniciar sesion
$_SESSION["paginaActual"] = "/index.php";

//dibuja la plantilla de la vista
inicioCabecera("Inicio");
cabecera();
finCabecera();
inicioCuerpo();
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista

/**
 * Funcion para añadir cosas al head de la pagina, en esta pagina no hace falta nada
 *
 * @return void
 */
function cabecera() {

}

/**
 * Funcion que muestra el contenido de la pagina de inicio
 *
 * @return void
 */
function cuerpo() {

    // uso el objeto acceso para saber si hay un usuario conectado
    global $acceso;
?>
    <h2>Bienvenido a Game Companion</h2>
    <p>Gestiona los personajes de tus cuentas de World of Warcraft: Forever.</p>
    <?php
        // si hay un usuario conectado muestro el boton para ir a sus personajes, si no le digo que inicie sesion
        if ($acceso->hayUsuario()) {
            ?><a class="boton" href="/aplicacion/personajes/index.php">Ver mis personajes</a><?php
        }
        else {
            ?><p>Inicia sesión o regístrate para gestionar tus personajes.</p><?php
        }
    ?>
<?php
}
