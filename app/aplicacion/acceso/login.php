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
        "TEXTO" => "Login",
        "ADICIONAL" => " >> "
    ]
];

// variable para guardar el error en caso de fallo al iniciar sesion
$error = "";

// variable para guardar el usuario que llega del formulario
$usuario = "";

// compruebo que llega la peticion del formulario de inicio de sesion con los datos
if (isset($_POST["login"])) {

    // recupero el usuario del formulario y quito los espacios
    $usuario = isset($_POST["usuario"]) ? trim($_POST["usuario"]) : "";

    // recupero la contraseña del formulario
    $contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";

    $usuarios = new Usuario();

    // si el usuario existe y la contraseña es correcta
    if ($usuarios->esValido($usuario, $contrasena)) {

        // recupero los datos del usuario y lo registro en la sesion con su id y su nombre
        $datos = $usuarios->buscarNombre($usuario);
        $acceso->registrarUsuario($datos["id"], $datos["nombre"]);

        // redirecciono a la ultima pagina visitada antes del login o al inicio si no la hay
        $dir = "/index.php";
        if (isset($_SESSION["paginaActual"])) {
            $dir = $_SESSION["paginaActual"];
        }

        header("Location: $dir");
        exit;
    }
    else {
        // si no guardo un error
        $error = "* Usuario o contraseña no validos";
    }
}

//dibuja la plantilla de la vista
inicioCabecera("Login");
cabecera();
finCabecera();
inicioCuerpo("Login", $barra);
cuerpo($usuario, $error);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera()
{

}

//vista
function cuerpo(string $usuario, string $error)
{
?>
    <h2>Iniciar sesión</h2>
    <form action="login.php" method="post">

        <label for="usuario">Usuario</label>
        <input type="text" name="usuario" id="usuario" value="<?php echo htmlspecialchars($usuario) ?>">
        <br>
        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena">
        <?php
            // si hay un error guardado lo muestro
            if ($error !== "") {
                ?><br> <small class="error"> <?php echo $error ?> </small> <?php
            }
        ?>
        <br><br>
        <input type="submit" name="login" value="Iniciar sesión">

    </form>
    <p>¿No tienes cuenta? <a href="/aplicacion/acceso/registro.php">Regístrate</a></p>
<?php
}