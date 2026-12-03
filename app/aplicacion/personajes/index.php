<?php

// incluyo la cabecera con la autocarga de clases, la plantilla, la sesion y el objeto acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

//controlador

// guardo la direccion de esta pagina para volver a ella despues de iniciar sesion
$_SESSION["paginaActual"] = "/aplicacion/personajes/index.php";

// si no hay ningun usuario conectado le mando a la pagina de login
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// recojo los personajes del usuario conectado
$personajes = new Personaje();
$lista = $personajes->obtenerPersonajesUsuario($acceso->getId());

//dibuja la plantilla de la vista
inicioCabecera("Mis personajes");
cabecera();
finCabecera();
inicioCuerpo();
cuerpo($lista);  //llamo a la vista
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
 * Funcion que muestra la tabla con los personajes del usuario y los botones para crear, modificar y borrar
 *
 * @param array $lista array con los personajes del usuario
 * @return void
 */
function cuerpo(array $lista) {
?>
    <h2>Mis personajes</h2>

    <a class="boton" href="/aplicacion/personajes/nuevoPersonaje.php">+ Nuevo personaje</a>

    <?php
        // si el usuario no tiene personajes muestro un mensaje en vez de la tabla
        if (!$lista) {
            ?><p>Todavía no tienes personajes. ¡Crea el primero!</p><?php
        }
        else {
    ?>
    <table class="tabla">
        <tr class="cabeceraTabla">
            <th>Nombre</th>
            <th>Raza</th>
            <th>Facción</th>
            <th>Clase</th>
            <th>Ruleset</th>
            <th>Nivel</th>
            <th>Acciones</th>
        </tr>
        <?php
            // recorro los personajes y muestro una fila por cada uno
            // en cada celda pongo data-titulo con el nombre de la columna para mostrarlo en el movil
            foreach ($lista as $personaje) {
                ?>
                <tr>
                    <td data-titulo="Nombre"><?php echo htmlspecialchars($personaje["nombre"] . " " . $personaje["apellido"]) ?></td>
                    <td data-titulo="Raza"><?php echo $personaje["raza"] ?></td>
                    <!-- pongo la faccion en minusculas como clase para darle color con el css (alliance o horde) -->
                    <td data-titulo="Facción" class="<?php echo mb_strtolower($personaje["faccion"]) ?>"><?php echo $personaje["faccion"] ?></td>
                    <td data-titulo="Clase"><?php echo $personaje["clase"] ?></td>
                    <td data-titulo="Ruleset"><?php echo $personaje["ruleset"] ?></td>
                    <td data-titulo="Nivel"><?php echo $personaje["nivel"] ?></td>
                    <td class="acciones">
                        <!-- paso el id del personaje por la url a la pagina de modificar y de borrar -->
                        <a class="boton" href="/aplicacion/personajes/modificarPersonaje.php?id=<?php echo $personaje["id"] ?>">Modificar</a>
                        <a class="boton borrar" href="/aplicacion/personajes/borrarPersonaje.php?id=<?php echo $personaje["id"] ?>">Borrar</a>
                    </td>
                </tr>
                <?php
            }
        ?>
    </table>
    <?php
        }
    ?>
<?php
}
