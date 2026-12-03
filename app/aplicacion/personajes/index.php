<?php

include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "Inicio",
        "ENLACE" => "/index.php",
        "ADICIONAL" => " >> "
    ],
    [
        "TEXTO" => "Mis personajes",
        "ADICIONAL" => " >> "
    ]
];

// guardo la direccion de la pagina visitada
$_SESSION["paginaActual"] = "/aplicacion/personajes/index.php";

// si no hay un usuario conectado redirecciono a la pagina del login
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
inicioCuerpo("Mis personajes", $barra);
cuerpo($lista);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera()
{

}

//vista
function cuerpo(array $lista)
{
?>
    <h2>Mis personajes</h2>

    <a class="boton" href="/aplicacion/personajes/nuevoPersonaje.php">+ Nuevo personaje</a>
    <br><br>

    <?php
        // si el usuario no tiene personajes muestro un mensaje
        if (!$lista) {
            ?><p>Todavía no tienes personajes. ¡Crea el primero!</p><?php
        }
        else {
    ?>
    <table class="tabla">
        <tr>
            <th>Nombre</th>
            <th>Raza</th>
            <th>Facción</th>
            <th>Clase</th>
            <th>Ruleset</th>
            <th>Nivel</th>
            <th>Acciones</th>
        </tr>
        <?php
            foreach ($lista as $personaje) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($personaje["nombre"] . " " . $personaje["apellido"]) ?></td>
                    <td><?php echo $personaje["raza"] ?></td>
                    <td class="<?php echo mb_strtolower($personaje["faccion"]) ?>"><?php echo $personaje["faccion"] ?></td>
                    <td><?php echo $personaje["clase"] ?></td>
                    <td><?php echo $personaje["ruleset"] ?></td>
                    <td><?php echo $personaje["nivel"] ?></td>
                    <td>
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