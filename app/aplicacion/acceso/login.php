<?php

// incluyo la cabecera con la autocarga de clases, la plantilla, la sesion y el objeto acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

//controlador

// variable para guardar el error si falla el inicio de sesion
$error = "";

// variable para guardar el usuario que llega del formulario y volver a mostrarlo
$usuario = "";

// compruebo si se ha pulsado el boton de iniciar sesion
if (isset($_POST["login"])) {

    // recojo el usuario del formulario quitando los espacios
    $usuario = isset($_POST["usuario"]) ? trim($_POST["usuario"]) : "";

    // recojo la contraseña, sin trim porque un espacio puede ser parte de la contraseña
    $contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";

    $usuarios = new Usuario();

    // compruebo que el usuario existe y que la contraseña es correcta
    if ($usuarios->esValido($usuario, $contrasena)) {

        // recojo los datos del usuario y lo guardo en la sesion con su id y su nombre
        $datos = $usuarios->buscarNombre($usuario);
        $acceso->registrarUsuario($datos["id"], $datos["nombre"]);

        // le mando a la ultima pagina que visito antes del login, o al inicio si no hay ninguna
        $dir = "/index.php";
        if (isset($_SESSION["paginaActual"])) {
            $dir = $_SESSION["paginaActual"];
        }

        header("Location: $dir");
        exit;
    }
    else {
        // si no es valido guardo el error para mostrarlo en el formulario
        $error = "* Usuario o contraseña no validos";
    }
}

//dibuja la plantilla de la vista
inicioCabecera("Iniciar sesión");
cabecera();
finCabecera();
inicioCuerpo();
cuerpo($usuario, $error);  //llamo a la vista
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
 * Funcion que muestra el formulario de inicio de sesion
 *
 * @param string $usuario cadena con el usuario escrito para volver a mostrarlo
 * @param string $error cadena con el error a mostrar, vacia si no hay error
 * @return void
 */
function cuerpo(string $usuario, string $error) {
?>
    <h2>Iniciar sesión</h2>
    <form action="login.php" method="post">

        <label for="usuario">Usuario</label>
        <input type="text" name="usuario" id="usuario" value="<?php echo htmlspecialchars($usuario) ?>">

        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena">
        <?php
            // si hay un error lo muestro debajo de la contraseña
            if ($error !== "") {
                ?><small class="error"><?php echo $error ?></small><?php
            }
        ?>

        <input type="submit" name="login" value="Iniciar sesión">
    </form>
    <p>¿No tienes cuenta? <a href="/aplicacion/acceso/registro.php">Regístrate</a></p>
<?php
}
