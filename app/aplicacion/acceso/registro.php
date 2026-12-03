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
        "TEXTO" => "Registro",
        "ADICIONAL" => " >> "
    ]
];

// arrays para errores y datos del formulario
$errores = [];
$datos = [
    "nombre" => "",
    "email" => ""
];

// compruebo si se ha pulsado el boton de registrarse
if (isset($_POST["registrar"])) {

    // nombre de usuario: obligatorio y de 50 caracteres como maximo
    $datos["nombre"] = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
    if ($datos["nombre"] == "" || !validaCadena($datos["nombre"], 50, "")) {
        $errores["nombre"] = "* El nombre es obligatorio y no puede tener más de 50 caracteres";
    }

    // email: con formato valido
    $datos["email"] = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    if (!validaEmail($datos["email"], "")) {
        $errores["email"] = "* El email no es valido";
    }

    // contraseña: al menos 4 caracteres
    $contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : "";
    if (mb_strlen($contrasena) < 4) {
        $errores["contrasena"] = "* La contraseña debe tener al menos 4 caracteres";
    }

    $usuarios = new Usuario();

    // si no hay errores compruebo que no exista ya el usuario o el email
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
inicioCuerpo("Registro", $barra);
cuerpo($datos, $errores);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera()
{

}

//vista
function cuerpo(array $datos, array $errores)
{
?>
    <h2>Crear cuenta</h2>
    <form action="registro.php" method="post">

        <label for="nombre">Nombre de usuario</label>
        <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($datos["nombre"]) ?>">
        <?php
            if (isset($errores["nombre"])) {
                ?><br> <small class="error"> <?php echo $errores["nombre"] ?> </small> <?php
            }
        ?>

        <label for="email">Email</label>
        <input type="text" name="email" id="email" value="<?php echo htmlspecialchars($datos["email"]) ?>">
        <?php
            if (isset($errores["email"])) {
                ?><br> <small class="error"> <?php echo $errores["email"] ?> </small> <?php
            }
        ?>

        <label for="contrasena">Contraseña</label>
        <input type="password" name="contrasena" id="contrasena">
        <?php
            if (isset($errores["contrasena"])) {
                ?><br> <small class="error"> <?php echo $errores["contrasena"] ?> </small> <?php
            }
        ?>

        <br><br>
        <input type="submit" name="registrar" value="Registrarme">
    </form>
<?php
}