<?php

include_once(dirname(__FILE__) . "/cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "Inicio",
        "ADICIONAL" => " >> "
    ]
];

// guardo la direccion de la pagina visitada
$_SESSION["paginaActual"] = "/index.php";

//dibuja la plantilla de la vista
inicioCabecera("Game Companion");
cabecera();
finCabecera();
inicioCuerpo("Game Companion", $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera()
{

}

//vista
function cuerpo()
{
    global $acceso;
?>
    <h2>Bienvenido a Game Companion</h2>
    <p>Gestiona los personajes de tus cuentas de World of Warcraft: Forever.</p>
    <?php
        if ($acceso->hayUsuario()) {
            ?><a class="boton" href="/aplicacion/personajes/index.php">Ver mis personajes</a><?php
        }
        else {
            ?><p>Inicia sesión o regístrate para gestionar tus personajes.</p><?php
        }
    ?>
<?php
}