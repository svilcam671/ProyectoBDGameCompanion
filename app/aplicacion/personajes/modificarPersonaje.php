<?php

// incluyo la cabecera con la autocarga de clases, la plantilla, la sesion y el objeto acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

//controlador

// recojo el id del personaje que llega por la url
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// guardo la direccion de esta pagina para volver a ella despues de iniciar sesion
$_SESSION["paginaActual"] = "/aplicacion/personajes/modificarPersonaje.php?id=$id";

// si no hay ningun usuario conectado le mando a la pagina de login
if (!$acceso->hayUsuario()) {
    header("Location: /aplicacion/acceso/login.php");
    exit;
}

// recojo las razas, clases y rulesets de la base de datos para los desplegables
$catalogo = new Catalogo();

// guardo cada lista en un array con el id como clave y el nombre como valor
// asi lo uso para mostrar las opciones del select y para validar con validaRango
$razas = [];
foreach ($catalogo->obtenerRazas() as $raza) {
    $razas[$raza["id"]] = $raza["nombre"] . " (" . $raza["faccion"] . ")";
}

$clases = [];
foreach ($catalogo->obtenerClases() as $clase) {
    $clases[$clase["id"]] = $clase["nombre"];
}

$rulesets = [];
foreach ($catalogo->obtenerRulesets() as $ruleset) {
    $rulesets[$ruleset["id"]] = $ruleset["nombre"];
}

$personajes = new Personaje();

// busco el personaje, solo lo encuentra si pertenece al usuario conectado
$personaje = $personajes->obtenerPersonaje($id, $acceso->getId());

// si no existe o es de otro usuario muestro la pagina de error
if ($personaje === null) {
    paginaError("El personaje no existe");
    exit;
}

// array para los errores de cada campo y array con los datos del formulario, con los datos actuales del personaje
$errores = [];
$datos = [
    "nombre" => $personaje["nombre"],
    "apellido" => $personaje["apellido"],
    "raza_id" => $personaje["raza_id"],
    "clase_id" => $personaje["clase_id"],
    "ruleset_id" => $personaje["ruleset_id"],
    "nivel" => $personaje["nivel"]
];

// compruebo si se ha pulsado el boton de guardar
if (isset($_POST["guardar"])) {

    // recojo el nombre y compruebo que no este vacio y que no tenga mas de 30 caracteres
    $datos["nombre"] = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
    if ($datos["nombre"] == "" || !validaCadena($datos["nombre"], 30, "")) {
        $errores["nombre"] = "* El nombre es obligatorio y no puede tener más de 30 caracteres";
    }

    // recojo el apellido y compruebo lo mismo que con el nombre
    $datos["apellido"] = isset($_POST["apellido"]) ? trim($_POST["apellido"]) : "";
    if ($datos["apellido"] == "" || !validaCadena($datos["apellido"], 30, "")) {
        $errores["apellido"] = "* El apellido es obligatorio y no puede tener más de 30 caracteres";
    }

    // recojo la raza, clase y ruleset como enteros y compruebo que el id sea una clave de su array (que exista en la base de datos)
    $datos["raza_id"] = isset($_POST["raza_id"]) ? intval($_POST["raza_id"]) : 0;
    if (!validaRango($datos["raza_id"], $razas, 2)) {
        $errores["raza_id"] = "* Selecciona una raza válida";
    }

    $datos["clase_id"] = isset($_POST["clase_id"]) ? intval($_POST["clase_id"]) : 0;
    if (!validaRango($datos["clase_id"], $clases, 2)) {
        $errores["clase_id"] = "* Selecciona una clase válida";
    }

    $datos["ruleset_id"] = isset($_POST["ruleset_id"]) ? intval($_POST["ruleset_id"]) : 0;
    if (!validaRango($datos["ruleset_id"], $rulesets, 2)) {
        $errores["ruleset_id"] = "* Selecciona un ruleset válido";
    }

    // recojo el nivel como entero y compruebo que este entre 1 y 60, si no validaEntero le pone 1
    $datos["nivel"] = isset($_POST["nivel"]) ? intval($_POST["nivel"]) : 1;
    if (!validaEntero($datos["nivel"], 1, 60, 1)) {
        $errores["nivel"] = "* El nivel debe estar entre 1 y 60";
    }

    // si no hay errores guardo los cambios del personaje y vuelvo a la lista
    if (!$errores) {
        $personajes->modificarPersonaje($id, $acceso->getId(), $datos);

        header("Location: /aplicacion/personajes/index.php");
        exit;
    }
}

//dibuja la plantilla de la vista
inicioCabecera("Modificar personaje");
cabecera();
finCabecera();
inicioCuerpo();
cuerpo($id, $datos, $errores, $razas, $clases, $rulesets);  //llamo a la vista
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
 * Funcion que muestra el formulario para modificar un personaje con sus datos actuales
 *
 * @param integer $id entero con el id del personaje que se modifica
 * @param array $datos array con los datos del formulario
 * @param array $errores array con los errores de cada campo
 * @param array $razas array con las razas, el id como clave y el nombre como valor
 * @param array $clases array con las clases, el id como clave y el nombre como valor
 * @param array $rulesets array con los rulesets, el id como clave y el nombre como valor
 * @return void
 */
function cuerpo(int $id, array $datos, array $errores, array $razas, array $clases, array $rulesets) {
?>
    <h2>Modificar personaje</h2>
    <!-- paso otra vez el id en la url para saber que personaje es al enviar el formulario -->
    <form action="modificarPersonaje.php?id=<?php echo $id ?>" method="post">

        <label for="nombre">Nombre</label>
        <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($datos["nombre"]) ?>">
        <?php
            // si hay error en el nombre lo muestro debajo del campo
            if (isset($errores["nombre"])) {
                ?><small class="error"><?php echo $errores["nombre"] ?></small><?php
            }
        ?>

        <label for="apellido">Apellido</label>
        <input type="text" name="apellido" id="apellido" value="<?php echo htmlspecialchars($datos["apellido"]) ?>">
        <?php
            if (isset($errores["apellido"])) {
                ?><small class="error"><?php echo $errores["apellido"] ?></small><?php
            }
        ?>

        <label for="raza_id">Raza</label>
        <select name="raza_id" id="raza_id">
            <option value="0">-- Elige una raza --</option>
            <?php
                // muestro una opcion por cada raza y dejo seleccionada la que habia elegido
                foreach ($razas as $id => $nombre) {
                    ?><option value="<?php echo $id ?>" <?php if ($datos["raza_id"] == $id) echo "selected" ?>><?php echo $nombre ?></option><?php
                }
            ?>
        </select>
        <?php
            if (isset($errores["raza_id"])) {
                ?><small class="error"><?php echo $errores["raza_id"] ?></small><?php
            }
        ?>

        <label for="clase_id">Clase</label>
        <select name="clase_id" id="clase_id">
            <option value="0">-- Elige una clase --</option>
            <?php
                foreach ($clases as $id => $nombre) {
                    ?><option value="<?php echo $id ?>" <?php if ($datos["clase_id"] == $id) echo "selected" ?>><?php echo $nombre ?></option><?php
                }
            ?>
        </select>
        <?php
            if (isset($errores["clase_id"])) {
                ?><small class="error"><?php echo $errores["clase_id"] ?></small><?php
            }
        ?>

        <label for="ruleset_id">Ruleset</label>
        <select name="ruleset_id" id="ruleset_id">
            <option value="0">-- Elige un ruleset --</option>
            <?php
                foreach ($rulesets as $id => $nombre) {
                    ?><option value="<?php echo $id ?>" <?php if ($datos["ruleset_id"] == $id) echo "selected" ?>><?php echo $nombre ?></option><?php
                }
            ?>
        </select>
        <?php
            if (isset($errores["ruleset_id"])) {
                ?><small class="error"><?php echo $errores["ruleset_id"] ?></small><?php
            }
        ?>

        <label for="nivel">Nivel</label>
        <input type="number" name="nivel" id="nivel" value="<?php echo $datos["nivel"] ?>">
        <?php
            if (isset($errores["nivel"])) {
                ?><small class="error"><?php echo $errores["nivel"] ?></small><?php
            }
        ?>

        <input type="submit" name="guardar" value="Guardar cambios">
        <a class="boton secundario" href="/aplicacion/personajes/index.php">Cancelar</a>
    </form>
<?php
}
