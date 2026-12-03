<?php

function paginaError($mensaje)
{
    header("HTTP/1.0 404 $mensaje");
    inicioCabecera("GAME COMPANION");
    finCabecera();
    inicioCuerpo("ERROR", []);
    echo "<br />\n";
    echo $mensaje;
    echo "<br />\n";
    echo "<br />\n";
    echo "<a href='/index.php'>Ir a la pagina principal</a>\n";
    finCuerpo();
}

function inicioCabecera($titulo)
{
?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="utf-8">
        <title><?php echo $titulo ?></title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="/css/base.css">
    <?php
}

function finCabecera()
{
    ?>
    </head>
<?php
}

function inicioCuerpo(string $cabecera, array $ubicacion = [])
{
    global $acceso;

?>

    <body>
        <div id="documento">
            <header>
                <h1 id="titulo"><?php echo $cabecera; ?></h1>
            </header>

            <div id="barraLogin">
                <?php
                    // si hay un usuario conectado muestro el nombre del usuario y el enlace para desconectarse
                    if ($acceso->hayUsuario()) {
                        ?>
                        <p>Bienvenido, <?php echo htmlspecialchars($acceso->getNick()) ?> <a href="/aplicacion/acceso/loggout.php">Cerrar sesión</a></p>
                        <?php
                    }
                    else {
                        // si no muestro los enlaces para iniciar sesion y registrarse
                        ?>
                        <a href="/aplicacion/acceso/login.php">Iniciar sesión</a>
                        <a href="/aplicacion/acceso/registro.php">Registrarse</a>
                        <?php
                    }
                ?>
            </div>

            <div id="barraMenu">
                <ul>
                    <li><a href="/index.php">Inicio</a></li>
                    <?php
                        // si hay un usuario conectado muestro el enlace a sus personajes
                        if ($acceso->hayUsuario()) {
                            ?>
                            <li><a href="/aplicacion/personajes/index.php">Mis personajes</a></li>
                            <?php
                        }
                    ?>
                </ul>
            </div>

            <div id="barraUbicacion">
                <?php
                if (!empty($ubicacion)) {
                    foreach ($ubicacion as $elemento) {
                        if (isset($elemento['ENLACE']))
                            echo '<a href="' . $elemento['ENLACE'] . '">';

                        echo $elemento['TEXTO'];

                        if (isset($elemento['ENLACE']))
                            echo '</a>';

                        if (isset($elemento['ADICIONAL']))
                            echo $elemento['ADICIONAL'];
                        else
                            echo '&nbsp;&nbsp;';
                    }
                }
                ?>
            </div>

            <div>
    <?php
}

function finCuerpo()
{
    ?>
                <br />
                <br />
            </div>
            <footer>
                <div>
                    &copy; Game Companion - Sergio Vilchez
                </div>
            </footer>
        </div>
    </body>

    </html>
<?php
}