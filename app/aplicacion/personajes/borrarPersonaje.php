<?php

// incluyo la cabecera con la autocarga de clases, la plantilla, la sesion y el objeto acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

//controlador

// si no hay ningun usuario conectado le mando a la pagina de login
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// recojo el id del personaje que llega por la url
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

$personajes = new Personaje();

// busco el personaje, solo lo encuentra si pertenece al usuario conectado
$personaje = $personajes->obtenerPersonaje($id, $acceso->getId());

// si no existe o es de otro usuario muestro la pagina de error
if ($personaje === null) {
    paginaError("El personaje no existe");
    exit;
}

// si se ha pulsado el boton de confirmar borro el personaje y vuelvo a la lista
if (isset($_POST["borrar"])) {
    $personajes->borrarPersonaje($id, $acceso->getId());

    header("Location: /aplicacion/personajes/index.php");
    exit;
}

//dibuja la plantilla de la vista
inicioCabecera("Borrar personaje");
cabecera();
finCabecera();
inicioCuerpo();
cuerpo($id, $personaje);  //llamo a la vista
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
 * Funcion que muestra la confirmacion para borrar un personaje
 *
 * @param integer $id entero con el id del personaje que se va a borrar
 * @param array $personaje array con los datos del personaje
 * @return void
 */
function cuerpo(int $id, array $personaje) {
?>
    <h2>Borrar personaje</h2>
    <!-- el borrado se hace por post al pulsar el boton, no con el enlace de la lista -->
    <form action="borrarPersonaje.php?id=<?php echo $id ?>" method="post">
        <p>¿Seguro que quieres borrar a <strong><?php echo htmlspecialchars($personaje["nombre"] . " " . $personaje["apellido"]) ?></strong>?</p>
        <p>Esta acción no se puede deshacer.</p>

        <input type="submit" name="borrar" value="Sí, borrar" class="boton borrar">
        <a class="boton secundario" href="/aplicacion/personajes/index.php">Cancelar</a>
    </form>
<?php
}
