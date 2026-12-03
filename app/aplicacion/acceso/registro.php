<?php

// incluyo la cabecera con la autocarga de clases, la plantilla, la sesion y el objeto acceso
include_once(dirname(__FILE__) . "/../../cabecera.php");

//controlador

// array para los errores de cada campo y array con los datos del formulario para volver a mostrarlos
$errores = [];
$datos = [
    "nombre" => "",
    "email" => ""
];

// compruebo si se ha pulsado el boton de registrarse
if (isset($_POST["registrar"])) {

    // recojo el nombre de usuario y compruebo que no este vacio y que no tenga mas de 50 caracteres
    $datos["nombre"] = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
    if ($datos["nombre"] == "" || !validaCadena($datos["nombre"], 50, "")) {
        $errores["nombre"] = "* El nombre es obligatorio y no puede tener más de 50 caracteres";
    }

    // recojo el email y compruebo que tenga un formato valido
    $datos["email"] = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    if (!validaEmail($datos["email"], "")) {
        $errores["email"] = "* El email no es valido";
    }

    // recojo la contraseña y compruebo que tenga al menos 4 caracteres
    $contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";
    if (mb_strlen($contrasena) < 4) {
        $errores["contrasena"] = "* La contraseña debe tener al menos 4 caracteres";
    }

    $usuarios = new Usuario();

    // si no hay errores compruebo que no exista ya un usuario con ese nombre o email
    if (!$errores && $usuarios->existe($datos["nombre"], $datos["email"])) {
        $errores["nombre"] = "* Ese nombre de usuario o email ya está registrado";
    }

    // si no hay errores creo el usuario y le mando al login
    if (!$errores) {
        $usuarios->crear($datos["nombre"], $datos["email"], $contrasena);

        header("Location: /aplicacion/acceso/login.php");
        exit;
    }
}

//dibuja la plantilla de la vista
inicioCabecera("Registro");
cabecera();
finCabecera();
inicioCuerpo();
cuerpo($datos, $errores);  //llamo a la vista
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
 * Funcion que muestra el formulario de registro
 *
 * @param array $datos array con los datos escritos en el formulario
 * @param array $errores array con los errores de cada campo
 * @return void
 */
function cuerpo(array $datos, array $errores) {
?>
    <h2>Crear cuenta</h2>
    <form action="registro.php" method="post">

        <label for="nombre">Nombre de usuario</label>
        <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($datos["nombre"]) ?>">
        <?php
            // si hay error en el nombre lo muestro debajo del campo
            if (isset($errores["nombre"])) {
                ?><small class="error"><?php echo $errores["nombre"] ?></small><?php
            }
        ?>

        <label for="email">Email</label>
        <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($datos["email"]) ?>">
        <?php
            if (isset($errores["email"])) {
                ?><small class="error"><?php echo $errores["email"] ?></small><?php
            }
        ?>

        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena">
        <?php
            if (isset($errores["contrasena"])) {
                ?><small class="error"><?php echo $errores["contrasena"] ?></small><?php
            }
        ?>

        <input type="submit" name="registrar" value="Registrarme">
    </form>
    <p>¿Ya tienes cuenta? <a href="/aplicacion/acceso/login.php">Inicia sesión</a></p>
<?php
}
